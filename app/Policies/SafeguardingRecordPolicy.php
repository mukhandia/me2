<?php

namespace App\Policies;

use App\Models\SafeguardingRecord;
use App\Models\User;

class SafeguardingRecordPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, SafeguardingRecord $record): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, SafeguardingRecord $record): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, SafeguardingRecord $record): bool
    {
        return $user->isAdmin();
    }
}
