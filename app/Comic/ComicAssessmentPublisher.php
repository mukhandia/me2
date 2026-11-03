<?php

namespace App\Comic;

use App\Enums\ComicAssessmentStatus;
use App\Models\ComicAssessment;
use App\Models\User;
use App\Security\SensitiveAudit;
use Illuminate\Support\Facades\Auth;

class ComicAssessmentPublisher
{
    public function __construct(
        private ComicInterventionPlanner $interventions,
        private ComicJourneySync $journeys,
        private SensitiveAudit $audit,
    ) {}

    /**
     * @param  array<string, mixed>  $report
     */
    public function publish(ComicAssessment $assessment, array $report): void
    {
        $assessment->forceFill([
            'status' => ComicAssessmentStatus::Completed,
            'completed_at' => now(),
            'overall_score' => $report['overall'],
            'report' => $report,
        ])->save();

        $assessment->scores()->delete();

        $rows = [[
            'subject_type' => 'overall',
            'subject_id' => null,
            'slug' => 'overall',
            'name' => 'Overall CoMiC score',
            'score' => $report['overall'],
            'weight' => null,
        ]];

        foreach ($report['levels'] as $level) {
            $rows[] = [
                'subject_type' => 'level',
                'subject_id' => $level['id'],
                'slug' => $level['slug'],
                'name' => $level['name'],
                'score' => $level['score'],
                'weight' => $level['weight'],
            ];

            foreach ($level['categories'] as $category) {
                $rows[] = [
                    'subject_type' => 'category',
                    'subject_id' => $category['id'],
                    'slug' => $category['slug'],
                    'name' => $category['name'],
                    'score' => $category['score'],
                    'weight' => $category['weight'],
                ];
            }
        }

        $assessment->scores()->createMany($rows);

        $this->interventions->plan($assessment);
        $assessment->loadMissing('church');

        if ($assessment->church !== null) {
            $this->journeys->sync($assessment->church);
        }

        $actor = Auth::user();

        $this->audit->record(
            $actor instanceof User ? $actor : null,
            SensitiveAudit::ASSESSMENT_PUBLISHED,
            'Published CoMiC assessment #'.$assessment->getKey(),
            $assessment,
            [
                'church_id' => $assessment->church_id,
                'overall_score' => $report['overall'] ?? null,
            ],
        );
    }
}
