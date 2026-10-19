<?php

namespace App\Http\Controllers\Comic;

use App\Comic\Access\ComicNavigation;
use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicRole;
use App\Comic\Access\ComicScope;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class WorkspaceController extends Controller
{
    public function __invoke(ComicScope $scope): View
    {
        $user = $this->authenticatedUser();
        $roles = $user->comicRoleAssignments->pluck('role');

        return view('comic.workspace', [
            'user' => $user,
            'roles' => $roles,
            'groups' => ComicNavigation::groups($user, 'workspace'),
            'regionIds' => $scope->regionIds($user),
            'churchIds' => $scope->churchIds($user),
            'hubIds' => $scope->hubIds($user),
            'denominationIds' => $scope->denominationIds($user),
            'unscoped' => $scope->seesAll($user),
            'permissions' => collect(ComicPermission::names())
                ->filter(fn (string $permission) => $user->can($permission))
                ->values(),
            'roleLabels' => $roles->map(fn (ComicRole $role) => $role->label())->all(),
        ]);
    }
}
