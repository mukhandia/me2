<?php

namespace Database\Factories\Communication;

use App\Models\Communication\CommunicationProjectTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CommunicationProjectTemplate>
 */
class CommunicationProjectTemplateFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'name' => $name,
            'description' => fake()->sentence(),
            'campaign_objective' => 'A clear objective.',
            'target_audience' => 'The local congregation',
            'key_message' => 'One message.',
            'communication_channels' => ['WhatsApp'],
            'content_plan' => 'Plan the posts.',
            'responsible_team' => 'Communication team',
            'performance_indicators' => ['Reach'],
        ];
    }
}
