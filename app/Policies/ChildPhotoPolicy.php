<?php

namespace App\Policies;

use App\Models\ChildPhoto;
use App\Models\User;
use App\Support\SponsorChildAccess;

class ChildPhotoPolicy
{
    public function __construct(private SponsorChildAccess $access) {}

    public function viewAny(User $user): bool
    {
        return $user->isProgrammeStaff() || $user->isSponsor();
    }

    public function view(User $user, ChildPhoto $childPhoto): bool
    {
        if ($user->isProgrammeStaff()) {
            return true;
        }

        if (! $user->isSponsor()) {
            return false;
        }

        if (! $childPhoto->isSponsorViewable()) {
            return false;
        }

        return $this->access->canView($user, $childPhoto->child);
    }

    public function create(User $user): bool
    {
        return $user->isProgrammeStaff();
    }

    public function update(User $user, ChildPhoto $childPhoto): bool
    {
        return $user->isProgrammeStaff();
    }

    public function delete(User $user, ChildPhoto $childPhoto): bool
    {
        return $user->isProgrammeStaff();
    }

    public function download(User $user, ChildPhoto $childPhoto): bool
    {
        return $this->view($user, $childPhoto);
    }
}
