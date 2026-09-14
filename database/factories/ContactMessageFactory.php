<?php

namespace Database\Factories;

use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactMessage>
 */
class ContactMessageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'interest' => fake()->randomElement([
                'Volunteer',
                'Partner With Us',
                'Sponsor a Child',
                'General Enquiry',
                'Newsletter',
            ]),
            'message' => fake()->paragraph(),
            'status' => ContactMessage::STATUS_NEW,
            'replied_at' => null,
            'ip_address' => fake()->ipv4(),
        ];
    }

    public function read(): static
    {
        return $this->state(fn (): array => [
            'status' => ContactMessage::STATUS_READ,
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn (): array => [
            'status' => ContactMessage::STATUS_ARCHIVED,
        ]);
    }

    public function replied(): static
    {
        return $this->state(fn (): array => [
            'status' => ContactMessage::STATUS_READ,
            'replied_at' => now(),
        ]);
    }
}
