<?php

namespace Tests\Support;

use App\Models\Church;
use App\Models\Communication\CommunicationAccessGrant;
use App\Models\User;

class CommunicationWorld
{
    /**
     * @return array{0: User, 1: Church}
     */
    public static function church(string $name = 'Grace Chapel'): array
    {
        $owner = User::factory()->church()->create();

        $church = Church::query()->create([
            'user_id' => $owner->id,
            'name' => $name,
            'status' => 'active',
        ]);

        return [$owner, $church];
    }

    /**
     * @param  list<string>  $permissions
     */
    public static function grant(User $user, ?Church $church, array $permissions, string $scope = 'church'): CommunicationAccessGrant
    {
        return CommunicationAccessGrant::factory()->create([
            'user_id' => $user->id,
            'scope' => $church === null ? $scope : 'church',
            'church_id' => $church?->id,
            'hub_id' => null,
            'permissions' => $permissions,
        ]);
    }
}
