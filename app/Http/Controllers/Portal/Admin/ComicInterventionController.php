<?php

namespace App\Http\Controllers\Portal\Admin;

use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicScope;
use App\Comic\ComicInterventionPlanner;
use App\Comic\ComicJourneySync;
use App\Comic\ComicProgrammeAccess;
use App\Enums\ComicInterventionStatus;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\Concerns\UpdatesComicIntervention;
use App\Models\ComicAssessment;
use App\Models\ComicIntervention;
use App\Support\Comic\ComicNavigation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComicInterventionController extends Controller
{
    use UpdatesComicIntervention;

    public function __construct(
        private ComicProgrammeAccess $access,
        private ComicScope $scope,
        private ComicInterventionPlanner $planner,
        private ComicJourneySync $journeys,
    ) {}

    public function index(Request $request): View
    {
        $user = $this->authenticatedUser();
        abort_unless($user->can(ComicPermission::INTERVENTIONS_VIEW) || $user->can(ComicPermission::INTERVENTIONS_MANAGE), 404);

        $interventions = ComicIntervention::query()->with('church')->latest('id');

        if (! $this->scope->seesAll($user)) {
            $interventions->whereIn('church_id', $this->scope->churches($user)->select('churches.id'));
        }

        if ($request->filled('church_id')) {
            $interventions->where('church_id', $request->integer('church_id'));
        }

        return view('pages.portal.comic.interventions', [
            'user' => $user,
            'groups' => ComicNavigation::admin('comic-interventions'),
            'interventions' => $interventions->paginate(20)->withQueryString(),
            'church' => null,
            'canEdit' => false,
            'editRoute' => 'portal.admin.comic.interventions.edit',
            'updateRoute' => 'portal.admin.comic.interventions.update',
        ]);
    }

    public function edit(ComicIntervention $intervention): View
    {
        $intervention->loadMissing('church');
        $user = $this->authenticatedUser();
        abort_unless($intervention->church && $this->access->viewPlan($user, $intervention->church), 403);

        return view('pages.portal.comic.intervention', [
            'user' => $user,
            'groups' => ComicNavigation::admin('comic-interventions'),
            'intervention' => $intervention,
            'statuses' => ComicInterventionStatus::cases(),
            'canEdit' => $this->access->editPlan($user, $intervention->church),
            'updateRoute' => 'portal.admin.comic.interventions.update',
            'backRoute' => route('portal.admin.comic.interventions.index', ['church_id' => $intervention->church_id]),
        ]);
    }

    public function update(Request $request, ComicIntervention $intervention): RedirectResponse
    {
        $intervention->loadMissing('church');
        $user = $this->authenticatedUser();
        abort_unless($intervention->church && $this->access->editPlan($user, $intervention->church), 403);

        $this->saveIntervention($intervention, $request);

        if ($intervention->church) {
            $this->journeys->sync($intervention->church);
        }

        return redirect()
            ->route('portal.admin.comic.interventions.edit', $intervention)
            ->with('status', 'Intervention saved.');
    }

    public function rebuild(ComicAssessment $assessment): RedirectResponse
    {
        if (! $this->access->configureRules($this->authenticatedUser())) {
            abort(404);
        }

        $this->planner->rebuild($assessment);
        $assessment->loadMissing('church');

        if ($assessment->church) {
            $this->journeys->sync($assessment->church);
        }

        return redirect()
            ->route('portal.admin.comic.interventions.index', ['church_id' => $assessment->church_id])
            ->with('status', 'Intervention plan rebuilt from the assessment.');
    }
}
