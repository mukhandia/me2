<?php

namespace App\Services\Learning;

use App\Enums\Learning\ProgressStatus;
use App\Enums\Learning\SubmissionStatus;
use App\Models\Learning\Assignment;
use App\Models\Learning\AssignmentSubmission;
use App\Models\Learning\Enrollment;
use App\Models\Learning\Quiz;

/**
 * Decides whether an enrollment has met the course's configurable gates.
 * Lesson progress is 100 when a course has no required lessons.
 * A required quiz, assignment, or attendance gate with nothing to complete
 * is treated as satisfied, except attendance: zero sessions scores 0.
 */
class CompletionEvaluator
{
    public function progressPercent(Enrollment $enrollment): int
    {
        $enrollment->loadMissing([
            'course.lessons',
            'course.quizzes',
            'course.assignments',
            'lessonProgress',
            'quizAttempts',
            'submissions.assignment',
            'attendanceRecords',
        ]);

        $parts = [$this->lessonPercent($enrollment)];
        $course = $enrollment->course;

        if ($course->require_quiz_pass) {
            $parts[] = $this->quizPercent($enrollment);
        }

        if ($course->require_assignments) {
            $parts[] = $this->assignmentPercent($enrollment);
        }

        if ($course->require_attendance) {
            $parts[] = $enrollment->attendanceSummary()['percent'] ?? 0;
        }

        return (int) round(array_sum($parts) / count($parts));
    }

    public function isComplete(Enrollment $enrollment): bool
    {
        $enrollment->loadMissing([
            'course.lessons',
            'course.quizzes',
            'course.assignments',
            'lessonProgress',
            'quizAttempts',
            'submissions.assignment',
            'attendanceRecords',
        ]);

        $course = $enrollment->course;

        if ($this->lessonPercent($enrollment) < $course->lessons_required_percent) {
            return false;
        }

        if ($course->require_quiz_pass) {
            foreach ($course->quizzes->where('is_required', true) as $quiz) {
                if (! $this->quizPassed($enrollment, $quiz)) {
                    return false;
                }
            }
        }

        if ($course->require_assignments) {
            foreach ($course->assignments->where('is_required', true) as $assignment) {
                if (! $this->assignmentPassed($enrollment, $assignment)) {
                    return false;
                }
            }
        }

        if ($course->require_attendance) {
            $required = $course->attendance_required_percent ?? 100;
            $percent = $enrollment->attendanceSummary()['percent'] ?? 0;

            if ($percent < $required) {
                return false;
            }
        }

        return true;
    }

    public function lessonPercent(Enrollment $enrollment): int
    {
        $required = $enrollment->course->lessons->where('is_required', true);

        if ($required->isEmpty()) {
            return 100;
        }

        $requiredIds = $required->modelKeys();
        $completed = $enrollment->lessonProgress
            ->filter(fn ($progress) => $progress->status === ProgressStatus::Completed && in_array($progress->lesson_id, $requiredIds, true))
            ->count();

        return (int) round($completed / $required->count() * 100);
    }

    public function quizPercent(Enrollment $enrollment): int
    {
        $required = $enrollment->course->quizzes->where('is_required', true);

        if ($required->isEmpty()) {
            return 100;
        }

        $passed = $required->filter(fn (Quiz $quiz) => $this->quizPassed($enrollment, $quiz))->count();

        return (int) round($passed / $required->count() * 100);
    }

    public function assignmentPercent(Enrollment $enrollment): int
    {
        $required = $enrollment->course->assignments->where('is_required', true);

        if ($required->isEmpty()) {
            return 100;
        }

        $passed = $required->filter(fn (Assignment $assignment) => $this->assignmentPassed($enrollment, $assignment))->count();

        return (int) round($passed / $required->count() * 100);
    }

    public function quizPassed(Enrollment $enrollment, Quiz $quiz): bool
    {
        return $enrollment->quizAttempts
            ->where('quiz_id', $quiz->id)
            ->contains(fn ($attempt) => $attempt->passed);
    }

    public function assignmentPassed(Enrollment $enrollment, Assignment $assignment): bool
    {
        $submission = $enrollment->submissions->firstWhere('assignment_id', $assignment->id);

        if (! $submission instanceof AssignmentSubmission) {
            return false;
        }

        if ($submission->status !== SubmissionStatus::Graded || $submission->score === null) {
            return false;
        }

        return $submission->score >= $assignment->passingScore();
    }
}
