<?php

namespace Tests\Feature\Learning;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\Learning\LearningAccess;

class LearningHttp
{
    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    public static function coursePayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Media Literacy Lab',
            'summary' => 'Read media with care.',
            'description' => 'A practical lab for church communicators.',
            'delivery_mode' => 'online',
            'status' => 'published',
            'duration_hours' => 4,
            'lessons_required_percent' => 100,
            'require_quiz_pass' => '1',
            'quiz_pass_score' => 70,
            'new_category_name' => 'Media Literacy',
            'new_assessment_category_key' => 'media_literacy',
        ], $overrides);
    }

    public static function participant(): User
    {
        foreach (UserRole::cases() as $role) {
            if ($role === UserRole::Admin) {
                continue;
            }

            $candidate = User::factory()->role($role)->make();

            if (LearningAccess::canParticipate($candidate)) {
                return User::factory()->role($role)->create();
            }
        }

        return User::factory()->admin()->create();
    }
}
