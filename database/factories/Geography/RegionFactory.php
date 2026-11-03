<?php

namespace Database\Factories\Geography;

use App\Geography\Models\Country;
use App\Geography\Models\Region;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Region>
 */
class RegionFactory extends Factory
{
    protected $model = Region::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'country_id' => Country::factory(),
            'name' => fake()->unique()->words(2, true),
            'code' => null,
            'is_active' => true,
        ];
    }
}
