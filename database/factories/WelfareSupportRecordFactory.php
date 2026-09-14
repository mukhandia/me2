<?php

namespace Database\Factories;

use App\Models\Child;
use App\Models\User;
use App\Models\WelfareSupportRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WelfareSupportRecord>
 */
class WelfareSupportRecordFactory extends Factory
{
    protected $model = WelfareSupportRecord::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'child_id' => Child::factory(),
            'recorded_by' => User::factory()->admin(),
            'recorded_on' => now()->subDays(10)->toDateString(),
            'category' => fake()->randomElement(WelfareSupportRecord::CATEGORIES),
            'status' => 'stable',
            'notes' => 'Welfare check completed.',
            'term_label' => '2026-T1',
        ];
    }
}
