<?php

namespace App\Services\Education;

use App\Models\AcademicScore;
use App\Models\Child;
use App\Models\EducationSupport;
use App\Models\TermlyEvaluation;
use App\Models\User;

class TermlyEvaluationService
{
    /**
     * @param  array{
     *     term_label: string,
     *     summary?: string|null,
     *     recommendations?: string|null,
     *     academic_score?: int|null,
     *     attendance_percent?: int|null,
     *     welfare_score?: int|null,
     *     health_score?: int|null,
     *     counselling_score?: int|null,
     *     education_support_id?: int|null,
     * }  $input
     */
    public function createOrUpdate(Child $child, array $input, ?User $actor = null): TermlyEvaluation
    {
        $support = null;
        if (! empty($input['education_support_id'])) {
            $support = EducationSupport::query()
                ->where('child_id', $child->id)
                ->whereKey($input['education_support_id'])
                ->firstOrFail();
        } else {
            $support = EducationSupport::query()
                ->where('child_id', $child->id)
                ->when(
                    filled($input['term_label'] ?? null),
                    fn ($q) => $q->where('term_label', $input['term_label']),
                )
                ->latest('id')
                ->first();
        }

        $academic = $input['academic_score']
            ?? AcademicScore::query()
                ->where('child_id', $child->id)
                ->where('term_label', $input['term_label'])
                ->value('score');

        $snapshot = [
            'child' => [
                'id' => $child->id,
                'name' => $child->full_name,
                'school' => $child->school,
                'grade' => $child->grade,
                'attendance_percent' => $child->attendance_percent,
                'health_percent' => $child->health_percent,
                'mentorship_percent' => $child->mentorship_percent,
            ],
            'education_support' => $support ? [
                'id' => $support->id,
                'school_name' => $support->school_name,
                'grade_level' => $support->grade_level,
                'enrollment_status' => $support->enrollment_status,
                'school_fees_status' => $support->school_fees_status,
                'school_fees_amount' => $support->school_fees_amount,
                'welfare_status' => $support->welfare_status,
                'health_status' => $support->health_status,
                'counselling_status' => $support->counselling_status,
                'academic_monitoring_percent' => $support->academic_monitoring_percent,
                'placement_notes' => $support->placement_notes,
                'support_notes' => $support->support_notes,
                'term_label' => $support->term_label,
            ] : null,
        ];

        $welfare = $input['welfare_score'] ?? $this->statusToScore($support?->welfare_status);
        $health = $input['health_score'] ?? $this->statusToScore($support?->health_status);
        $counselling = $input['counselling_score'] ?? $this->statusToScore($support?->counselling_status);

        return TermlyEvaluation::query()->updateOrCreate(
            [
                'child_id' => $child->id,
                'term_label' => $input['term_label'],
            ],
            [
                'education_support_id' => $support?->id,
                'prepared_by' => $actor?->id,
                'academic_score' => $academic,
                'attendance_percent' => $input['attendance_percent']
                    ?? $child->attendance_percent
                    ?? $support?->academic_monitoring_percent,
                'welfare_score' => $welfare,
                'health_score' => $health,
                'counselling_score' => $counselling,
                'summary' => $input['summary'] ?? $this->defaultSummary($child, $support, $input['term_label']),
                'recommendations' => $input['recommendations'] ?? null,
                'snapshot' => $snapshot,
                'evaluated_at' => now(),
            ],
        );
    }

    private function statusToScore(?string $status): ?int
    {
        if ($status === null || $status === '') {
            return null;
        }

        return match (strtolower($status)) {
            'excellent', 'stable', 'good', 'on_track', 'completed', 'paid' => 90,
            'fair', 'monitoring', 'partial', 'in_progress' => 70,
            'needs_attention', 'at_risk', 'pending' => 45,
            'critical', 'failed' => 25,
            default => 60,
        };
    }

    private function defaultSummary(Child $child, ?EducationSupport $support, string $term): string
    {
        $school = $support?->school_name ?: $child->school ?: 'their school';
        $fees = $support?->school_fees_status ? " School fees: {$support->school_fees_status}." : '';

        return "Termly evaluation for {$child->full_name} ({$term}) at {$school}.{$fees}";
    }
}
