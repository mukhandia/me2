<?php

namespace App\Comic;

use App\Enums\ComicAssessmentStatus;
use App\Enums\ComicInterventionStatus;
use App\Enums\ComicJourneyPhase;
use App\Enums\ComicTechAssessmentStatus;
use App\Enums\Learning\EnrollmentStatus;
use App\Models\Church;
use App\Models\ComicAssessment;
use App\Models\ComicAssessmentScore;
use App\Models\ComicInfraArea;
use App\Models\ComicInfraRating;
use App\Models\ComicIntervention;
use App\Models\ComicJourney;
use App\Models\ComicProgrammeStage;
use App\Models\ComicTechAssessment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ComicJourneySync
{
    public function automaticPhase(Church $church): ComicJourneyPhase
    {
        if (! $this->assessmentComplete($church)) {
            return ComicJourneyPhase::Assess;
        }

        if (! $this->diagnoseComplete($church)) {
            return ComicJourneyPhase::Diagnose;
        }

        if (! $this->designComplete($church)) {
            return ComicJourneyPhase::Design;
        }

        if (! $this->capacityComplete($church)) {
            return ComicJourneyPhase::Capacity;
        }

        if (! $this->implementComplete($church)) {
            return ComicJourneyPhase::Implement;
        }

        if (! $this->measureComplete($church)) {
            return ComicJourneyPhase::Measure;
        }

        if (! $this->improveComplete($church)) {
            return ComicJourneyPhase::Improve;
        }

        return ComicJourneyPhase::Accelerate;
    }

    public function reassessed(Church $church): bool
    {
        return $this->completedAssessments($church) >= 2;
    }

    /**
     * Accelerate is the last step. Technology readiness or an AI adoption score
     * records that the step is underway. It does not skip earlier steps.
     */
    public function accelerateAchieved(Church $church): bool
    {
        $technology = Schema::hasTable('comic_tech_assessments')
            && ComicTechAssessment::query()
                ->where('church_id', $church->id)
                ->where('status', ComicTechAssessmentStatus::Completed)
                ->exists();

        if ($technology) {
            return true;
        }

        if (! Schema::hasTable('comic_assessment_scores')) {
            return false;
        }

        return ComicAssessmentScore::query()
            ->where('subject_type', 'category')
            ->where('slug', 'ai-adoption')
            ->whereHas('assessment', function ($query) use ($church) {
                $query->where('church_id', $church->id)->where('status', ComicAssessmentStatus::Completed);
            })
            ->exists();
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

    private function diagnoseComplete(Church $church): bool
    {
        return ComicAssessment::query()
            ->where('church_id', $church->id)
            ->where('status', ComicAssessmentStatus::Completed)
            ->whereNotNull('report')
            ->exists();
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

    private function implementComplete(Church $church): bool
    {
        return $this->infrastructureReady($church) || $this->projectOrMentorship($church);
    }

    private function measureComplete(Church $church): bool
    {
        return $this->reassessed($church) || $this->hasContentMetrics($church);
    }

    private function improveComplete(Church $church): bool
    {
        return $this->reassessed($church);
    }

    private function infrastructureReady(Church $church): bool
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

        return $percent >= ComicProgrammeStage::thresholdFor(ComicJourneyPhase::Implement, 50);
    }

    private function projectOrMentorship(Church $church): bool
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

    private function hasContentMetrics(Church $church): bool
    {
        if (! Schema::hasTable('content_metrics') || ! Schema::hasTable('content_items')) {
            return false;
        }

        return DB::table('content_metrics')
            ->join('content_items', 'content_items.id', '=', 'content_metrics.content_item_id')
            ->where('content_items.church_id', $church->id)
            ->exists();
    }
}
