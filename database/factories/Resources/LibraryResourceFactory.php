<?php

namespace Database\Factories\Resources;

use App\Resources\Models\LibraryCategory;
use App\Resources\Models\LibraryResource;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LibraryResource>
 */
class LibraryResourceFactory extends Factory
{
    protected $model = LibraryResource::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'library_category_id' => LibraryCategory::factory(),
            'title' => $title,
            'slug' => fake()->unique()->slug(),
            'summary' => fake()->sentence(),
            'body' => fake()->paragraph(),
            'type' => 'pdf',
            'is_published' => true,
            'access_mode' => 'open',
        ];
    }
}
