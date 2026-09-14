<?php

use App\Enums\ChildStatus;
use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\Child;
use App\Models\Sponsorship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('beneficiary can submit an intake application that appears in the intake queue', function () {
    Storage::fake('private');

    $beneficiary = User::factory()->beneficiary()->create([
        'name' => 'Faith Wanjiku',
    ]);

    $this->actingAs($beneficiary)
        ->post(route('portal.beneficiary.applications.store'), [
            'first_name' => 'Faith',
            'last_name' => 'Wanjiku',
            'guardian_name' => 'Mary Wanjiku',
            'school' => 'Hope Primary',
            'grade' => 'Grade 4',
            'narrative' => 'Faith needs school fee support after her guardian lost work.',
            'needs' => 'School fees and uniforms for the upcoming term.',
            'document' => UploadedFile::fake()->create('support-letter.pdf', 120, 'application/pdf'),
        ])
        ->assertRedirect(route('portal.beneficiary.applications'));

    $child = Child::query()->where('user_id', $beneficiary->id)->first();

    expect($child)->not->toBeNull()
        ->and($child->status)->toBe(ChildStatus::NeedsAssessment->value)
        ->and($child->school)->toBe('Hope Primary')
        ->and($child->needs_assessment)->toContain('School fees');

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('portal.admin.intake', ['status' => ChildStatus::NeedsAssessment->value]))
        ->assertOk()
        ->assertSee('Faith Wanjiku');

    expect(AuditLog::query()->where('action', 'like', 'Beneficiary submitted intake application%')->exists())->toBeTrue();
});

test('case worker can access intake and education but not forbidden admin areas', function () {
    $caseWorker = User::factory()->caseWorker()->create([
        'password' => 'password',
    ]);

    $this->post(route('login.store'), [
        'email' => $caseWorker->email,
        'password' => 'password',
    ])->assertRedirect(route('portal.admin.education'));

    $this->actingAs($caseWorker)
        ->get(route('portal.admin.education'))
        ->assertOk();

    $this->actingAs($caseWorker)
        ->get(route('portal.admin.intake'))
        ->assertOk();

    $this->actingAs($caseWorker)
        ->get(route('portal.admin.matching'))
        ->assertOk();

    $this->actingAs($caseWorker)
        ->get(route('portal.admin'))
        ->assertNotFound();

    $this->actingAs($caseWorker)
        ->get(route('portal.admin.tables.show', 'users'))
        ->assertNotFound();

    $this->actingAs($caseWorker)
        ->get(route('portal.admin.reports'))
        ->assertNotFound();

    $sponsor = User::factory()->sponsor()->create();
    $this->actingAs($sponsor)
        ->get(route('portal.admin.intake'))
        ->assertNotFound();
});

test('beneficiary receives a notification when a child update is published', function () {
    $admin = User::factory()->admin()->create();
    $beneficiary = User::factory()->beneficiary()->create();
    $sponsor = User::factory()->sponsor()->create();

    $child = Child::factory()->create([
        'user_id' => $beneficiary->id,
        'status' => ChildStatus::Matched->value,
        'photo_consent' => true,
    ]);

    Sponsorship::factory()->create([
        'user_id' => $sponsor->id,
        'child_id' => $child->id,
        'status' => 'active',
    ]);

    $this->actingAs($admin)
        ->post(route('portal.admin.education.updates.store'), [
            'child_id' => $child->id,
            'title' => 'Term progress note',
            'body' => 'Faith is settling well into class this term.',
            'notify_sponsors' => '1',
        ])
        ->assertRedirect();

    expect($beneficiary->fresh()->notifications()->count())->toBeGreaterThan(0)
        ->and($sponsor->fresh()->notifications()->count())->toBeGreaterThan(0);

    $this->actingAs($beneficiary)
        ->get(route('portal.beneficiary.notifications'))
        ->assertOk()
        ->assertSee('Term progress note');

    $notificationId = $beneficiary->fresh()->notifications()->first()->id;

    $this->actingAs($beneficiary)
        ->post(route('portal.beneficiary.notifications.read', $notificationId))
        ->assertRedirect();

    expect($beneficiary->fresh()->unreadNotifications()->count())->toBe(0);
});

test('case worker role is included in the user role enum ordered list', function () {
    expect(collect(UserRole::ordered())->pluck('value')->all())
        ->toContain(UserRole::CaseWorker->value);
});
