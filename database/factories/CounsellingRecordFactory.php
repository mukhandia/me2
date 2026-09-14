<?php

namespace Database\Factories;

use App\Models\Child;
use App\Models\CounsellingRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CounsellingRecord>
 */
class CounsellingRecordFactory extends Factory
{
    protected $model = CounsellingRecord::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'child_id' => Child::factory(),
            'recorded_by' => User::factory()->admin(),
            'session_date' => now()->subDays(7)->toDateString(),
            'counsellor' => fake()->name(),
            'status' => 'completed',
            'notes' => 'Session notes.',
            'follow_up' => 'Review progress next term.',
            'follow_up_date' => now()->addWeeks(6)->toDateString(),
            'term_label' => '2026-T1',
        ];
    }
}
