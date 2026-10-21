<?php

namespace App\Comic;

use App\Enums\ComicAssessmentStatus;
use App\Enums\ComicInterventionStatus;
use App\Enums\ComicJourneyPhase;
use App\Enums\Learning\EnrollmentStatus;
use App\Models\Church;
use App\Models\ComicAssessment;
use App\Models\ComicInfraArea;
use App\Models\ComicInfraRating;
use App\Models\ComicIntervention;
use App\Models\ComicJourney;
use App\Models\ComicProgrammeStage;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ComicJourneySync
{
    public function automaticPhase(Church $church): ComicJourneyPhase
    {
        if (! $this->assessmentComplete($church)) {
            return ComicJourneyPhase::Assessment;
        }

        if (! $this->designComplete($church)) {
            return ComicJourneyPhase::Intervention;
        }

        if (! $this->capacityComplete($church)) {
            return ComicJourneyPhase::Capacity;
        }

        if (! $this->infrastructureComplete($church)) {
            return ComicJourneyPhase::Infrastructure;
        }

        if (! $this->implementationComplete($church)) {
            return ComicJourneyPhase::Implementation;
        }

        return ComicJourneyPhase::Improvement;
    }

    public function reassessed(Church $church): bool
    {
        return $this->completedAssessments($church) >= 2;
    }

    public function sync(Church $church): ComicJourney
    {
        $automatic = $this->automaticPhase($church);
        $journey = ComicJourney::query()->firstOrNew(['church_id' => $church->id]);
        $journey->automatic_phase = $automatic->value;

        if (! $journey->overridden) {
            $journey->applyPhase($automatic);
        }

        $journey->save();

        return $journey;
    }

    public function override(Church $church, ComicJourneyPhase $phase, User $user): ComicJourney
    {
        $journey = $this->sync($church);
        $journey->applyPhase($phase);
        $journey->overridden = true;
        $journey->overridden_by = $user->id;
        $journey->overridden_at = now();
        $journey->save();

        return $journey;
    }

    private function assessmentComplete(Church $church): bool
    {
        return $this->completedAssessments($church) >= 1;
    }

    private function completedAssessments(Church $church): int
    {
        return ComicAssessment::query()
            ->where('church_id', $church->id)
            ->where('status', ComicAssessmentStatus::Completed)
            ->count();
    }

    private function designComplete(Church $church): bool
    {
        $interventions = ComicIntervention::query()->where('church_id', $church->id)->get();

        return $interventions->isNotEmpty()
            && $interventions->every(fn (ComicIntervention $intervention) => $intervention->status === ComicInterventionStatus::Completed);
    }

    private function capacityComplete(Church $church): bool
    {
        if (! Schema::hasTable('learning_enrollments')) {
            return false;
        }

        return DB::table('learning_enrollments')
            ->where('church_id', $church->id)
            ->where('status', EnrollmentStatus::Completed->value)
            ->exists();
    }

    private function infrastructureComplete(Church $church): bool
    {
        if (! Schema::hasTable('comic_infra_areas') || ! Schema::hasTable('comic_infra_ratings')) {
            return false;
        }

        $areaIds = ComicInfraArea::query()->where('is_active', true)->pluck('id');

        if ($areaIds->isEmpty()) {
            return false;
        }

        $improved = ComicInfraRating::query()
            ->where('church_id', $church->id)
            ->whereIn('comic_infra_area_id', $areaIds)
            ->get()
            ->filter(fn (ComicInfraRating $rating) => $rating->status->improved())
            ->count();

        $percent = ($improved / $areaIds->count()) * 100;

        return $percent >= ComicProgrammeStage::thresholdFor(ComicJourneyPhase::Infrastructure, 50);
    }

    private function implementationComplete(Church $church): bool
    {
        $project = Schema::hasTable('communication_projects')
            && DB::table('communication_projects')
                ->where('church_id', $church->id)
                ->whereIn('status', ['planning', 'active', 'completed'])
                ->exists();

        $mentorship = Schema::hasTable('support_requests')
            && DB::table('support_requests')
                ->where('church_id', $church->id)
                ->where(function ($query) {
                    $query->whereNotNull('assigned_expert_profile_id')
                        ->orWhere('status', '!=', 'open');
                })
                ->exists();

        return $project || $mentorship;
    }
}
