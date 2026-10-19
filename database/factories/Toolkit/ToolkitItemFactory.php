<?php

namespace Database\Factories\Toolkit;

use App\Toolkit\Models\ToolkitItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ToolkitItem>
 */
class ToolkitItemFactory extends Factory
{
    protected $model = ToolkitItem::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->sentence(3),
            'slug' => fake()->unique()->slug(),
            'description' => fake()->sentence(),
            'delivery' => 'download',
            'file_path' => null,
            'schema' => [
                'fields' => [
                    ['key' => 'notes', 'label' => 'Notes', 'type' => 'textarea'],
                ],
            ],
            'is_active' => true,
        ];
    }

    public function interactive(): static
    {
        return $this->state(fn () => ['delivery' => 'interactive']);
    }
}
