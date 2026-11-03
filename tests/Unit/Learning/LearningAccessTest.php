<?php

use App\Comic\Access\ComicRole;
use App\Comic\Access\ComicRoleAssignment;
use App\Enums\UserRole;
use App\Models\Learning\Course;
use App\Models\Learning\Trainer;
use App\Models\User;
use App\Support\Learning\LearningAccess;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('course management follows the platform permissions', function () {
    $admin = User::factory()->admin()->create();
    $sponsor = User::factory()->sponsor()->create();
    $trainer = User::factory()->church()->create();

    ComicRoleAssignment::factory()->role(ComicRole::Trainer)->create([
        'user_id' => $trainer->id,
    ]);

    $churchAccount = User::factory()->church()->create();

    expect(LearningAccess::canManage($admin))->toBeTrue()
        ->and(LearningAccess::canTrain($admin))->toBeTrue()
        ->and(LearningAccess::canManage($trainer))->toBeTrue()
        ->and(LearningAccess::canManage($sponsor))->toBeFalse()
        ->and(LearningAccess::canParticipate($sponsor))->toBeFalse()
        ->and(LearningAccess::canParticipate($churchAccount))->toBeTrue()
        ->and(LearningAccess::canParticipate(null))->toBeFalse();
});

test('a participant assignment can enrol and an assigned trainer can train that course', function () {
    $participant = User::factory()->church()->create();
    ComicRoleAssignment::factory()->role(ComicRole::Participant)->create([
        'user_id' => $participant->id,
    ]);

    $trainerUser = User::factory()->role(UserRole::Church)->create();
    $course = Course::factory()->published()->create();
    $trainer = Trainer::factory()->create([
        'user_id' => $trainerUser->id,
        'is_active' => true,
    ]);
    $course->trainers()->attach($trainer->id, ['role' => 'lead']);

    $outsider = User::factory()->beneficiary()->create();

    expect(LearningAccess::canParticipate($participant))->toBeTrue()
        ->and(LearningAccess::canTrainCourse($trainerUser, $course))->toBeTrue()
        ->and(LearningAccess::canTrainCourse($outsider, $course))->toBeFalse();
});
