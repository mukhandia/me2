<?php

namespace Database\Factories\Crisis;

use App\Crisis\PlanStatus;
use App\Models\Crisis\CrisisPlan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CrisisPlan>
 */
class CrisisPlanFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'created_by' => User::factory(),
            'title' => 'Crisis communication plan',
            'status' => PlanStatus::Active,
            'purpose' => 'Share only confirmed information.',
            'spokesperson' => 'Church administrator',
            'holding_statement' => 'We will share an approved update.',
        ];
    }
}
