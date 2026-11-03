<?php

namespace Database\Factories\Learning;

use App\Enums\Learning\EnrollmentStatus;
use App\Models\Learning\Course;
use App\Models\Learning\Enrollment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Enrollment>
 */
class EnrollmentFactory extends Factory
{
    protected $model = Enrollment::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_id' => Course::factory()->published(),
            'user_id' => User::factory(),
            'status' => EnrollmentStatus::Registered,
            'progress_percent' => 0,
            'registered_at' => now(),
        ];
    }
}
