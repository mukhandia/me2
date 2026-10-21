<?php

namespace Database\Factories\Acceleration;

use App\Acceleration\AccelerationCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<AccelerationCategory>
 */
class AccelerationCategoryFactory extends Factory
{
    protected $model = AccelerationCategory::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => str($name)->title()->toString(),
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'summary' => fake()->sentence(),
            'position' => 0,
            'is_active' => true,
        ];
    }
}
