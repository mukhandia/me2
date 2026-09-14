<?php

use App\Models\AuditLog;
use App\Models\Child;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('auditable models record create update and delete events', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    $child = Child::query()->create([
        'first_name' => 'Nora',
        'last_name' => 'Wambui',
        'programme' => 'Education',
        'status' => 'awaiting_match',
        'bio' => 'Initial bio',
    ]);

    expect(AuditLog::query()->where([
        'event' => 'created',
        'auditable_type' => Child::class,
        'auditable_id' => $child->id,
    ])->exists())->toBeTrue();

    $child->update([
        'bio' => 'Updated bio for audit coverage',
        'status' => 'under_review',
    ]);

    $updateLog = AuditLog::query()->where([
        'event' => 'updated',
        'auditable_type' => Child::class,
        'auditable_id' => $child->id,
    ])->latest('id')->first();

    expect($updateLog)->not->toBeNull()
        ->and($updateLog->old_values)->toHaveKey('bio')
        ->and($updateLog->new_values['bio'])->toBe('Updated bio for audit coverage')
        ->and($updateLog->user_id)->toBe($admin->id);

    $childId = $child->id;
    $child->delete();

    expect(AuditLog::query()->where([
        'event' => 'deleted',
        'auditable_type' => Child::class,
        'auditable_id' => $childId,
    ])->exists())->toBeTrue();
});

test('manual auth audit actions continue to record', function () {
    $user = User::factory()->sponsor()->create([
        'email' => 'audit-login@example.com',
        'password' => 'password',
    ]);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect();

    expect(AuditLog::query()->where('action', 'Signed in')->where('user_id', $user->id)->exists())->toBeTrue();
});
