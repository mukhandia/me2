<?php

namespace App\Http\Controllers\Communication;

use App\Communication\Access;
use App\Communication\Navigation;
use App\Communication\Permissions;
use App\Http\Controllers\Controller;
use App\Http\Requests\Communication\SaveCommunicationGrantRequest;
use App\Models\Communication\CommunicationAccessGrant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TeamAccessController extends Controller
{
    public function index(): View
    {
        $user = $this->authenticatedUser();
        abort_unless(Access::canAny($user, Permissions::TEAM_MANAGE), 403);

        $grants = CommunicationAccessGrant::query()
            ->with(['user', 'church'])
            ->tap(function ($query) use ($user): void {
                if (Access::coversAllScopes($user, Permissions::TEAM_MANAGE)) {
                    return;
                }

                Access::constrain($query, $user, Permissions::TEAM_MANAGE);
            })
            ->latest()
            ->get();

        return view('pages.communication.team.index', [
            'grants' => $grants,
            'permissions' => Permissions::catalog(),
            'churches' => Access::churchesFor($user, Permissions::TEAM_MANAGE),
            'allowPlatform' => Access::allows($user, Permissions::TEAM_MANAGE, null, null),
            'active' => 'team',
            'user' => $user,
            'groups' => Navigation::groups($user, 'team'),
        ]);
    }

    public function store(SaveCommunicationGrantRequest $request): RedirectResponse
    {
        $actor = $request->user();
        $churchId = $request->filled('church_id') ? $request->integer('church_id') : null;
        $hubId = $request->filled('hub_id') ? $request->integer('hub_id') : null;
        $scope = $request->input('scope');

        if (! is_string($scope) || $scope === '') {
            $scope = $churchId === null ? 'platform' : 'church';
        }

        if ($scope === 'global' && ! Access::coversAllScopes($actor, Permissions::TEAM_MANAGE)) {
            abort(403);
        }

        $member = User::query()->where('email', $request->validated('email'))->firstOrFail();
        $allowed = Access::grantable($actor, $scope === 'global' ? null : $churchId, $hubId);
        $requested = array_values(array_intersect($request->validated('permissions'), $allowed));

        if ($requested === []) {
            return back()
                ->withErrors(['permissions' => 'Choose permissions you are allowed to assign.'])
                ->withInput();
        }

        CommunicationAccessGrant::storeFor(
            $member,
            $scope,
            $scope === 'church' ? $churchId : null,
            $scope === 'hub' ? $hubId : null,
            $requested,
        );

        Access::forget($actor);
        Access::forget($member);

        return back()->with('status', 'Communication access updated for '.$member->name.'.');
    }

    public function destroy(CommunicationAccessGrant $grant): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $churchId = $grant->scope === 'church' ? $grant->church_id : null;
        $hubId = $grant->scope === 'hub' ? $grant->hub_id : null;

        if ($grant->scope === 'global') {
            abort_unless(Access::coversAllScopes($user, Permissions::TEAM_MANAGE), 403);
        } else {
            Access::authorize($user, Permissions::TEAM_MANAGE, $churchId, $hubId);
        }

        $grant->delete();

        return back()->with('status', 'Communication access removed.');
    }
}
