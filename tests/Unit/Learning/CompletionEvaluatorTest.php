<?php

use App\Enums\Learning\ProgressStatus;
use App\Models\Learning\Course;
use App\Models\Learning\Enrollment;
use App\Models\Learning\Lesson;
use App\Models\Learning\LessonProgress;
use App\Services\Learning\CompletionEvaluator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('lesson progress is measured against required lessons only', function () {
    $course = Course::factory()->published()->create([
        'lessons_required_percent' => 50,
        'require_quiz_pass' => false,
        'require_assignments' => false,
        'require_attendance' => false,
    ]);
    $required = Lesson::factory()->create(['course_id' => $course->id, 'is_required' => true, 'position' => 1]);
    Lesson::factory()->create(['course_id' => $course->id, 'is_required' => true, 'position' => 2]);
    Lesson::factory()->create(['course_id' => $course->id, 'is_required' => false, 'position' => 3]);

    $enrollment = Enrollment::factory()->create(['course_id' => $course->id]);

    LessonProgress::query()->create([
        'enrollment_id' => $enrollment->id,
        'lesson_id' => $required->id,
        'status' => ProgressStatus::Completed,
        'watched_percent' => 100,
        'completed_at' => now(),
    ]);

    $evaluator = app(CompletionEvaluator::class);
    $enrollment->refresh();

    expect($evaluator->lessonPercent($enrollment))->toBe(50)
        ->and($evaluator->isComplete($enrollment))->toBeTrue()
        ->and($evaluator->progressPercent($enrollment))->toBe(50);
});

test('a course with no required lessons still satisfies the lesson gate', function () {
    $course = Course::factory()->published()->create([
        'lessons_required_percent' => 100,
        'require_quiz_pass' => false,
        'require_assignments' => false,
        'require_attendance' => false,
    ]);
    $enrollment = Enrollment::factory()->create(['course_id' => $course->id]);
    $evaluator = app(CompletionEvaluator::class);

    expect($evaluator->lessonPercent($enrollment))->toBe(100)
        ->and($evaluator->isComplete($enrollment))->toBeTrue();
});

test('attendance below the course threshold is incomplete', function () {
    $course = Course::factory()->published()->create([
        'lessons_required_percent' => 0,
        'require_quiz_pass' => false,
        'require_assignments' => false,
        'require_attendance' => true,
        'attendance_required_percent' => 80,
    ]);
    $enrollment = Enrollment::factory()->create(['course_id' => $course->id]);
    $session = $course->attendanceSessions()->create([
        'title' => 'Lab',
        'held_on' => now()->toDateString(),
    ]);
    $enrollment->attendanceRecords()->create([
        'session_id' => $session->id,
        'status' => 'absent',
    ]);

    expect(app(CompletionEvaluator::class)->isComplete($enrollment->fresh()))->toBeFalse();
});
