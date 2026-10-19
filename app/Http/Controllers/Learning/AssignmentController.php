<?php

namespace App\Http\Controllers\Learning;

use App\Enums\Learning\SubmissionStatus;
use App\Http\Controllers\Controller;
use App\Models\Learning\Assignment;
use App\Models\Learning\AssignmentSubmission;
use App\Models\Learning\Enrollment;
use App\Services\Learning\LearningProgress;
use App\Support\Learning\LearningAccess;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function __construct(private readonly LearningProgress $progress) {}

    public function show(Request $request, Enrollment $enrollment, Assignment $assignment): View
    {
        $this->authorizeAssignment($request, $enrollment, $assignment);

        $submission = AssignmentSubmission::query()
            ->where('enrollment_id', $enrollment->id)
            ->where('assignment_id', $assignment->id)
            ->first();

        return view('learning.assignment', [
            'enrollment' => $enrollment,
            'assignment' => $assignment,
            'submission' => $submission,
        ]);
    }

    public function store(Request $request, Enrollment $enrollment, Assignment $assignment): RedirectResponse
    {
        $this->authorizeAssignment($request, $enrollment, $assignment);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:20000'],
        ]);

        AssignmentSubmission::query()->updateOrCreate(
            [
                'enrollment_id' => $enrollment->id,
                'assignment_id' => $assignment->id,
            ],
            [
                'body' => $data['body'],
                'score' => null,
                'status' => SubmissionStatus::Submitted,
                'submitted_at' => now(),
                'graded_at' => null,
                'graded_by' => null,
            ],
        );

        $this->progress->sync($enrollment);

        return redirect()
            ->route('learning.assignments.show', [$enrollment, $assignment])
            ->with('status', 'Assignment submitted. It counts once a trainer grades it.');
    }

    public function grade(Request $request, AssignmentSubmission $submission): RedirectResponse
    {
        $submission->load('assignment.course', 'enrollment');
        abort_unless(LearningAccess::canTrainCourse($request->user(), $submission->assignment->course), 403);

        $data = $request->validate([
            'score' => ['required', 'integer', 'min:0', 'max:'.$submission->assignment->max_score],
        ]);

        $submission->update([
            'score' => $data['score'],
            'status' => SubmissionStatus::Graded,
            'graded_at' => now(),
            'graded_by' => $request->user()->id,
        ]);

        $this->progress->sync($submission->enrollment);

        return back()->with('status', 'Assignment graded.');
    }

    private function authorizeAssignment(Request $request, Enrollment $enrollment, Assignment $assignment): void
    {
        $user = $request->user();

        abort_unless(LearningAccess::canParticipate($user) || LearningAccess::canManage($user), 403);
        abort_unless($enrollment->isAccessibleBy($user), 403);
        abort_unless($assignment->course_id === $enrollment->course_id, 404);
    }
}
