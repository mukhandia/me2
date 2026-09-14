<?php

namespace Database\Factories;

use App\Models\Child;
use App\Models\EducationSupport;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EducationSupport>
 */
class EducationSupportFactory extends Factory
{
    protected $model = EducationSupport::class;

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
            'enrollment_status' => 'enrolled',
            'enrollment_date' => now()->subMonths(2)->toDateString(),
            'placement_notes' => 'Placed through education pillar.',
            'school_fees_amount' => fake()->randomFloat(2, 5000, 25000),
            'school_fees_status' => 'paid',
            'welfare_status' => 'stable',
            'health_status' => 'good',
            'counselling_status' => 'on_track',
            'academic_monitoring_percent' => fake()->numberBetween(60, 95),
            'support_notes' => 'Seeded education support record.',
            'term_label' => '2026-T1',
        ];
    }
}
