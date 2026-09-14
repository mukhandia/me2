<?php

namespace App\Policies;

use App\Models\Child;
use App\Models\User;

class ChildPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isProgrammeStaff();
    }

    public function view(User $user, Child $child): bool
    {
        if ($user->isProgrammeStaff()) {
            return true;
        }

        if ($user->isBeneficiary() && $user->beneficiaryChild?->id === $child->id) {
            return true;
        }

        return $user->isSponsor()
            && $child->sponsorships()->where('user_id', $user->id)->whereIn('status', ['active', 'pending'])->exists();
    }

    public function create(User $user): bool
    {
        return $user->isProgrammeStaff();
    }

    public function update(User $user, Child $child): bool
    {
        if ($user->isProgrammeStaff()) {
            return true;
        }

        return $user->isBeneficiary() && $user->beneficiaryChild?->id === $child->id;
    }

    public function match(User $user, Child $child): bool
    {
        return $user->isProgrammeStaff();
    }
}
