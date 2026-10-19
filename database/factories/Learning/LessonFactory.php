<?php

namespace Database\Factories\Learning;

use App\Enums\Learning\LessonType;
use App\Models\Learning\Course;
use App\Models\Learning\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Lesson>
 */
class LessonFactory extends Factory
{
    protected $model = Lesson::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(2);

        return [
            'course_id' => Course::factory(),
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('##'),
            'position' => 1,
            'type' => LessonType::Video,
            'video_url' => 'https://example.com/comic-learning/intro.mp4',
            'body' => fake()->paragraph(),
            'duration_minutes' => 15,
            'is_required' => true,
        ];
    }
}
