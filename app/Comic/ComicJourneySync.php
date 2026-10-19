<?php

namespace App\Comic;

use App\Enums\ComicAssessmentStatus;
use App\Enums\ComicInterventionStatus;
use App\Enums\ComicJourneyPhase;
use App\Models\Church;
use App\Models\ComicAssessment;
use App\Models\ComicIntervention;
use App\Models\ComicJourney;
use App\Models\User;

class ComicJourneySync
{
    public function automaticPhase(Church $church): ComicJourneyPhase
    {
        $completedAssessment = ComicAssessment::query()
            ->where('church_id', $church->id)
            ->where('status', ComicAssessmentStatus::Completed)
            ->exists();

        if (! $completedAssessment) {
            return ComicJourneyPhase::Assessment;
        }

        $interventions = ComicIntervention::query()->where('church_id', $church->id)->get();
        $designComplete = $interventions->isNotEmpty()
            && $interventions->every(fn (ComicIntervention $intervention) => $intervention->status === ComicInterventionStatus::Completed);

        if ($designComplete) {
            return ComicJourneyPhase::Capacity;
        }

        return ComicJourneyPhase::Intervention;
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
}
