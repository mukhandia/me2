<?php

use App\Enums\UserRole;
use App\Models\Learning\Course;
use App\Models\Learning\Trainer;
use App\Models\User;
use App\Support\Learning\LearningAccess;
use App\Support\Learning\LearningCentre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('managers follow the platform permission and admins always pass', function () {
    $admin = User::factory()->admin()->make();
    $sponsor = User::factory()->sponsor()->make();

    expect(LearningAccess::canManage($admin))->toBeTrue()
        ->and(LearningAccess::canTrain($admin))->toBeTrue()
        ->and(LearningAccess::canManage($sponsor))->toBeFalse()
        ->and($sponsor->allows(LearningCentre::MANAGE))->toBeFalse();
});

test('participation stays open until the platform grants learning.participate', function () {
    $sponsor = User::factory()->sponsor()->make();
    $defined = LearningAccess::permissionGranted(LearningCentre::PARTICIPATE);

    expect(LearningAccess::canParticipate($sponsor))
        ->toBe($defined ? $sponsor->allows(LearningCentre::PARTICIPATE) : true);

    expect(LearningAccess::canParticipate(null))->toBeFalse();
});

test('an assigned trainer can train that course without a separate role', function () {
    $trainerUser = User::factory()->role(UserRole::Church)->create();
    $course = Course::factory()->published()->create();
    $trainer = Trainer::factory()->create([
        'user_id' => $trainerUser->id,
        'is_active' => true,
    ]);
    $course->trainers()->attach($trainer->id, ['role' => 'lead']);

    $outsider = User::factory()->beneficiary()->create();

    expect(LearningAccess::canTrainCourse($trainerUser, $course))->toBeTrue();

    if (! LearningAccess::canTrain($outsider)) {
        expect(LearningAccess::canTrainCourse($outsider, $course))->toBeFalse();
    }
});
