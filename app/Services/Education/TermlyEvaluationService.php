<?php

namespace App\Services\Education;

use App\Models\AcademicMonitoringEntry;
use App\Models\AcademicScore;
use App\Models\Child;
use App\Models\CounsellingRecord;
use App\Models\EducationSupport;
use App\Models\HealthSupportRecord;
use App\Models\SchoolEnrollment;
use App\Models\SchoolFeeSupport;
use App\Models\TermlyEvaluation;
use App\Models\User;
use App\Models\WelfareSupportRecord;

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
     *     welfare_summary?: string|null,
     *     health_summary?: string|null,
     *     counselling_summary?: string|null,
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

        $term = $input['term_label'];

        $enrollment = SchoolEnrollment::query()
            ->where('child_id', $child->id)
            ->when(filled($term), fn ($q) => $q->where(fn ($inner) => $inner->where('term_label', $term)->orWhereNull('term_label')))
            ->latest('id')
            ->first();

        $fee = SchoolFeeSupport::query()
            ->where('child_id', $child->id)
            ->when(filled($term), fn ($q) => $q->where('term_label', $term))
            ->latest('id')
            ->first();

        $welfare = WelfareSupportRecord::query()
            ->where('child_id', $child->id)
            ->latest('recorded_on')
            ->first();

        $health = HealthSupportRecord::query()
            ->where('child_id', $child->id)
            ->latest('recorded_on')
            ->first();

        $counselling = CounsellingRecord::query()
            ->where('child_id', $child->id)
            ->latest('session_date')
            ->first();

        $academicEntry = AcademicMonitoringEntry::query()
            ->where('child_id', $child->id)
            ->where('term_label', $term)
            ->latest('id')
            ->first();

        $academic = $input['academic_score']
            ?? $academicEntry?->score
            ?? AcademicScore::query()
                ->where('child_id', $child->id)
                ->where('term_label', $term)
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
                'enrollment_date' => optional($support->enrollment_date)?->toDateString(),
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
            'school_enrollment' => $enrollment ? [
                'id' => $enrollment->id,
                'school_name' => $enrollment->school_name,
                'grade_level' => $enrollment->grade_level,
                'status' => $enrollment->status,
                'enrollment_date' => optional($enrollment->enrollment_date)?->toDateString(),
                'placement_notes' => $enrollment->placement_notes,
            ] : null,
            'school_fee_support' => $fee ? [
                'id' => $fee->id,
                'amount' => $fee->amount,
                'currency' => $fee->currency,
                'status' => $fee->status,
                'term_label' => $fee->term_label,
                'paid_at' => optional($fee->paid_at)?->toDateTimeString(),
                'notes' => $fee->notes,
            ] : null,
            'welfare_record' => $welfare ? [
                'id' => $welfare->id,
                'category' => $welfare->category,
                'status' => $welfare->status,
                'notes' => $welfare->notes,
                'recorded_on' => optional($welfare->recorded_on)?->toDateString(),
            ] : null,
            'health_record' => $health ? [
                'id' => $health->id,
                'category' => $health->category,
                'status' => $health->status,
                'notes' => $health->notes,
                'recorded_on' => optional($health->recorded_on)?->toDateString(),
            ] : null,
            'counselling_record' => $counselling ? [
                'id' => $counselling->id,
                'counsellor' => $counselling->counsellor,
                'status' => $counselling->status,
                'notes' => $counselling->notes,
                'follow_up' => $counselling->follow_up,
                'session_date' => optional($counselling->session_date)?->toDateString(),
            ] : null,
            'academic_monitoring' => $academicEntry ? [
                'id' => $academicEntry->id,
                'subject' => $academicEntry->subject,
                'score' => $academicEntry->score,
                'attendance_percent' => $academicEntry->attendance_percent,
                'monitoring_percent' => $academicEntry->monitoring_percent,
                'notes' => $academicEntry->notes,
            ] : null,
        ];

        $welfareScore = $input['welfare_score']
            ?? $this->statusToScore($welfare?->status)
            ?? $this->statusToScore($support?->welfare_status);
        $healthScore = $input['health_score']
            ?? $this->statusToScore($health?->status)
            ?? $this->statusToScore($support?->health_status);
        $counsellingScore = $input['counselling_score']
            ?? $this->statusToScore($counselling?->status)
            ?? $this->statusToScore($support?->counselling_status);

        $welfareSummary = $input['welfare_summary']
            ?? $this->recordSummary($welfare?->category, $welfare?->status, $welfare?->notes)
            ?? $support?->welfare_status;
        $healthSummary = $input['health_summary']
            ?? $this->recordSummary($health?->category, $health?->status, $health?->notes)
            ?? $support?->health_status;
        $counsellingSummary = $input['counselling_summary']
            ?? $this->recordSummary($counselling?->counsellor, $counselling?->status, $counselling?->notes)
            ?? $support?->counselling_status;

        $schoolName = $enrollment?->school_name
            ?: $support?->school_name
            ?: $child->school;

        $feeStatus = $fee?->status ?: $support?->school_fees_status;

        return TermlyEvaluation::query()->updateOrCreate(
            [
                'child_id' => $child->id,
                'term_label' => $term,
            ],
            [
                'education_support_id' => $support?->id,
                'prepared_by' => $actor?->id,
                'academic_score' => $academic,
                'attendance_percent' => $input['attendance_percent']
                    ?? $academicEntry?->attendance_percent
                    ?? $child->attendance_percent
                    ?? $support?->academic_monitoring_percent,
                'welfare_score' => $welfareScore,
                'health_score' => $healthScore,
                'counselling_score' => $counsellingScore,
                'welfare_summary' => $welfareSummary,
                'health_summary' => $healthSummary,
                'counselling_summary' => $counsellingSummary,
                'summary' => $input['summary'] ?? $this->defaultSummary($child, $schoolName, $feeStatus, $term),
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
            'excellent', 'stable', 'good', 'on_track', 'completed', 'paid', 'closed' => 90,
            'fair', 'monitoring', 'partial', 'in_progress' => 70,
            'needs_attention', 'at_risk', 'pending', 'scheduled', 'open' => 45,
            'critical', 'failed', 'overdue' => 25,
            default => 60,
        };
    }

    private function recordSummary(?string $label, ?string $status, ?string $notes): ?string
    {
        $parts = array_filter([$label, $status, $notes]);

        return $parts === [] ? null : implode(' — ', $parts);
    }

    private function defaultSummary(Child $child, ?string $school, ?string $feeStatus, string $term): string
    {
        $schoolLabel = $school ?: 'their school';
        $fees = $feeStatus ? " School fees: {$feeStatus}." : '';

        return "Termly evaluation for {$child->full_name} ({$term}) at {$schoolLabel}.{$fees}";
    }
}
