<?php

namespace Database\Factories;

use App\Models\Child;
use App\Models\SchoolFeeSupport;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchoolFeeSupport>
 */
class SchoolFeeSupportFactory extends Factory
{
    protected $model = SchoolFeeSupport::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'child_id' => Child::factory(),
            'recorded_by' => User::factory()->admin(),
            'amount' => fake()->randomFloat(2, 5000, 25000),
            'currency' => 'KES',
            'status' => 'paid',
            'term_label' => '2026-T1',
            'paid_at' => now()->subWeeks(2),
            'notes' => 'Term fee support.',
        ];
    }
}
