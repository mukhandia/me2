<?php

namespace Database\Factories\Geography;

use App\Geography\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Country>
 */
class CountryFactory extends Factory
{
    protected $model = Country::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->country(),
            'iso_code' => strtoupper(fake()->unique()->lexify('??')),
            'is_active' => true,
        ];
    }
}
