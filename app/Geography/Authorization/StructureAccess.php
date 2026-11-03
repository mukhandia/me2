<?php

namespace App\Geography\Authorization;

use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicScope;
use App\Geography\Models\Hub;
use App\Models\User;

/**
 * Geography and hub screens use the CoMiC permission names.
 * Admin passes every named permission. Regional scope comes from ComicScope.
 */
class StructureAccess
{
    public function manage(User $user): bool
    {
        return $user->can(ComicPermission::GEOGRAPHY_MANAGE);
    }

    public function manageHubs(User $user): bool
    {
        return $this->manage($user) || $user->can(ComicPermission::HUBS_MANAGE);
    }

    public function viewAnyHub(User $user): bool
    {
        return $this->manageHubs($user) || $user->can(ComicPermission::HUBS_VIEW);
    }

    public function viewHub(User $user, Hub $hub): bool
    {
        $scope = app(ComicScope::class);

        if ($scope->seesAll($user)) {
            return true;
        }

        if (($this->manageHubs($user) || $user->can(ComicPermission::HUBS_VIEW))
            && $scope->allowsRegion($user, (int) $hub->region_id)) {
            return true;
        }

        if ($hub->coordinator_user_id === $user->id) {
            return true;
        }

        if ($hub->trainers()->where('users.id', $user->id)->exists()) {
            return true;
        }

        $churchId = $user->churchProfile?->id;

        return $churchId !== null
            && $hub->churches()->where('churches.id', $churchId)->exists();
    }
}
