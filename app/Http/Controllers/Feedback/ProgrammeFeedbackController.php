<?php

namespace App\Http\Controllers\Feedback;

use App\Enums\Feedback\FeedbackRole;
use App\Enums\Feedback\FeedbackSubject;
use App\Http\Controllers\Controller;
use App\Mentorship\Models\SupportRequest;
use App\Models\ComicIntervention;
use App\Models\Learning\Course;
use App\Models\ProgrammeFeedback;
use App\Support\Feedback\FeedbackAccess;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProgrammeFeedbackController extends Controller
{
    public function __construct(private readonly FeedbackAccess $access) {}

    public function course(Course $course): View
    {
        return $this->form(
            FeedbackSubject::Course,
            $course->title,
            route('feedback.courses.store', $course),
            $this->access->courseRoles($this->authenticatedUser(), $course),
        );
    }

    public function storeCourse(Request $request, Course $course): RedirectResponse
    {
        $roles = $this->access->courseRoles($this->authenticatedUser(), $course);
        $data = $this->validated($request, $roles);

        ProgrammeFeedback::query()->updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'role' => $data['role'],
                'subject_key' => 'course:'.$course->id,
            ],
            [
                'subject_type' => FeedbackSubject::Course,
                'course_id' => $course->id,
                'church_id' => $request->user()->churchProfile?->id,
                'rating' => $data['rating'],
                'effectiveness' => $data['effectiveness'],
                'improvement_areas' => $data['improvement_areas'] ?? null,
                'comments' => $data['comments'] ?? null,
            ],
        );

        return back()->with('status', __('Thank you. Your feedback has been recorded.'));
    }

    public function intervention(ComicIntervention $intervention): View
    {
        return $this->form(
            FeedbackSubject::Intervention,
            $intervention->name,
            route('feedback.interventions.store', $intervention),
            $this->access->interventionRoles($this->authenticatedUser(), $intervention),
        );
    }

    public function storeIntervention(Request $request, ComicIntervention $intervention): RedirectResponse
    {
        $roles = $this->access->interventionRoles($this->authenticatedUser(), $intervention);
        $data = $this->validated($request, $roles);

        ProgrammeFeedback::query()->updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'role' => $data['role'],
                'subject_key' => 'intervention:'.$intervention->id,
            ],
            [
                'subject_type' => FeedbackSubject::Intervention,
                'comic_intervention_id' => $intervention->id,
                'church_id' => $intervention->church_id,
                'rating' => $data['rating'],
                'effectiveness' => $data['effectiveness'],
                'improvement_areas' => $data['improvement_areas'] ?? null,
                'comments' => $data['comments'] ?? null,
            ],
        );

        return back()->with('status', __('Thank you. Your feedback has been recorded.'));
    }

    public function mentorship(SupportRequest $supportRequest): View
    {
        return $this->form(
            FeedbackSubject::Mentorship,
            $supportRequest->areaLabel(),
            route('feedback.mentorship.store', $supportRequest),
            $this->access->mentorshipRoles($this->authenticatedUser(), $supportRequest),
        );
    }

    public function storeMentorship(Request $request, SupportRequest $supportRequest): RedirectResponse
    {
        $roles = $this->access->mentorshipRoles($this->authenticatedUser(), $supportRequest);
        $data = $this->validated($request, $roles);

        ProgrammeFeedback::query()->updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'role' => $data['role'],
                'subject_key' => 'mentorship:'.$supportRequest->id,
            ],
            [
                'subject_type' => FeedbackSubject::Mentorship,
                'support_request_id' => $supportRequest->id,
                'church_id' => $supportRequest->church_id,
                'rating' => $data['rating'],
                'effectiveness' => $data['effectiveness'],
                'improvement_areas' => $data['improvement_areas'] ?? null,
                'comments' => $data['comments'] ?? null,
            ],
        );

        return back()->with('status', __('Thank you. Your feedback has been recorded.'));
    }

    public function rollup(): View
    {
        abort_unless($this->access->canReview($this->authenticatedUser()), 404);

        $feedback = ProgrammeFeedback::query();

        return view('feedback.rollup', [
            'count' => (clone $feedback)->count(),
            'averageRating' => round((float) (clone $feedback)->avg('rating'), 1),
            'averageEffectiveness' => round((float) (clone $feedback)->avg('effectiveness'), 1),
            'bySubject' => ProgrammeFeedback::query()
                ->selectRaw('subject_type, count(*) as total, avg(effectiveness) as effectiveness')
                ->groupBy('subject_type')
                ->get(),
            'improvements' => ProgrammeFeedback::query()->needsImprovement()->latest()->limit(20)->get(),
        ]);
    }

    /**
     * @param  list<FeedbackRole>  $roles
     */
    private function form(FeedbackSubject $subject, string $title, string $action, array $roles): View
    {
        abort_if($roles === [], 404);

        return view('feedback.form', [
            'subject' => $subject,
            'title' => $title,
            'action' => $action,
            'roles' => $roles,
        ]);
    }

    /**
     * @param  list<FeedbackRole>  $roles
     * @return array{role: string, rating: int, effectiveness: int, improvement_areas: ?string, comments: ?string}
     */
    private function validated(Request $request, array $roles): array
    {
        abort_if($roles === [], 404);

        return $request->validate([
            'role' => ['required', Rule::in(array_map(fn (FeedbackRole $role) => $role->value, $roles))],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'effectiveness' => ['required', 'integer', 'min:1', 'max:5'],
            'improvement_areas' => ['nullable', 'string', 'max:5000'],
            'comments' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
