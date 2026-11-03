<?php

use App\Enums\Learning\EnrollmentStatus;
use App\Enums\Learning\ResourceKind;
use App\Models\Church;
use App\Models\Learning\Assignment;
use App\Models\Learning\Course;
use App\Models\Learning\Enrollment;
use App\Models\Learning\LearningResource;
use App\Models\Learning\Lesson;
use App\Models\Learning\Quiz;
use App\Models\Learning\QuizQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Learning\LearningHttp;

uses(RefreshDatabase::class);

test('participants can register once for a published course', function () {
    $course = Course::factory()->published()->create();
    $participant = LearningHttp::participant();

    $this->actingAs($participant)
        ->post(route('learning.courses.register', $course))
        ->assertRedirect();

    $enrollment = Enrollment::query()->where('user_id', $participant->id)->where('course_id', $course->id)->first();

    expect($enrollment)->not->toBeNull()
        ->and($enrollment->status)->toBe(EnrollmentStatus::Registered);

    $this->actingAs($participant)
        ->post(route('learning.courses.register', $course))
        ->assertRedirect(route('learning.learn', $enrollment));

    expect(Enrollment::query()->count())->toBe(1);

    $owner = User::factory()->church()->create();
    $church = Church::query()->create([
        'user_id' => $owner->id,
        'name' => 'Scoped Chapel',
    ]);
    $scoped = LearningHttp::participant();
    $scoped->comicRoleAssignments()->update(['church_id' => $church->id]);
    $scopedCourse = Course::factory()->published()->create();

    $this->actingAs($scoped)
        ->post(route('learning.courses.register', $scopedCourse))
        ->assertRedirect();

    expect(Enrollment::query()->where('user_id', $scoped->id)->value('church_id'))->toBe($church->id);

    $this->actingAs($participant)
        ->get(route('learning.my'))
        ->assertOk()
        ->assertSee($course->title);
});

test('guests cannot register and archived courses stay closed', function () {
    $course = Course::factory()->published()->create();
    $archived = Course::factory()->archived()->create();

    $this->post(route('learning.courses.register', $course))
        ->assertNotFound();

    $this->actingAs(LearningHttp::participant())
        ->post(route('learning.courses.register', $archived))
        ->assertNotFound();
});

test('lesson progress and a passing quiz complete the course', function () {
    [$course, $lesson, $quiz, $question] = completableCourse();
    $participant = LearningHttp::participant();

    $this->actingAs($participant)
        ->post(route('learning.courses.register', $course));

    $enrollment = Enrollment::query()->first();

    $this->actingAs($participant)
        ->post(route('learning.lessons.complete', [$enrollment, $lesson]))
        ->assertRedirect();

    $enrollment->refresh();

    expect($enrollment->status)->toBe(EnrollmentStatus::InProgress)
        ->and($enrollment->progress_percent)->toBeGreaterThan(0)
        ->and($enrollment->certificate)->toBeNull();

    $this->actingAs($participant)
        ->post(route('learning.quizzes.store', [$enrollment, $quiz]), [
            'answers' => [$question->id => 1],
        ])
        ->assertRedirect()
        ->assertSessionHas('status');

    expect($enrollment->fresh()->status)->not->toBe(EnrollmentStatus::Completed);

    $this->actingAs($participant)
        ->post(route('learning.quizzes.store', [$enrollment, $quiz]), [
            'answers' => [$question->id => 0],
        ])
        ->assertRedirect();

    $enrollment->refresh();

    expect($enrollment->status)->toBe(EnrollmentStatus::Completed)
        ->and($enrollment->progress_percent)->toBe(100)
        ->and($enrollment->completed_at)->not->toBeNull()
        ->and($enrollment->certificate)->not->toBeNull()
        ->and($enrollment->certificate->participant_name)->toBe($participant->name)
        ->and($enrollment->certificate->course_title)->toBe($course->title)
        ->and($enrollment->certificate->certificate_number)->toStartWith('COMIC-LC-');
});

