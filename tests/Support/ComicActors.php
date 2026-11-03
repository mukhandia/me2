<?php

namespace Tests\Support;

use App\Comic\Access\ComicRole;
use App\Comic\Access\ComicRoleAssignment;
use App\Enums\UserRole;
use App\Models\Church;
use App\Models\User;

class ComicActors
{
    public static function church(string $name): Church
    {
        $owner = User::factory()->church()->create();

        return Church::query()->create([
            'user_id' => $owner->id,
            'name' => $name,
            'location' => 'Nairobi',
            'status' => 'active',
        ]);
    }

    /**
     * @param  array<string, mixed>  $scope
     */
    public static function role(ComicRole $role, array $scope = [], ?UserRole $baseRole = null): User
    {
        $user = User::factory()->role($baseRole ?? UserRole::PartnerOrganization)->create();

        ComicRoleAssignment::factory()->create([
            'user_id' => $user->id,
            'role' => $role,
            ...$scope,
        ]);

        return $user->fresh();
    }
}
