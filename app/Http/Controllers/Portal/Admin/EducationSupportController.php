<?php

namespace App\Http\Controllers\Portal\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\AdminDashboardController;
use App\Http\Controllers\Portal\SponsorDashboardController;
use App\Http\Requests\Portal\StoreEducationSupportRequest;
use App\Http\Requests\Portal\StoreTermlyEvaluationRequest;
use App\Http\Requests\Portal\UpdateEducationSupportRequest;
use App\Models\Child;
use App\Models\EducationSupport;
use App\Models\TermlyEvaluation;
use App\Services\Education\TermlyEvaluationService;
use App\Support\RecordsAuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EducationSupportController extends Controller
{
    public function index(): View
    {
        abort_unless($this->user()?->isAdmin(), 403);

        $supports = EducationSupport::query()
            ->with(['child', 'recorder'])
            ->latest('id')
            ->paginate(20);

        $children = Child::query()->orderBy('first_name')->orderBy('last_name')->get();

        return view('pages.portal.admin-education', [
            'supports' => $supports,
            'children' => $children,
            'evaluations' => TermlyEvaluation::query()->with('child')->latest('evaluated_at')->limit(10)->get(),
            'groups' => AdminDashboardController::navGroups('education'),
            'user' => $this->user(),
        ]);
    }

    public function store(StoreEducationSupportRequest $request, RecordsAuditLog $auditLog): RedirectResponse
    {
        $support = EducationSupport::query()->create([
            ...$request->validated(),
            'recorded_by' => $this->authenticatedUser()->id,
        ]);

        $auditLog->record($this->user(), "Created education support #{$support->id}");

        return back()->with('status', 'Education support record created.');
    }

    public function update(UpdateEducationSupportRequest $request, EducationSupport $educationSupport, RecordsAuditLog $auditLog): RedirectResponse
    {
        $educationSupport->update($request->validated());
        $auditLog->record($this->user(), "Updated education support #{$educationSupport->id}");

        return back()->with('status', 'Education support record updated.');
    }

    public function storeEvaluation(
        StoreTermlyEvaluationRequest $request,
        TermlyEvaluationService $evaluations,
        RecordsAuditLog $auditLog,
    ): RedirectResponse {
        $child = Child::query()->findOrFail($request->integer('child_id'));
        $evaluation = $evaluations->createOrUpdate($child, $request->validated(), $this->authenticatedUser());
        $auditLog->record($this->user(), "Saved termly evaluation #{$evaluation->id}");

        return back()->with('status', 'Termly evaluation saved.');
    }

    public function showEvaluation(TermlyEvaluation $termlyEvaluation): View
    {
        abort_unless($this->user()?->isAdmin() || $this->user()?->isSponsor(), 403);

        if ($this->user()?->isSponsor()) {
            abort_unless(
                $termlyEvaluation->child
                    ->sponsorships()
                    ->where('user_id', $this->user()->id)
                    ->where('status', 'active')
                    ->exists(),
                403,
            );
        }

        $termlyEvaluation->load(['child', 'educationSupport', 'preparer']);

        return view('pages.portal.termly-evaluation', [
            'evaluation' => $termlyEvaluation,
            'user' => $this->user(),
            'groups' => $this->user()?->isAdmin()
                ? AdminDashboardController::navGroups('education')
                : SponsorDashboardController::navGroups('child'),
        ]);
    }
}
