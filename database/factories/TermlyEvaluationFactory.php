<?php

namespace Database\Factories;

use App\Models\Child;
use App\Models\EducationSupport;
use App\Models\TermlyEvaluation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TermlyEvaluation>
 */
class TermlyEvaluationFactory extends Factory
{
    protected $model = TermlyEvaluation::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'child_id' => Child::factory(),
            'education_support_id' => EducationSupport::factory(),
            'prepared_by' => User::factory()->admin(),
            'term_label' => '2026-T1',
            'academic_score' => fake()->numberBetween(55, 95),
            'attendance_percent' => fake()->numberBetween(70, 98),
            'welfare_score' => 80,
            'health_score' => 85,
            'counselling_score' => 75,
            'welfare_summary' => 'Termly evaluation summary.',
            'health_summary' => null,
            'counselling_summary' => null,
            'summary' => 'Termly evaluation summary.',
            'recommendations' => 'Continue mentorship and fee support.',
            'snapshot' => [],
            'evaluated_at' => now(),
        ];
    }
}
