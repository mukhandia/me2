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
        return $user->isProgrammeStaff() || $user->isSponsor() || $user->isBeneficiary();
    }

    public function view(User $user, ChildUpdate $childUpdate): bool
    {
        if ($user->isProgrammeStaff()) {
            return true;
        }

        if (! $childUpdate->isPublished()) {
            return false;
        }

        if ($user->isBeneficiary()) {
            return $user->beneficiaryChild?->id === $childUpdate->child_id;
        }

        if (! $user->isSponsor()) {
            return false;
        }

        return $this->access->canView($user, $childUpdate->child);
    }

    public function create(User $user): bool
    {
        return $user->isProgrammeStaff();
    }

    public function update(User $user, ChildUpdate $childUpdate): bool
    {
        return $user->isProgrammeStaff();
    }

    public function delete(User $user, ChildUpdate $childUpdate): bool
    {
        return $user->isProgrammeStaff();
    }
}
