<?php

namespace App\Http\Controllers\Portal\Church;

use App\Comic\Access\ComicScope;
use App\Comic\ComicProgrammeAccess;
use App\Enums\ComicActivityReview;
use App\Enums\ComicTeamGoalStatus;
use App\Http\Controllers\Controller;
use App\Models\Church;
use App\Models\ComicCpdRecord;
use App\Models\ComicSkillArea;
use App\Models\ComicSkillRating;
use App\Models\ComicTeamActivity;
use App\Models\ComicTeamGoal;
use App\Models\ComicTeamMember;
use App\Models\ComicTeamRole;
use App\Models\User;
use App\Support\Comic\ComicNavigation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ComicTeamController extends Controller
{
    public function __construct(
        private ComicProgrammeAccess $access,
        private ComicScope $scope,
    ) {}

    public function index(): View
    {
        $user = $this->authenticatedUser();
        $church = $this->church($user);
        abort_unless($church instanceof Church, 404);

        $canManage = $this->access->manageTeam($user, $church);
        $canView = $canManage || $this->access->viewTeam($user, $church);
        $members = ComicTeamMember::query()
            ->with('role')
            ->where('church_id', $church->id)
            ->when(! $canView, fn ($query) => $query->where('user_id', $user->id))
            ->orderBy('name')
            ->get();

        abort_unless($canView || $members->isNotEmpty(), 404);

        return view('pages.portal.comic.team', [
            'user' => $user,
            'groups' => ComicNavigation::church('team'),
            'church' => $church,
            'members' => $members,
            'roles' => ComicTeamRole::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'canManage' => $canManage,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $church = $this->church($user);
        abort_unless($church instanceof Church && $this->access->manageTeam($user, $church), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['nullable', 'email', 'max:160'],
            'comic_team_role_id' => ['required', 'integer', Rule::exists('comic_team_roles', 'id')->where('is_active', true)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $linked = isset($data['email'])
            ? User::query()->where('email', $data['email'])->value('id')
            : null;

        $member = ComicTeamMember::query()->create([
            ...$data,
            'church_id' => $church->id,
            'user_id' => $linked,
        ]);

        return redirect()->route('portal.church.team.show', $member)->with('status', __('Team member added.'));
    }

    public function show(ComicTeamMember $member): View
    {
        $user = $this->authenticatedUser();
        $this->authorizeMember($user, $member);
        $member->load(['role', 'skillRatings', 'cpdRecords', 'goals', 'activities']);

        return view('pages.portal.comic.team-member', [
            'user' => $user,
            'groups' => ComicNavigation::church('team'),
            'member' => $member,
            'skills' => ComicSkillArea::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'canLog' => $this->canLog($user, $member),
            'canReview' => $this->access->manageTeam($user, $member->church),
            'goalStatuses' => ComicTeamGoalStatus::cases(),
            'reviewStatuses' => ComicActivityReview::cases(),
        ]);
    }

    public function skills(Request $request, ComicTeamMember $member): RedirectResponse
    {
        $user = $this->authenticatedUser();
        abort_unless($this->canLog($user, $member), 403);

        $data = $request->validate([
            'scores' => ['required', 'array'],
            'scores.*' => ['nullable', 'integer', 'between:1,5'],
        ]);

        $areas = ComicSkillArea::query()->where('is_active', true)->pluck('id');

        foreach ($areas as $areaId) {
            $score = $data['scores'][$areaId] ?? $data['scores'][(string) $areaId] ?? null;

            if ($score === null || $score === '') {
                continue;
            }

            ComicSkillRating::query()->updateOrCreate(
                ['comic_team_member_id' => $member->id, 'comic_skill_area_id' => $areaId],
                ['score' => (int) $score],
            );
        }

        return redirect()->route('portal.church.team.show', $member)->with('status', __('Skills self-assessment saved.'));
    }

    public function cpd(Request $request, ComicTeamMember $member): RedirectResponse
    {
        abort_unless($this->canLog($this->authenticatedUser(), $member), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'provider' => ['nullable', 'string', 'max:160'],
            'completed_on' => ['nullable', 'date'],
            'hours' => ['nullable', 'numeric', 'min:0', 'max:999'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        ComicCpdRecord::query()->create([
            ...$data,
            'comic_team_member_id' => $member->id,
            'recorded_by' => $this->authenticatedUser()->id,
        ]);

        return redirect()->route('portal.church.team.show', $member)->with('status', __('CPD record added.'));
    }

    public function goal(Request $request, ComicTeamMember $member): RedirectResponse
    {
        abort_unless($this->canLog($this->authenticatedUser(), $member), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'detail' => ['nullable', 'string', 'max:2000'],
            'target_date' => ['nullable', 'date'],
        ]);

        ComicTeamGoal::query()->create([
            ...$data,
            'comic_team_member_id' => $member->id,
            'status' => ComicTeamGoalStatus::Open,
        ]);

        return redirect()->route('portal.church.team.show', $member)->with('status', __('Goal logged.'));
    }

    public function activity(Request $request, ComicTeamMember $member): RedirectResponse
    {
        abort_unless($this->canLog($this->authenticatedUser(), $member), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'occurred_on' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        ComicTeamActivity::query()->create([
            ...$data,
            'comic_team_member_id' => $member->id,
            'review_status' => ComicActivityReview::Logged,
        ]);

        return redirect()->route('portal.church.team.show', $member)->with('status', __('Activity logged.'));
    }

    public function reviewGoal(Request $request, ComicTeamGoal $goal): RedirectResponse
    {
        $goal->load('member.church');
        $user = $this->authenticatedUser();
        abort_unless($this->access->manageTeam($user, $goal->member->church), 403);

        $data = $request->validate([
            'status' => ['required', Rule::in(ComicTeamGoalStatus::values())],
            'review_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $goal->update([
            ...$data,
            'reviewed_by' => $user->id,
            'reviewed_at' => now(),
        ]);

        return redirect()->route('portal.church.team.show', $goal->member)->with('status', __('Goal reviewed.'));
    }

    public function reviewActivity(Request $request, ComicTeamActivity $activity): RedirectResponse
    {
        $activity->load('member.church');
        $user = $this->authenticatedUser();
        abort_unless($this->access->manageTeam($user, $activity->member->church), 403);

        $data = $request->validate([
            'review_status' => ['required', Rule::in(ComicActivityReview::values())],
            'review_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $activity->update([
            ...$data,
            'reviewed_by' => $user->id,
            'reviewed_at' => now(),
        ]);

        return redirect()->route('portal.church.team.show', $activity->member)->with('status', __('Activity reviewed.'));
    }

    private function church(User $user): ?Church
    {
        if ($user->churchProfile) {
            return $user->churchProfile;
        }

        $ids = $this->scope->churchIds($user);

        if (count($ids) === 1) {
            return Church::query()->find($ids[0]);
        }

        $memberChurch = ComicTeamMember::query()->where('user_id', $user->id)->value('church_id');

        return $memberChurch ? Church::query()->find($memberChurch) : null;
    }

    private function canLog(User $user, ComicTeamMember $member): bool
    {
        return (int) $member->user_id === (int) $user->id || $this->access->manageTeam($user, $member->church);
    }

    private function authorizeMember(User $user, ComicTeamMember $member): void
    {
        $member->loadMissing('church');

        if ((int) $member->user_id === (int) $user->id) {
            return;
        }

        abort_unless($this->access->viewTeam($user, $member->church) || $this->access->manageTeam($user, $member->church), 403);
    }
}
