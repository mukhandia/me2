<?php

namespace Database\Factories;

use App\Models\Child;
use App\Models\Sponsorship;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sponsorship>
 */
class SponsorshipFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->sponsor(),
            'child_id' => Child::factory(),
            'started_at' => now()->subMonths(3)->toDateString(),
            'status' => 'active',
        ];
    }
}
