<?php

namespace App\Http\Controllers\Portal\Intake;

use App\Enums\ChildStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\Intake\StoreIntakeChildRequest;
use App\Http\Requests\Portal\Intake\TransitionIntakeRequest;
use App\Http\Requests\Portal\Intake\UpdateIntakeChildRequest;
use App\Models\Child;
use App\Services\Intake\IntakeWorkflow;
use App\Support\Admin\AdminTables;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class IntakeController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Child::class);

        $status = $request->string('status')->toString();

        $children = Child::query()
            ->with(['intakeOwner'])
            ->when(
                $status !== '' && $status !== 'all' && $status !== 'pipeline',
                fn ($q) => $q->where('status', $status),
                function ($q): void {
                    $q->where(function ($inner): void {
                        $inner->inIntake()->orWhere('status', ChildStatus::Approved->value);
                    });
                },
            )
            ->orderByRaw("CASE status
                WHEN 'scouted' THEN 1
                WHEN 'needs_assessment' THEN 2
                WHEN 'profiled' THEN 3
                WHEN 'in_review' THEN 4
                WHEN 'approved' THEN 5
                WHEN 'rejected' THEN 6
                ELSE 7 END")
            ->orderByDesc('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('pages.portal.intake.index', [
            'children' => $children,
            'statusFilter' => $status !== '' ? $status : 'pipeline',
            'statuses' => ChildStatus::intakeValues(),
            'statusCounts' => Child::query()
                ->whereIn('status', ChildStatus::intakeValues())
                ->selectRaw('status, COUNT(*) as aggregate')
                ->groupBy('status')
                ->pluck('aggregate', 'status'),
            'pipelineCount' => Child::query()
                ->where(function ($q): void {
                    $q->inIntake()->orWhere('status', ChildStatus::Approved->value);
                })
                ->count(),
            'groups' => AdminTables::staffNavGroups('intake', $this->authenticatedUser()),
            'user' => $this->authenticatedUser(),
        ]);
    }

    public function store(StoreIntakeChildRequest $request, IntakeWorkflow $workflow): RedirectResponse
    {
        Gate::authorize('create', Child::class);

        $child = $workflow->scout($request->validated(), $this->authenticatedUser());

        return redirect()
            ->route('portal.admin.intake.show', $child)
            ->with('status', 'Community scout record created.');
    }

    public function show(Child $child): View
    {
        Gate::authorize('update', $child);

        $child->load(['intakeOwner', 'sponsorships.sponsor', 'statusTransitions.actor']);

        return view('pages.portal.intake.show', [
            'child' => $child,
            'nextStatuses' => ChildStatus::from($child->status)->normalize()->allowedTransitions(),
            'groups' => AdminTables::staffNavGroups('intake', $this->authenticatedUser()),
            'user' => $this->authenticatedUser(),
        ]);
    }

    public function update(UpdateIntakeChildRequest $request, Child $child): RedirectResponse
    {
        Gate::authorize('update', $child);

        $child->update($request->validated());

        return back()->with('status', 'Intake profile updated.');
    }

    public function transition(TransitionIntakeRequest $request, Child $child, IntakeWorkflow $workflow): RedirectResponse
    {
        Gate::authorize('update', $child);

        $next = ChildStatus::from($request->string('status')->toString());
        $extra = array_filter([
            'needs_assessment' => $request->input('needs_assessment'),
            'profile_notes' => $request->input('profile_notes'),
            'intake_notes' => $request->input('intake_notes'),
            'rejection_reason' => $request->input('rejection_reason'),
            'is_featured' => $request->boolean('is_featured'),
            'photo_consent' => $request->boolean('photo_consent'),
            'public_story' => $request->input('public_story'),
        ], fn ($value) => $value !== null && $value !== '');

        if ($request->has('is_featured')) {
            $extra['is_featured'] = $request->boolean('is_featured');
        }
        if ($request->has('photo_consent')) {
            $extra['photo_consent'] = $request->boolean('photo_consent');
        }

        $workflow->transition($child, $next, $this->authenticatedUser(), $extra);

        return back()->with('status', 'Intake status updated to '.$next->label().'.');
    }
}
