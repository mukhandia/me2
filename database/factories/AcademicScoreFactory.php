<?php

namespace Database\Factories;

use App\Models\AcademicScore;
use App\Models\Child;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AcademicScore>
 */
class AcademicScoreFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'child_id' => Child::factory(),
            'term_label' => 'T'.fake()->unique()->numberBetween(1, 12),
            'score' => fake()->numberBetween(40, 100),
        ];
    }
}
