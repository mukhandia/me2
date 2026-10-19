<?php

namespace Database\Factories\Learning;

use App\Models\Learning\Course;
use App\Models\Learning\Quiz;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Quiz>
 */
class QuizFactory extends Factory
{
    protected $model = Quiz::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'title' => 'Knowledge check',
            'pass_score' => 70,
            'is_required' => true,
        ];
    }
}
