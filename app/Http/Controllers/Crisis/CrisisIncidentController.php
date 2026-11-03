<?php

namespace App\Http\Controllers\Crisis;

use App\Communication\Access;
use App\Communication\Navigation;
use App\Communication\Permissions;
use App\Crisis\IncidentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Crisis\StoreCrisisIncidentLogRequest;
use App\Http\Requests\Crisis\StoreCrisisIncidentRequest;
use App\Http\Requests\Crisis\StoreCrisisReviewRequest;
use App\Models\Crisis\CrisisIncident;
use App\Models\Crisis\CrisisPlan;
use App\Security\SensitiveAudit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CrisisIncidentController extends Controller
{
    public function index(Request $request, SensitiveAudit $audit): View
    {
        $user = $this->authenticatedUser();
        abort_unless($user->can('viewAny', CrisisIncident::class), 403);

        $audit->record($user, SensitiveAudit::CRISIS_ACCESSED, 'Opened the crisis incident list', null, [
            'church_id' => $request->filled('church_id') ? $request->integer('church_id') : null,
        ]);

        $churchId = $request->filled('church_id') ? $request->integer('church_id') : null;

        if ($request->filled('church_id')) {
            Access::authorizeCrisisView($user, $churchId, null);
        }

        $incidents = CrisisIncident::query()
            ->with(['church', 'logger'])
            ->tap(fn ($query) => Access::constrainCrisis($query, $user))
            ->when($request->filled('church_id'), fn ($query) => $query->forScope($churchId))
            ->when($request->input('scope') === 'platform', function ($query) use ($user): void {
                Access::authorizeCrisisView($user, null, null);
                $query->forScope(null, null);
            })
            ->latest('occurred_at')
            ->paginate(15)
            ->withQueryString();

        return view('pages.crisis.incidents.index', [
            'incidents' => $incidents,
            'active' => 'crisis',
            'user' => $user,
            'groups' => Navigation::groups($user, 'crisis'),
        ]);
    }

    public function create(Request $request): View
    {
        $user = $this->authenticatedUser();
        abort_unless($user->can('create', CrisisIncident::class), 403);

        $churchId = $request->filled('church_id') ? $request->integer('church_id') : null;

        return view('pages.crisis.incidents.form', [
            'plans' => CrisisPlan::query()
                ->tap(fn ($query) => Access::constrainCrisis($query, $user))
                ->orderBy('title')
                ->get(),
            'churches' => Access::churchesFor($user, Permissions::CRISIS_INCIDENTS_LOG),
            'allowPlatform' => Access::allows($user, Permissions::CRISIS_INCIDENTS_LOG, null, null),
            'churchId' => $churchId,
            'active' => 'crisis',
            'user' => $user,
            'groups' => Navigation::groups($user, 'crisis'),
        ]);
    }

    public function store(StoreCrisisIncidentRequest $request): RedirectResponse
    {
        $churchId = $request->filled('church_id') ? $request->integer('church_id') : null;
        $hubId = $request->filled('hub_id') ? $request->integer('hub_id') : null;
        $planId = $request->validated('crisis_plan_id');

        if ($planId) {
            $plan = CrisisPlan::query()->find($planId);

            if ($plan === null || ! $request->user()->can('view', $plan)) {
                abort(404);
            }

            if ($plan->church_id !== $churchId) {
                return back()->withErrors([
                    'crisis_plan_id' => 'Choose a crisis plan in the same scope.',
                ])->withInput();
            }
        }

        $incident = CrisisIncident::query()->create([
            ...$request->safe()->only([
                'title',
                'description',
                'severity',
                'occurred_at',
                'location',
                'channels_affected',
                'actions_taken',
                'crisis_plan_id',
            ]),
            'church_id' => $churchId,
            'hub_id' => $hubId,
            'logged_by' => $request->user()->id,
            'status' => IncidentStatus::Open,
        ]);

        $incident->logs()->create([
            'user_id' => $request->user()->id,
            'entry' => 'Incident opened. '.$incident->description,
        ]);

        return redirect()
            ->route('crisis.incidents.show', $incident)
            ->with('status', 'Crisis incident logged.');
    }

    public function show(CrisisIncident $incident, SensitiveAudit $audit): View
    {
        $user = $this->authenticatedUser();

        if (! $user->can('view', $incident)) {
            abort(Access::canAnyCrisis($user) ? 404 : 403);
        }

        $audit->record($user, SensitiveAudit::CRISIS_ACCESSED, 'Viewed crisis incident #'.$incident->getKey(), $incident, [
            'church_id' => $incident->church_id,
        ]);

        $incident->load(['church', 'plan', 'logger', 'logs.user', 'review.conductor']);

        return view('pages.crisis.incidents.show', [
            'incident' => $incident,
            'canLog' => $user->can('log', $incident),
            'canReview' => $user->can('review', $incident),
            'active' => 'crisis',
            'user' => $user,
            'groups' => Navigation::groups($user, 'crisis'),
        ]);
    }

    public function storeLog(StoreCrisisIncidentLogRequest $request, CrisisIncident $incident): RedirectResponse
    {
        $incident->logs()->create([
            'user_id' => $request->user()->id,
            'entry' => $request->validated('entry'),
        ]);

        if ($request->filled('status')) {
            $incident->status = IncidentStatus::from($request->validated('status'));
        }

        if ($request->filled('actions_taken')) {
            $incident->actions_taken = $request->validated('actions_taken');
        }

        $incident->save();

        return redirect()
            ->route('crisis.incidents.show', $incident)
            ->with('status', 'Incident log added.');
    }

    public function storeReview(StoreCrisisReviewRequest $request, CrisisIncident $incident): RedirectResponse
    {
        $incident->review()->updateOrCreate(
            ['crisis_incident_id' => $incident->id],
            [
                'conducted_by' => $request->user()->id,
                'conducted_at' => $request->validated('conducted_at') ?? now(),
                'summary' => $request->validated('summary'),
                'what_worked' => $request->validated('what_worked'),
                'what_to_improve' => $request->validated('what_to_improve'),
                'follow_up_actions' => $request->validated('follow_up_actions'),
            ],
        );

        return redirect()
            ->route('crisis.incidents.show', $incident)
            ->with('status', 'Post-crisis review saved.');
    }
}
