<?php

namespace Database\Factories\Crisis;

use App\Crisis\IncidentSeverity;
use App\Crisis\IncidentStatus;
use App\Models\Crisis\CrisisIncident;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CrisisIncident>
 */
class CrisisIncidentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'logged_by' => User::factory(),
            'title' => fake()->sentence(4),
            'description' => 'What is known so far.',
            'severity' => IncidentSeverity::High,
            'status' => IncidentStatus::Open,
            'occurred_at' => now(),
        ];
    }
}
