<?php

namespace Database\Factories;

use App\Models\AcademicMonitoringEntry;
use App\Models\Child;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AcademicMonitoringEntry>
 */
class AcademicMonitoringEntryFactory extends Factory
{
    protected $model = AcademicMonitoringEntry::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'child_id' => Child::factory(),
            'recorded_by' => User::factory()->admin(),
            'term_label' => '2026-T1',
            'subject' => fake()->randomElement(['Math', 'English', 'Science', 'Overall']),
            'attendance_percent' => fake()->numberBetween(70, 98),
            'score' => fake()->numberBetween(55, 95),
            'monitoring_percent' => fake()->numberBetween(60, 95),
            'notes' => 'Academic monitoring entry.',
            'recorded_on' => now()->subDays(5)->toDateString(),
        ];
    }
}
