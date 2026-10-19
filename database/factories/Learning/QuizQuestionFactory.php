<?php

namespace Database\Factories\Learning;

use App\Models\Learning\Quiz;
use App\Models\Learning\QuizQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuizQuestion>
 */
class QuizQuestionFactory extends Factory
{
    protected $model = QuizQuestion::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'quiz_id' => Quiz::factory(),
            'prompt' => 'Which programme hosts this course?',
            'options' => ['CoMiC Learning Centre', 'An unrelated programme'],
            'correct_index' => 0,
            'position' => 1,
        ];
    }
}
