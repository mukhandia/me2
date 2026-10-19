<?php

namespace Database\Factories\Communication;

use App\Communication\ContentStatus;
use App\Models\Communication\ContentItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContentItem>
 */
class ContentItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'created_by' => User::factory(),
            'title' => fake()->sentence(4),
            'channel' => 'WhatsApp',
            'audience' => 'Congregation',
            'summary' => 'A short summary.',
            'body' => 'The body of the content.',
            'status' => ContentStatus::Idea,
        ];
    }

    public function status(ContentStatus $status): static
    {
        return $this->state(fn (): array => ['status' => $status]);
    }
}
