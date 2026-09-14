<?php

namespace Database\Factories;

use App\Models\Child;
use App\Models\ChildUpdate;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ChildUpdate>
 */
class ChildUpdateFactory extends Factory
{
    protected $model = ChildUpdate::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'child_id' => Child::factory(),
            'author_id' => User::factory()->admin(),
            'child_photo_id' => null,
            'title' => 'Term progress update',
            'body' => 'Your sponsored learner is making steady progress in school and wellbeing this term.',
            'published_at' => now()->subDay(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['published_at' => null]);
    }
}
