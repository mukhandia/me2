<?php

namespace Database\Factories;

use App\Models\Church;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Church>
 */
class ChurchFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $channels = collect(Church::COMMUNICATION_CHANNEL_KEYS)
            ->mapWithKeys(fn (string $key) => [$key => fake()->boolean()])
            ->all();

        return [
            'user_id' => User::factory()->church(),
            'name' => fake()->company().' Church',
            'denomination' => fake()->randomElement(['Pentecostal', 'Baptist', 'AIC', 'Interdenominational']),
            'country' => 'Kenya',
            'county' => fake()->randomElement(['Nairobi', 'Kiambu', 'Nakuru', 'Mombasa']),
            'region' => fake()->randomElement(['Nairobi Metro', 'Central', 'Rift Valley', 'Coast']),
            'town' => fake()->city(),
            'location' => fake()->streetAddress(),
            'website' => null,
            'email' => fake()->unique()->safeEmail(),
            'contact_person' => fake()->name(),
            'phone' => '+2547'.fake()->numerify('########'),
            'congregations_count' => fake()->numberBetween(1, 5),
            'membership_approx' => fake()->numberBetween(50, 2000),
            'senior_pastor' => 'Rev. '.fake()->name(),
            'senior_pastor_contact' => '+2547'.fake()->numerify('########'),
            'communication_lead' => fake()->name(),
            'communication_lead_contact' => '+2547'.fake()->numerify('########'),
            'communication_team_size' => fake()->numberBetween(0, 12),
            'communication_channels' => $channels,
            'status' => 'active',
            'registered_at' => now(),
        ];
    }
}
