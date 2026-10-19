<?php

namespace Database\Factories\Learning;

use App\Enums\Learning\CourseStatus;
use App\Enums\Learning\DeliveryMode;
use App\Models\Learning\Course;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    protected $model = Course::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('###'),
            'summary' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'programme_label' => null,
            'status' => CourseStatus::Draft,
            'delivery_mode' => DeliveryMode::Online,
            'duration_hours' => 8,
            'lessons_required_percent' => 100,
            'require_quiz_pass' => true,
            'quiz_pass_score' => 70,
            'require_assignments' => false,
            'require_attendance' => false,
            'attendance_required_percent' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status' => CourseStatus::Published,
            'published_at' => now(),
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn () => [
            'status' => CourseStatus::Archived,
            'archived_at' => now(),
        ]);
    }
}
