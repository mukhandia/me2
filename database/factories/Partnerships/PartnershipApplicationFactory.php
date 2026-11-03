<?php

namespace Database\Factories\Partnerships;

use App\Partnerships\PartnershipApplication;
use App\Partnerships\PartnershipStatus;
use App\Partnerships\PartnerType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PartnershipApplication>
 */
class PartnershipApplicationFactory extends Factory
{
    protected $model = PartnershipApplication::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organization_name' => fake()->company(),
            'contact_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'partner_type' => PartnerType::MediaOrganization,
            'website' => 'https://example.org',
            'country' => 'Kenya',
            'region' => 'Nairobi',
            'proposal' => fake()->paragraph(),
            'status' => PartnershipStatus::Pending,
        ];
    }
}
