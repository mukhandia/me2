<?php

namespace App\Notifications\Comic;

use App\Comic\Access\ComicRole;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Collection;

class PermissionRecipients
{
    /**
     * @return Collection<int, User>
     */
    public function for(string $permission): Collection
    {
        $comicRoles = collect(ComicRole::cases())
            ->filter(fn (ComicRole $role) => $role->allows($permission))
            ->map(fn (ComicRole $role) => $role->value)
            ->all();

        $assigned = $comicRoles === []
            ? collect()
            : User::query()
                ->whereHas('comicRoleAssignments', fn ($query) => $query->whereIn('role', $comicRoles))
                ->get();

        $platformRoles = collect(UserRole::cases())
            ->filter(fn (UserRole $role) => $role->allows($permission))
            ->map(fn (UserRole $role) => $role->value)
            ->all();

        $platform = $platformRoles === []
            ? collect()
            : User::query()->whereIn('role', $platformRoles)->get();

        return $assigned->merge($platform)->unique('id')->values();
    }
}
