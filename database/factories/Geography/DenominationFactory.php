<?php

namespace Database\Factories\Geography;

use App\Geography\Models\Denomination;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Denomination>
 */
class DenominationFactory extends Factory
{
    protected $model = Denomination::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company().' Church',
            'is_active' => true,
        ];
    }
}
