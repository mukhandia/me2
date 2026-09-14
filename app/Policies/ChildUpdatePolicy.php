<?php

namespace App\Policies;

use App\Models\ChildUpdate;
use App\Models\User;
use App\Support\SponsorChildAccess;

class ChildUpdatePolicy
{
    public function __construct(private SponsorChildAccess $access) {}

    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isSponsor();
    }

    public function view(User $user, ChildUpdate $childUpdate): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if (! $user->isSponsor()) {
            return false;
        }

        if (! $childUpdate->isPublished()) {
            return false;
        }

        return $this->access->canView($user, $childUpdate->child);
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, ChildUpdate $childUpdate): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, ChildUpdate $childUpdate): bool
    {
        return $user->isAdmin();
    }
}
