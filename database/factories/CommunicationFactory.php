<?php

namespace Database\Factories;

use App\Models\Child;
use App\Models\Communication;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Communication>
 */
class CommunicationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'child_id' => Child::factory(),
            'user_id' => User::factory()->sponsor(),
            'type' => 'message',
            'summary' => fake()->sentence(),
            'status' => 'new',
            'is_read' => false,
            'occurred_at' => now(),
        ];
    }
}
