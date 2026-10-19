<?php

namespace App\Services\Learning;

use App\Enums\Learning\EnrollmentStatus;
use App\Models\Learning\Certificate;
use App\Models\Learning\Enrollment;
use Illuminate\Support\Facades\DB;

class LearningProgress
{
    public function __construct(
        private readonly CompletionEvaluator $evaluator,
        private readonly CertificateIssuer $certificates,
    ) {}

    public function sync(Enrollment $enrollment): Enrollment
    {
        return DB::transaction(function () use ($enrollment) {
            $enrollment = Enrollment::query()->lockForUpdate()->findOrFail($enrollment->id);
            $enrollment->load([
                'course.lessons',
                'course.quizzes',
                'course.assignments',
                'lessonProgress',
                'quizAttempts',
                'submissions.assignment',
                'attendanceRecords',
                'user',
            ]);

            if ($enrollment->status === EnrollmentStatus::Withdrawn) {
                return $enrollment;
            }

            $percent = $this->evaluator->progressPercent($enrollment);
            $enrollment->progress_percent = $percent;

            if ($percent > 0 && $enrollment->started_at === null && $enrollment->status !== EnrollmentStatus::Completed) {
                $enrollment->started_at = now();
                $enrollment->status = EnrollmentStatus::InProgress;
            }

            $alreadyComplete = $enrollment->status === EnrollmentStatus::Completed;

            if (! $alreadyComplete && $this->evaluator->isComplete($enrollment)) {
                $enrollment->status = EnrollmentStatus::Completed;
                $enrollment->completed_at = now();
                $enrollment->progress_percent = 100;
            }

            $enrollment->save();

            if ($enrollment->status === EnrollmentStatus::Completed) {
                $this->certificates->issue($enrollment);
            }

            return $enrollment->refresh();
        });
    }

    public function certificateFor(Enrollment $enrollment): ?Certificate
    {
        return $enrollment->certificate()->first();
    }
}
