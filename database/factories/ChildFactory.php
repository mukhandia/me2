<?php

namespace Database\Factories;

use App\Enums\ChildStatus;
use App\Models\Child;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Child>
 */
class ChildFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $first = fake()->firstName();
        $last = fake()->lastName();

        return [
            'first_name' => $first,
            'last_name' => $last,
            'programme' => 'Education',
            'school' => fake()->company().' School',
            'grade' => 'Grade '.fake()->numberBetween(1, 8),
            'attendance_percent' => fake()->numberBetween(60, 100),
            'health_percent' => fake()->numberBetween(50, 100),
            'mentorship_percent' => fake()->numberBetween(40, 100),
            'photo_path' => 'images/sponsorship.jpg',
            'bio' => fake()->sentence(12),
            'public_story' => fake()->sentence(18),
            'guardian_name' => fake()->name(),
            'location' => fake()->randomElement(['Nairobi', 'Nakuru', 'Kisumu', 'Mombasa']),
            'community_name' => fake()->city(),
            'status' => ChildStatus::Approved->value,
            'public_slug' => Str::slug($first.'-'.$last.'-'.fake()->unique()->numerify('###')),
            'is_featured' => false,
            'photo_consent' => false,
            'approved_at' => now(),
        ];
    }

    public function scouted(): static
    {
        return $this->state(fn () => [
            'status' => ChildStatus::Scouted->value,
            'public_slug' => null,
            'approved_at' => null,
            'scouted_at' => now(),
            'is_featured' => false,
        ]);
    }

    public function approved(bool $featured = false): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ChildStatus::Approved->value,
            'public_slug' => $attributes['public_slug'] ?? Str::slug(($attributes['first_name'] ?? 'learner').'-'.fake()->unique()->numerify('###')),
            'approved_at' => now(),
            'is_featured' => $featured,
            'photo_consent' => false,
        ]);
    }

    public function matched(): static
    {
        return $this->state(fn () => [
            'status' => ChildStatus::Matched->value,
            'is_featured' => false,
            'matched_at' => now(),
        ]);
    }
}
