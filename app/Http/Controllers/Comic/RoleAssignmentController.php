<?php

namespace App\Http\Controllers\Comic;

use App\Comic\Access\ComicNavigation;
use App\Comic\Access\ComicRole;
use App\Comic\Access\ComicRoleAssignment;
use App\Comic\Access\ComicScope;
use App\Comic\Access\CustomComicRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Comic\AssignComicRoleRequest;
use App\Models\User;
use App\Support\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class RoleAssignmentController extends Controller
{
    public function index(): View
    {
        $user = $this->authenticatedUser();

        return view('comic.roles.index', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'roles'),
            'assignments' => ComicRoleAssignment::query()->with('user')->orderBy('role')->orderBy('id')->get(),
            'roles' => ComicRole::ordered(),
            'customRoles' => Schema::hasTable('comic_role_profiles')
                ? DB::table('comic_role_profiles')->where('is_custom', true)->orderBy('label')->get()
                : collect(),
            'users' => User::query()->orderBy('name')->get(['id', 'name', 'email']),
            'actorIsSuper' => app(ComicScope::class)->isSuperAdministrator($user),
        ]);
    }

    public function store(AssignComicRoleRequest $request, AuditLogger $auditLog): RedirectResponse
    {
        $roleKey = $request->string('role')->toString();
        $role = ComicRole::tryFrom($roleKey) ?? new CustomComicRole($roleKey);

        $assignment = ComicRoleAssignment::query()->updateOrCreate(
            [
                'user_id' => $request->integer('user_id'),
                'role' => $role->value,
            ],
            [
                'church_id' => $request->filled('church_id') ? $request->integer('church_id') : null,
                'region_id' => $request->filled('region_id') ? $request->integer('region_id') : null,
                'hub_id' => $request->filled('hub_id') ? $request->integer('hub_id') : null,
                'denomination_id' => $request->filled('denomination_id') ? $request->integer('denomination_id') : null,
            ],
        );

        $target = User::query()->findOrFail($assignment->user_id);

        $auditLog->record(
            $request->user(),
            'Assigned CoMiC role '.$role->value.' to '.$target->email,
            'success',
            'comic.role.assigned',
            $assignment,
            null,
            [
                'role' => $role->value,
                'church_id' => $assignment->church_id,
                'region_id' => $assignment->region_id,
                'hub_id' => $assignment->hub_id,
                'denomination_id' => $assignment->denomination_id,
            ],
        );

        return redirect()
            ->route('comic.roles.index')
            ->with('status', $role->label().' assigned to '.$target->name.'.');
    }

    public function destroy(Request $request, ComicRoleAssignment $assignment, ComicScope $scope, AuditLogger $auditLog): RedirectResponse
    {
        $actor = $this->authenticatedUser();

        if ($assignment->role === ComicRole::SuperAdministrator && ! $scope->isSuperAdministrator($actor)) {
            abort(403);
        }

        $email = $assignment->user?->email ?? 'user '.$assignment->user_id;
        $role = $assignment->role->value;
        $assignment->delete();

        $auditLog->record(
            $actor,
            'Removed CoMiC role '.$role.' from '.$email,
            'success',
            'comic.role.removed',
        );

        return redirect()
            ->route('comic.roles.index')
            ->with('status', 'Role removed.');
    }
}
