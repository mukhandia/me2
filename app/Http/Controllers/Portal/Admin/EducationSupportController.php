<?php

namespace App\Http\Controllers\Portal\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\SponsorDashboardController;
use App\Http\Requests\Portal\StoreEducationSupportRequest;
use App\Http\Requests\Portal\StoreTermlyEvaluationRequest;
use App\Http\Requests\Portal\UpdateEducationSupportRequest;
use App\Http\Requests\Portal\UpdateTermlyEvaluationRequest;
use App\Models\Child;
use App\Models\EducationSupport;
use App\Models\TermlyEvaluation;
use App\Services\Education\TermlyEvaluationService;
use App\Support\Admin\AdminTables;
use App\Support\RecordsAuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EducationSupportController extends Controller
{
    public function index(): View
    {
        abort_unless($this->user()?->isProgrammeStaff(), 403);

        $supports = EducationSupport::query()
            ->with(['child', 'recorder'])
            ->latest('id')
            ->paginate(10);

        $children = Child::query()->orderBy('first_name')->orderBy('last_name')->get();
        $recentPhotos = \App\Models\ChildPhoto::query()
            ->with('child')
            ->latest('id')
            ->limit(40)
            ->get();

        $user = $this->user();

        return view('pages.portal.admin-education', [
            'supports' => $supports,
            'children' => $children,
            'recentPhotos' => $recentPhotos,
            'evaluations' => TermlyEvaluation::query()->with('child')->latest('evaluated_at')->limit(10)->get(),
            'deskLinks' => $user?->isAdmin() ? $this->deskLinks() : [],
            'groups' => AdminTables::staffNavGroups('education', $user),
            'user' => $user,
            'enrollmentStatuses' => EducationSupport::ENROLLMENT_STATUSES,
            'feeStatuses' => EducationSupport::FEE_STATUSES,
            'supportStatuses' => EducationSupport::SUPPORT_STATUSES,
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

        return redirect()
            ->route('portal.admin.education.evaluations.show', $evaluation)
            ->with('status', 'Termly evaluation saved.');
    }

    public function updateEvaluation(
        UpdateTermlyEvaluationRequest $request,
        TermlyEvaluation $termlyEvaluation,
        TermlyEvaluationService $evaluations,
        RecordsAuditLog $auditLog,
    ): RedirectResponse {
        abort_unless($this->user()?->isProgrammeStaff(), 403);

        $evaluation = $evaluations->createOrUpdate(
            $termlyEvaluation->child,
            [
                ...$request->validated(),
                'child_id' => $termlyEvaluation->child_id,
            ],
            $this->authenticatedUser(),
        );

        $auditLog->record($this->user(), "Updated termly evaluation #{$evaluation->id}");

        return redirect()
            ->route('portal.admin.education.evaluations.show', $evaluation)
            ->with('status', 'Termly evaluation updated.');
    }

    public function showEvaluation(TermlyEvaluation $termlyEvaluation): View
    {
        abort_unless($this->user()?->isProgrammeStaff() || $this->user()?->isSponsor(), 403);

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

        $user = $this->user();

        return view('pages.portal.termly-evaluation', [
            'evaluation' => $termlyEvaluation,
            'user' => $user,
            'groups' => $user?->isProgrammeStaff()
                ? AdminTables::staffNavGroups('education', $user)
                : SponsorDashboardController::navGroups('child'),
        ]);
    }

    /**
     * @return list<array{label: string, description: string, href: string}>
     */
    private function deskLinks(): array
    {
        return [
            [
                'label' => 'School enrollments',
                'description' => 'Placements, grades, and enrollment dates',
                'href' => route('portal.admin.tables.show', 'school-enrollments'),
            ],
            [
                'label' => 'School fee supports',
                'description' => 'Fee amounts, terms, and payment status',
                'href' => route('portal.admin.tables.show', 'school-fee-supports'),
            ],
            [
                'label' => 'Welfare supports',
                'description' => 'Structured welfare case history',
                'href' => route('portal.admin.tables.show', 'welfare-supports'),
            ],
            [
                'label' => 'Health supports',
                'description' => 'Health visits and follow-up notes',
                'href' => route('portal.admin.tables.show', 'health-supports'),
            ],
            [
                'label' => 'Counselling records',
                'description' => 'Sessions, counsellors, and follow-ups',
                'href' => route('portal.admin.tables.show', 'counselling-records'),
            ],
            [
                'label' => 'Academic monitoring',
                'description' => 'Term scores, attendance, and subjects',
                'href' => route('portal.admin.tables.show', 'academic-monitoring'),
            ],
            [
                'label' => 'Education supports',
                'description' => 'Case hub summaries (AJAX table)',
                'href' => route('portal.admin.tables.show', 'education-supports'),
            ],
            [
                'label' => 'Termly evaluations',
                'description' => 'Editable reports for sponsors and admins',
                'href' => route('portal.admin.tables.show', 'termly-evaluations'),
            ],
        ];
    }
}
