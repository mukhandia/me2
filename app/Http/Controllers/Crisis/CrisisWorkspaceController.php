<?php

namespace App\Http\Controllers\Crisis;

use App\Communication\Access;
use App\Communication\Navigation;
use App\Communication\Permissions;
use App\Crisis\GuidelineKind;
use App\Http\Controllers\Controller;
use App\Http\Requests\Crisis\SaveCrisisPlanRequest;
use App\Models\Crisis\CrisisApprovalStep;
use App\Models\Crisis\CrisisChecklistItem;
use App\Models\Crisis\CrisisEmergencyContact;
use App\Models\Crisis\CrisisGuideline;
use App\Models\Crisis\CrisisPlan;
use App\Models\Crisis\CrisisResponseTemplate;
use App\Models\User;
use App\Security\SensitiveAudit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CrisisWorkspaceController extends Controller
{
    public function index(Request $request, SensitiveAudit $audit): View
    {
        $user = $this->authenticatedUser();
        abort_unless(Access::canAnyCrisis($user), 403);

        $audit->record($user, SensitiveAudit::CRISIS_ACCESSED, 'Opened the crisis communication workspace', null, [
            'church_id' => $request->filled('church_id') ? $request->integer('church_id') : null,
            'hub_id' => $request->filled('hub_id') ? $request->integer('hub_id') : null,
        ]);

        $scope = $this->scope($request, $user);
        $plan = CrisisPlan::query()
            ->with(['checklistItems.completedBy', 'creator'])
            ->forScope($scope['churchId'], $scope['hubId'])
            ->latest()
            ->first();

        return view('pages.crisis.index', [
            'plan' => $plan,
            'contacts' => CrisisEmergencyContact::query()->forScope($scope['churchId'], $scope['hubId'])->orderBy('priority')->orderBy('name')->get(),
            'steps' => CrisisApprovalStep::query()->forScope($scope['churchId'], $scope['hubId'])->orderBy('level')->get(),
            'templates' => CrisisResponseTemplate::query()->forScope($scope['churchId'], $scope['hubId'])->orderBy('title')->get(),
            'guidelines' => CrisisGuideline::query()->forScope($scope['churchId'], $scope['hubId'])->orderBy('kind')->get(),
            'scope' => $scope,
            'canManage' => Access::allows($user, Permissions::CRISIS_MANAGE, $scope['churchId'], $scope['hubId']),
            'active' => 'crisis',
            'user' => $user,
            'groups' => Navigation::groups($user, 'crisis'),
        ]);
    }

    public function storePlan(SaveCrisisPlanRequest $request): RedirectResponse
    {
        $plan = CrisisPlan::query()->create([
            ...$request->safe()->only([
                'title',
                'status',
                'purpose',
                'spokesperson',
                'holding_statement',
                'internal_alert_process',
                'audience_notes',
                'church_id',
                'hub_id',
            ]),
            'created_by' => $request->user()->id,
        ]);
        $plan->seedDefaultChecklist();

        return $this->backToScope($plan->church_id)->with('status', 'Crisis communication plan saved.');
    }

    public function updatePlan(SaveCrisisPlanRequest $request, CrisisPlan $plan): RedirectResponse
    {
        $this->authorizePlan($request->user(), $plan, true);
        Access::authorize($request->user(), Permissions::CRISIS_MANAGE, $request->filled('church_id') ? $request->integer('church_id') : $plan->church_id, $plan->hub_id);

        $plan->update($request->safe()->only([
            'title',
            'status',
            'purpose',
            'spokesperson',
            'holding_statement',
            'internal_alert_process',
            'audience_notes',
            'church_id',
            'hub_id',
        ]));

        return $this->backToScope($plan->church_id)->with('status', 'Crisis communication plan updated.');
    }

    public function storeChecklistItem(Request $request, CrisisPlan $plan): RedirectResponse
    {
        $this->authorizePlan($request->user(), $plan, true);

        $data = $request->validate([
            'label' => ['required', 'string', 'max:180'],
            'details' => ['nullable', 'string', 'max:2000'],
        ]);

        $plan->checklistItems()->create([
            ...$data,
            'sort_order' => ((int) $plan->checklistItems()->max('sort_order')) + 1,
        ]);

        return $this->backToScope($plan->church_id)->with('status', 'Checklist item added.');
    }

    public function updateChecklistItem(Request $request, CrisisChecklistItem $item): RedirectResponse
    {
        $plan = $item->plan;
        abort_if($plan === null, 404);
        $this->authorizePlan($request->user(), $plan, true);

        $data = $request->validate([
            'is_complete' => ['required', 'boolean'],
        ]);

        $complete = (bool) $data['is_complete'];
        $item->update([
            'is_complete' => $complete,
            'completed_by' => $complete ? $request->user()->id : null,
            'completed_at' => $complete ? now() : null,
        ]);

        return $this->backToScope($plan->church_id)->with('status', 'Preparedness checklist updated.');
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $churchId = $request->filled('church_id') ? $request->integer('church_id') : null;
        $hubId = $request->filled('hub_id') ? $request->integer('hub_id') : null;
        Access::authorize($user, Permissions::CRISIS_MANAGE, $churchId, $hubId);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'role' => ['required', 'string', 'max:160'],
            'organization' => ['nullable', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:160'],
            'availability' => ['nullable', 'string', 'max:160'],
            'priority' => ['nullable', 'integer', 'min:1', 'max:99'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'crisis_plan_id' => ['nullable', 'integer', 'exists:crisis_plans,id'],
            'church_id' => ['nullable', 'integer', 'exists:churches,id'],
            'hub_id' => ['nullable', 'integer'],
        ]);

        CrisisEmergencyContact::query()->create([
            ...$data,
            'church_id' => $churchId,
            'hub_id' => $hubId,
            'priority' => $data['priority'] ?? 1,
        ]);

        return $this->backToScope($churchId)->with('status', 'Emergency contact saved.');
    }

    public function destroyContact(CrisisEmergencyContact $contact): RedirectResponse
    {
        $user = $this->authenticatedUser();
        Access::authorize($user, Permissions::CRISIS_MANAGE, $contact->church_id, $contact->hub_id);
        $churchId = $contact->church_id;
        $contact->delete();

        return $this->backToScope($churchId)->with('status', 'Emergency contact removed.');
    }

    public function storeStep(Request $request): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $churchId = $request->filled('church_id') ? $request->integer('church_id') : null;
        $hubId = $request->filled('hub_id') ? $request->integer('hub_id') : null;
        Access::authorize($user, Permissions::CRISIS_MANAGE, $churchId, $hubId);

        $data = $request->validate([
            'level' => ['required', 'integer', 'min:1', 'max:20'],
            'title' => ['required', 'string', 'max:160'],
            'responsibility' => ['required', 'string', 'max:2000'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'crisis_plan_id' => ['nullable', 'integer', 'exists:crisis_plans,id'],
        ]);

        CrisisApprovalStep::query()->create([
            ...$data,
            'church_id' => $churchId,
            'hub_id' => $hubId,
        ]);

        return $this->backToScope($churchId)->with('status', 'Approval step added.');
    }

    public function destroyStep(CrisisApprovalStep $step): RedirectResponse
    {
        $user = $this->authenticatedUser();
        Access::authorize($user, Permissions::CRISIS_MANAGE, $step->church_id, $step->hub_id);
        $churchId = $step->church_id;
        $step->delete();

        return $this->backToScope($churchId)->with('status', 'Approval step removed.');
    }

    public function storeTemplate(Request $request): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $churchId = $request->filled('church_id') ? $request->integer('church_id') : null;
        $hubId = $request->filled('hub_id') ? $request->integer('hub_id') : null;
        Access::authorize($user, Permissions::CRISIS_MANAGE, $churchId, $hubId);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'channel' => ['required', 'string', 'max:80'],
            'scenario' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'max:10000'],
        ]);

        CrisisResponseTemplate::query()->create([
            ...$data,
            'church_id' => $churchId,
            'hub_id' => $hubId,
        ]);

        return $this->backToScope($churchId)->with('status', 'Response template saved.');
    }

    public function destroyTemplate(CrisisResponseTemplate $template): RedirectResponse
    {
        $user = $this->authenticatedUser();
        Access::authorize($user, Permissions::CRISIS_MANAGE, $template->church_id, $template->hub_id);
        $churchId = $template->church_id;
        $template->delete();

        return $this->backToScope($churchId)->with('status', 'Response template removed.');
    }

    public function storeGuideline(Request $request): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $churchId = $request->filled('church_id') ? $request->integer('church_id') : null;
        $hubId = $request->filled('hub_id') ? $request->integer('hub_id') : null;
        Access::authorize($user, Permissions::CRISIS_MANAGE, $churchId, $hubId);

        $data = $request->validate([
            'kind' => ['required', Rule::enum(GuidelineKind::class)],
            'title' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'max:10000'],
        ]);

        CrisisGuideline::query()->create([
            ...$data,
            'church_id' => $churchId,
            'hub_id' => $hubId,
        ]);

        return $this->backToScope($churchId)->with('status', 'Guidance saved.');
    }

    public function destroyGuideline(CrisisGuideline $guideline): RedirectResponse
    {
        $user = $this->authenticatedUser();
        Access::authorize($user, Permissions::CRISIS_MANAGE, $guideline->church_id, $guideline->hub_id);
        $churchId = $guideline->church_id;
        $guideline->delete();

        return $this->backToScope($churchId)->with('status', 'Guidance removed.');
    }

    /**
     * @return array{churchId: ?int, hubId: ?int, platform: bool, churches: Collection, showPlatform: bool}
     */
    private function scope(Request $request, User $user): array
    {
        $churches = Access::churchesForAny($user, Permissions::crisis());
        $showPlatform = Access::canViewCrisis($user, null, null);

        if ($request->filled('church_id') && $request->input('church_id') !== 'platform') {
            $churchId = $request->integer('church_id');
            Access::authorizeCrisisView($user, $churchId, null);

            return [
                'churchId' => $churchId,
                'hubId' => null,
                'platform' => false,
                'churches' => $churches,
                'showPlatform' => $showPlatform,
            ];
        }

        if ($request->input('scope') === 'platform' || $request->input('church_id') === 'platform') {
            Access::authorizeCrisisView($user, null, null);

            return [
                'churchId' => null,
                'hubId' => null,
                'platform' => true,
                'churches' => $churches,
                'showPlatform' => true,
            ];
        }

        if ($churches->isNotEmpty()) {
            return [
                'churchId' => (int) $churches->first()->id,
                'hubId' => null,
                'platform' => false,
                'churches' => $churches,
                'showPlatform' => $showPlatform,
            ];
        }

        Access::authorizeCrisisView($user, null, null);

        return [
            'churchId' => null,
            'hubId' => null,
            'platform' => true,
            'churches' => $churches,
            'showPlatform' => true,
        ];
    }

    private function authorizePlan(?User $user, CrisisPlan $plan, bool $manage): void
    {
        if (! $user instanceof User) {
            abort(404);
        }

        if ($manage) {
            if ($user->can('update', $plan)) {
                return;
            }

            abort($user->can('view', $plan) ? 403 : (Access::canAnyCrisis($user) ? 404 : 403));
        }

        if ($user->can('view', $plan)) {
            return;
        }

        abort(Access::canAnyCrisis($user) ? 404 : 403);
    }

    private function backToScope(?int $churchId): RedirectResponse
    {
        return redirect()->route('crisis.index', $churchId === null ? ['scope' => 'platform'] : ['church_id' => $churchId]);
    }
}
