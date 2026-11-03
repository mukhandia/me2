<?php

namespace Database\Factories\Learning;

use App\Models\Learning\Trainer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Trainer>
 */
class TrainerFactory extends Factory
{
    protected $model = Trainer::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'bio' => fake()->sentence(),
            'specialty' => 'Church communication',
            'is_active' => true,
        ];
    }
}
