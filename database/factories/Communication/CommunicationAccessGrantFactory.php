<?php

namespace Database\Factories\Communication;

use App\Communication\Permissions;
use App\Models\Communication\CommunicationAccessGrant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CommunicationAccessGrant>
 */
class CommunicationAccessGrantFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'scope' => 'church',
            'church_id' => null,
            'hub_id' => null,
            'permissions' => Permissions::teamMember(),
        ];
    }
}
