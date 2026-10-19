<?php

namespace Database\Factories\Communication;

use App\Communication\ProjectStatus;
use App\Models\Communication\CommunicationProject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CommunicationProject>
 */
class CommunicationProjectFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'created_by' => User::factory(),
            'name' => fake()->words(3, true),
            'status' => ProjectStatus::Planning,
            'campaign_objective' => 'Invite the community and explain the invitation.',
            'target_audience' => 'Congregation and neighbours',
            'key_message' => 'Come and see.',
            'communication_channels' => ['WhatsApp', 'Sunday service'],
            'content_plan' => 'Announce, invite, and report back.',
            'responsible_team' => 'Communication team',
            'budget_currency' => 'KES',
            'performance_indicators' => ['Attendance'],
        ];
    }
}