test('required attendance blocks completion until the threshold is met', function () {
    $course = Course::factory()->published()->create([
        'lessons_required_percent' => 0,
        'require_quiz_pass' => false,
        'require_assignments' => false,
        'require_attendance' => true,
        'attendance_required_percent' => 100,
    ]);
    $participant = LearningHttp::participant();
    $admin = User::factory()->admin()->create();

    $this->actingAs($participant)->post(route('learning.courses.register', $course));
    $enrollment = Enrollment::query()->first();

    $this->actingAs($admin)
        ->post(route('learning.attendance.store', $course), [
            'title' => 'Workshop morning',
            'held_on' => now()->toDateString(),
        ])
        ->assertRedirect();

    $session = $course->attendanceSessions()->first();

    $this->actingAs($admin)
        ->post(route('learning.attendance.mark', $session), [
            'records' => [$enrollment->id => 'absent'],
        ])
        ->assertRedirect();

    expect($enrollment->fresh()->status)->not->toBe(EnrollmentStatus::Completed);

    $this->actingAs($admin)
        ->get(route('learning.attendance.show', $course))
        ->assertOk()
        ->assertSee('Workshop morning')
        ->assertSee($participant->name);

    $this->actingAs($admin)
        ->post(route('learning.attendance.mark', $session), [
            'records' => [$enrollment->id => 'present'],
        ])
        ->assertRedirect();

    expect($enrollment->fresh()->status)->toBe(EnrollmentStatus::Completed)
        ->and($enrollment->fresh()->certificate)->not->toBeNull();

    $this->actingAs($participant)
        ->post(route('learning.attendance.mark', $session), [
            'records' => [$enrollment->id => 'absent'],
        ])
        ->assertNotFound();
});

test('a graded assignment can satisfy the assignment gate', function () {
    $course = Course::factory()->published()->create([
        'lessons_required_percent' => 0,
        'require_quiz_pass' => false,
        'require_assignments' => true,
        'require_attendance' => false,
    ]);
    $assignment = Assignment::factory()->create([
        'course_id' => $course->id,
        'max_score' => 100,
        'is_required' => true,
    ]);
    $participant = LearningHttp::participant();
    $admin = User::factory()->admin()->create();

    $this->actingAs($participant)->post(route('learning.courses.register', $course));
    $enrollment = Enrollment::query()->first();

    $this->actingAs($participant)
        ->post(route('learning.assignments.store', [$enrollment, $assignment]), [
            'body' => 'We will brief the congregation before we publish.',
        ])
        ->assertRedirect();

    expect($enrollment->fresh()->status)->not->toBe(EnrollmentStatus::Completed);

    $submission = $enrollment->submissions()->first();

    $this->actingAs($admin)
        ->post(route('learning.submissions.grade', $submission), ['score' => 80])
        ->assertRedirect();

    expect($enrollment->fresh()->status)->toBe(EnrollmentStatus::Completed);
});

test('enrolled participants can download a pdf resource', function () {
    Storage::fake('local');
    Storage::disk('local')->put('learning/resources/notes.pdf', '%PDF-1.4 notes');

    $course = Course::factory()->published()->create(['require_quiz_pass' => false]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id]);
    $resource = LearningResource::query()->create([
        'course_id' => $course->id,
        'lesson_id' => $lesson->id,
        'title' => 'Course notes',
        'kind' => ResourceKind::Pdf,
        'disk' => 'local',
        'path' => 'learning/resources/notes.pdf',
        'mime_type' => 'application/pdf',
    ]);
    $participant = LearningHttp::participant();
    $stranger = User::factory()->sponsor()->create();

    $this->actingAs($participant)->post(route('learning.courses.register', $course));
    $enrollment = Enrollment::query()->where('user_id', $participant->id)->first();

    $this->actingAs($participant)
        ->get(route('learning.resources.show', [$enrollment, $resource]))
        ->assertOk();

    $this->actingAs($stranger)
        ->get(route('learning.resources.show', [$enrollment, $resource]))
        ->assertNotFound();
});

/**
 * @return array{0: Course, 1: Lesson, 2: Quiz, 3: QuizQuestion}
 */
function completableCourse(): array
{
    $course = Course::factory()->published()->create([
        'require_quiz_pass' => true,
        'quiz_pass_score' => 70,
        'require_assignments' => false,
        'require_attendance' => false,
        'lessons_required_percent' => 100,
    ]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id, 'is_required' => true]);
    $quiz = Quiz::factory()->create([
        'course_id' => $course->id,
        'pass_score' => 70,
        'is_required' => true,
    ]);
    $question = QuizQuestion::factory()->create([
        'quiz_id' => $quiz->id,
        'options' => ['CoMiC Learning Centre', 'Somewhere else'],
        'correct_index' => 0,
    ]);

    return [$course, $lesson, $quiz, $question];
}
