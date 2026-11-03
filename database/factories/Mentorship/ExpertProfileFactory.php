<?php

namespace Database\Factories\Mentorship;

use App\Mentorship\Models\ExpertProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExpertProfile>
 */
class ExpertProfileFactory extends Factory
{
    protected $model = ExpertProfile::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'region_id' => null,
            'support_capacity' => 'mentor',
            'availability' => 'available',
            'is_approved' => true,
            'bio' => fake()->sentence(),
        ];
    }
}
