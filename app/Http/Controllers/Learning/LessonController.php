<?php

namespace App\Http\Controllers\Learning;

use App\Enums\Learning\ProgressStatus;
use App\Http\Controllers\Controller;
use App\Models\Learning\Enrollment;
use App\Models\Learning\Lesson;
use App\Models\Learning\LessonProgress;
use App\Services\Learning\LearningProgress;
use App\Support\Learning\LearningAccess;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function __construct(private readonly LearningProgress $progress) {}

    public function show(Request $request, Enrollment $enrollment): View
    {
        $this->authorizeEnrollment($request, $enrollment);

        $enrollment->load([
            'course.lessons.resources',
            'course.quizzes',
            'course.assignments',
            'lessonProgress',
            'quizAttempts',
            'submissions',
            'certificate',
        ]);

        $lesson = $enrollment->course->lessons->firstWhere('id', $request->integer('lesson'))
            ?? $enrollment->course->lessons->first();

        return view('learning.learn', [
            'enrollment' => $enrollment,
            'lesson' => $lesson,
            'completedLessonIds' => $enrollment->lessonProgress
                ->filter(fn (LessonProgress $row) => $row->status === ProgressStatus::Completed)
                ->pluck('lesson_id')
                ->all(),
        ]);
    }

    public function complete(Request $request, Enrollment $enrollment, Lesson $lesson): RedirectResponse
    {
        $this->authorizeEnrollment($request, $enrollment);
        abort_unless($lesson->course_id === $enrollment->course_id, 404);

        LessonProgress::query()->updateOrCreate(
            [
                'enrollment_id' => $enrollment->id,
                'lesson_id' => $lesson->id,
            ],
            [
                'status' => ProgressStatus::Completed,
                'watched_percent' => 100,
                'completed_at' => now(),
            ],
        );

        $enrollment = $this->progress->sync($enrollment);

        return redirect()
            ->route('learning.learn', ['enrollment' => $enrollment, 'lesson' => $lesson->id])
            ->with('status', $enrollment->status->value === 'completed'
                ? 'Course complete. Your certificate is ready.'
                : 'Lesson marked complete.');
    }

    private function authorizeEnrollment(Request $request, Enrollment $enrollment): void
    {
        $user = $request->user();

        abort_unless(
            LearningAccess::canParticipate($user) || LearningAccess::canManage($user),
            404,
        );
        abort_unless($enrollment->isAccessibleBy($user), 404);
    }
}
