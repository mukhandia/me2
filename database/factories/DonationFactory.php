<?php

namespace Database\Factories;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Donation>
 */
class DonationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->sponsor(),
            'amount' => fake()->randomFloat(2, 1000, 20000),
            'currency' => 'KES',
            'fund' => 'Monthly sponsorship',
            'donated_at' => now(),
            'notes' => null,
            'status' => 'completed',
            'frequency' => 'one-time',
            'payment_driver' => 'fake',
            'receipt_number' => 'ME2-'.now()->format('Ymd').'-'.strtoupper(fake()->unique()->bothify('??????')),
            'paid_at' => now(),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => [
            'status' => 'pending',
            'receipt_number' => null,
            'paid_at' => null,
        ]);
    }
}
