<?php

namespace Database\Factories\Resources;

use App\Resources\Models\LibraryCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LibraryCategory>
 */
class LibraryCategoryFactory extends Factory
{
    protected $model = LibraryCategory::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => $name,
            'slug' => fake()->unique()->slug(),
            'is_active' => true,
        ];
    }
}
