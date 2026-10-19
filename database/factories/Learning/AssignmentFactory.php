<?php

namespace Database\Factories\Learning;

use App\Models\Learning\Assignment;
use App\Models\Learning\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Assignment>
 */
class AssignmentFactory extends Factory
{
    protected $model = Assignment::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'title' => 'Reflection',
            'instructions' => 'Describe how you will use this in your church.',
            'max_score' => 100,
            'is_required' => true,
        ];
    }
}
