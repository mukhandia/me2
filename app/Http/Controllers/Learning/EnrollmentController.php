<?php

namespace App\Http\Controllers\Learning;

use App\Comic\Payments\PaidCourseGate;
use App\Enums\Learning\CourseStatus;
use App\Enums\Learning\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Learning\Course;
use App\Models\Learning\Enrollment;
use App\Models\User;
use App\Notifications\Comic\ComicNotifier;
use App\Support\Learning\LearningAccess;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(LearningAccess::canParticipate($request->user()) || LearningAccess::canManage($request->user()), 404);

        $enrollments = Enrollment::query()
            ->forUser($request->user())
            ->with(['course.category', 'certificate'])
            ->latest('registered_at')
            ->get();

        return view('learning.my', [
            'enrollments' => $enrollments,
        ]);
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $user = $this->authenticatedUser();

        abort_unless(LearningAccess::canParticipate($user), 404);
        abort_unless($course->status === CourseStatus::Published, 404);

        $locked = app(PaidCourseGate::class)->redirectIfLocked($user, $course);

        if ($locked) {
            return $locked;
        }

        $enrollment = Enrollment::query()->firstOrCreate(
            [
                'course_id' => $course->id,
                'user_id' => $user->id,
            ],
            [
                'church_id' => $this->churchIdFor($user),
                'status' => EnrollmentStatus::Registered,
                'progress_percent' => 0,
                'registered_at' => now(),
            ],
        );

        if ($enrollment->wasRecentlyCreated) {
            app(ComicNotifier::class)->trainingRegistration(
                $user,
                __('Training registration'),
                __('You are registered for :course.', ['course' => $course->title]),
                route('learning.learn', $enrollment),
                ['course' => $course->title],
            );
        }

        $message = $enrollment->wasRecentlyCreated
            ? __('You are registered for :course.', ['course' => $course->title])
            : __('You are already registered for this course.');

        return redirect()
            ->route('learning.learn', $enrollment)
            ->with('status', $message);
    }

    /**
     * Dashboards count learning_enrollments by church_id. Prefer the church
     * profile, then the church on a CoMiC role assignment.
     */
    private function churchIdFor(User $user): ?int
    {
        if ($user->churchProfile?->id) {
            return (int) $user->churchProfile->id;
        }

        $assigned = $user->comicRoleAssignments()
            ->whereNotNull('church_id')
            ->value('church_id');

        return $assigned === null ? null : (int) $assigned;
    }
}
