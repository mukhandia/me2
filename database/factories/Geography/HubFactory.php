<?php

namespace Database\Factories\Geography;

use App\Geography\Models\Country;
use App\Geography\Models\Hub;
use App\Geography\Models\Region;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Hub>
 */
class HubFactory extends Factory
{
    protected $model = Hub::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true).' Hub';

        return [
            'country_id' => Country::factory(),
            'region_id' => Region::factory(),
            'coordinator_user_id' => null,
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }

    public function forRegion(Region $region): static
    {
        return $this->state(fn () => [
            'country_id' => $region->country_id,
            'region_id' => $region->id,
        ]);
    }
}
