<?php

namespace Tests\Feature\Learning;

use App\Comic\Access\ComicRole;
use App\Comic\Access\ComicRoleAssignment;
use App\Models\User;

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
            'new_assessment_category_key' => 'media-literacy',
        ], $overrides);
    }

    public static function participant(): User
    {
        $user = User::factory()->church()->create();

        ComicRoleAssignment::factory()->role(ComicRole::Participant)->create([
            'user_id' => $user->id,
        ]);

        return $user;
    }
}
