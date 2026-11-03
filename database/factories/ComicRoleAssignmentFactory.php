<?php

namespace Database\Factories;

use App\Comic\Access\ComicRole;
use App\Comic\Access\ComicRoleAssignment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ComicRoleAssignment>
 */
class ComicRoleAssignmentFactory extends Factory
{
    protected $model = ComicRoleAssignment::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'role' => ComicRole::Participant,
            'church_id' => null,
            'region_id' => null,
            'hub_id' => null,
            'denomination_id' => null,
        ];
    }

    public function role(ComicRole $role): static
    {
        return $this->state(fn () => ['role' => $role]);
    }
}
