<?php

namespace Database\Factories\Geography;

use App\Geography\Models\Country;
use App\Geography\Models\County;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<County>
 */
class CountyFactory extends Factory
{
    protected $model = County::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'country_id' => Country::factory(),
            'region_id' => null,
            'name' => fake()->unique()->city(),
            'code' => null,
            'is_active' => true,
        ];
    }
}
