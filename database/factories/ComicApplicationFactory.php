<?php

namespace Database\Factories;

use App\Comic\Access\ComicApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ComicApplication>
 */
class ComicApplicationFactory extends Factory
{
    protected $model = ComicApplication::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'church_name' => fake()->company().' Church',
            'message' => fake()->optional()->sentence(),
            'status' => 'pending',
        ];
    }
}
