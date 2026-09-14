<?php

namespace Database\Factories;

use App\Models\Child;
use App\Models\SchoolEnrollment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchoolEnrollment>
 */
class SchoolEnrollmentFactory extends Factory
{
    protected $model = SchoolEnrollment::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'child_id' => Child::factory(),
            'recorded_by' => User::factory()->admin(),
            'school_name' => fake()->company().' School',
            'grade_level' => 'Grade '.fake()->numberBetween(1, 8),
            'status' => 'enrolled',
            'enrollment_date' => now()->subMonths(3)->toDateString(),
            'placement_notes' => 'Placed through Education Pillar.',
            'term_label' => '2026-T1',
        ];
    }
}
