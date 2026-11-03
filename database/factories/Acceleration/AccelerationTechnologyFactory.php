<?php

namespace Database\Factories\Acceleration;

use App\Acceleration\AccelerationCategory;
use App\Acceleration\AccelerationTechnology;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<AccelerationTechnology>
 */
class AccelerationTechnologyFactory extends Factory
{
    protected $model = AccelerationTechnology::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'acceleration_category_id' => AccelerationCategory::factory(),
            'name' => str($name)->title()->toString(),
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'summary' => fake()->sentence(),
            'body' => fake()->paragraph(),
            'applications' => [fake()->sentence()],
            'position' => 0,
            'is_published' => true,
        ];
    }
}
