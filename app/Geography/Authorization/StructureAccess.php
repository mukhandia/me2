<?php

namespace App\Geography\Authorization;

use App\Geography\Models\Hub;
use App\Models\User;

/**
 * Authorizes geography and hub screens with the application role system.
 * Admin passes every permission. Other roles pass when their permissions
 * include geography.manage or hubs.view.
 */
class StructureAccess
{
    public function manage(User $user): bool
    {
        return $user->isAdmin() || $user->allows(config('geography.permissions.manage'));
    }

    public function viewAnyHub(User $user): bool
    {
        return $this->manage($user) || $user->allows(config('geography.permissions.view_hubs'));
    }

    public function viewHub(User $user, Hub $hub): bool
    {
        if ($this->viewAnyHub($user)) {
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
