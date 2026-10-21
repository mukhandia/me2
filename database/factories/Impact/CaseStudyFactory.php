<?php

namespace Database\Factories\Impact;

use App\Impact\CaseStudy;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CaseStudy>
 */
class CaseStudyFactory extends Factory
{
    protected $model = CaseStudy::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('###'),
            'church_profile' => fake()->paragraph(),
            'initial_challenge' => fake()->paragraph(),
            'assessment' => fake()->paragraph(),
            'intervention' => fake()->paragraph(),
            'implementation' => fake()->paragraph(),
            'results' => fake()->paragraph(),
            'lessons_learned' => fake()->paragraph(),
            'testimonial' => fake()->sentence(),
            'before_indicators' => 'Reach: 20',
            'after_indicators' => 'Reach: 200',
            'consent_granted' => false,
            'is_published' => false,
        ];
    }

    public function consented(): static
    {
        return $this->state(fn () => [
            'consent_granted' => true,
            'consent_holder' => fake()->name(),
            'consent_role' => 'Communication lead',
            'consented_at' => now(),
        ]);
    }

    public function published(): static
    {
        return $this->consented()->state(fn () => [
            'is_published' => true,
            'published_at' => now(),
        ]);
    }
}
