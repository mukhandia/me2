<?php

namespace Database\Factories;

use App\Models\Child;
use App\Models\HealthSupportRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HealthSupportRecord>
 */
class HealthSupportRecordFactory extends Factory
{
    protected $model = HealthSupportRecord::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'child_id' => Child::factory(),
            'recorded_by' => User::factory()->admin(),
            'recorded_on' => now()->subDays(14)->toDateString(),
            'category' => fake()->randomElement(HealthSupportRecord::CATEGORIES),
            'status' => 'good',
            'notes' => 'Health support recorded.',
            'term_label' => '2026-T1',
        ];
    }
}
