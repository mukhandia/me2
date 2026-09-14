<?php

use App\Enums\ChildStatus;
use App\Enums\SponsorshipStatus;
use App\Models\Child;
use App\Models\ChildStatusTransition;
use App\Models\Sponsorship;
use App\Models\User;
use App\Services\Intake\IntakeWorkflow;
use App\Services\Matching\SponsorshipMatching;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

test('illegal intake transition returns validation error not server error', function () {
    $admin = User::factory()->admin()->create();
    $child = Child::factory()->scouted()->create();

    $this->actingAs($admin)
        ->from(route('portal.admin.intake.show', $child))
        ->post(route('portal.admin.intake.transition', $child), [
            'status' => ChildStatus::Approved->value,
        ])
        ->assertRedirect(route('portal.admin.intake.show', $child))
        ->assertSessionHasErrors('status');

    expect($child->fresh()->status)->toBe(ChildStatus::Scouted->value);
});

test('stage fields and rejection reason are enforced on transitions', function () {
    $admin = User::factory()->admin()->create();
    $child = Child::factory()->scouted()->create();

    $this->actingAs($admin)
        ->post(route('portal.admin.intake.transition', $child), [
            'status' => ChildStatus::NeedsAssessment->value,
        ])
        ->assertSessionHasErrors('needs_assessment');

    $this->actingAs($admin)
        ->post(route('portal.admin.intake.transition', $child), [
            'status' => ChildStatus::NeedsAssessment->value,
            'needs_assessment' => 'School fees and uniforms.',
        ])
        ->assertRedirect();

    $this->actingAs($admin)
        ->post(route('portal.admin.intake.transition', $child->fresh()), [
            'status' => ChildStatus::Profiled->value,
        ])
        ->assertSessionHasErrors('profile_notes');

    $this->actingAs($admin)
        ->post(route('portal.admin.intake.transition', $child->fresh()), [
            'status' => ChildStatus::Rejected->value,
        ])
        ->assertSessionHasErrors('rejection_reason');

    $this->actingAs($admin)
        ->post(route('portal.admin.intake.transition', $child->fresh()), [
            'status' => ChildStatus::Rejected->value,
            'rejection_reason' => 'Guardian withdrew consent.',
        ])
        ->assertRedirect();

    expect($child->fresh()->status)->toBe(ChildStatus::Rejected->value)
        ->and($child->fresh()->rejection_reason)->toBe('Guardian withdrew consent.');
});

test('intake transitions append history rows with actor', function () {
    $admin = User::factory()->admin()->create(['name' => 'Intake Officer']);
    $workflow = app(IntakeWorkflow::class);

    $child = $workflow->scout([
        'first_name' => 'Asha',
        'last_name' => 'Otieno',
        'scout_notes' => 'Identified at community meeting.',
    ], $admin);

    $this->actingAs($admin)
        ->post(route('portal.admin.intake.transition', $child), [
            'status' => ChildStatus::NeedsAssessment->value,
            'needs_assessment' => 'Fees and transport.',
        ])
        ->assertRedirect();

    $transitions = ChildStatusTransition::query()
        ->where('child_id', $child->id)
        ->orderBy('id')
        ->get();

    expect($transitions)->toHaveCount(2)
        ->and($transitions[0]->from_status)->toBeNull()
        ->and($transitions[0]->to_status)->toBe(ChildStatus::Scouted->value)
        ->and($transitions[0]->actor_user_id)->toBe($admin->id)
        ->and($transitions[0]->notes)->toBe('Identified at community meeting.')
        ->and($transitions[1]->from_status)->toBe(ChildStatus::Scouted->value)
        ->and($transitions[1]->to_status)->toBe(ChildStatus::NeedsAssessment->value)
        ->and($transitions[1]->actor_user_id)->toBe($admin->id)
        ->and($transitions[1]->notes)->toBe('Fees and transport.');

    $this->actingAs($admin)
        ->get(route('portal.admin.intake.show', $child->fresh()))
        ->assertOk()
        ->assertSee('Status timeline', false)
        ->assertSee('Intake Officer', false)
        ->assertSee('scouted', false)
        ->assertSee('needs assessment', false);
});

test('ajax children api cannot change status', function () {
    $admin = User::factory()->admin()->create();

    $create = $this->actingAs($admin)
        ->postJson(route('portal.admin.api.resources.store', 'children'), [
            'first_name' => 'Ajax',
            'last_name' => 'Child',
            'programme' => 'Education',
            'status' => ChildStatus::Approved->value,
        ])
        ->assertCreated();

    $id = $create->json('data.id');

    expect($create->json('data.status'))->toBe(ChildStatus::Scouted->value);

    $this->assertDatabaseHas('children', [
        'id' => $id,
        'status' => ChildStatus::Scouted->value,
    ]);

    $this->assertDatabaseHas('child_status_transitions', [
        'child_id' => $id,
        'from_status' => null,
        'to_status' => ChildStatus::Scouted->value,
        'actor_user_id' => $admin->id,
    ]);

    $this->actingAs($admin)
        ->putJson(route('portal.admin.api.resources.update', ['resource' => 'children', 'id' => $id]), [
            'first_name' => 'Ajax',
            'last_name' => 'Child',
            'programme' => 'Education',
            'status' => ChildStatus::Matched->value,
            'attendance_percent' => 80,
            'health_percent' => 70,
            'mentorship_percent' => 60,
        ])
        ->assertOk()
        ->assertJsonPath('data.status', ChildStatus::Scouted->value);

    expect(Child::query()->findOrFail($id)->status)->toBe(ChildStatus::Scouted->value);

    $this->actingAs($admin)
        ->get(route('portal.admin.tables.show', 'children'))
        ->assertOk()
        ->assertSee('Child status is managed via the', false)
        ->assertSee('Intake desk', false);
});

test('activating a match logs child status transition and matched_at', function () {
    $admin = User::factory()->admin()->create();
    $sponsor = User::factory()->sponsor()->create();
    $child = Child::factory()->approved()->create();

    $pending = app(SponsorshipMatching::class)->apply($child, $sponsor, [
        'message' => 'Happy to sponsor.',
    ], $admin);

    $this->actingAs($admin)
        ->post(route('portal.admin.matching.activate', $pending))
        ->assertRedirect();

    $child = $child->fresh();

    expect($child->status)->toBe(ChildStatus::Matched->value)
        ->and($child->matched_at)->not->toBeNull();

    $this->assertDatabaseHas('child_status_transitions', [
        'child_id' => $child->id,
        'from_status' => ChildStatus::Approved->value,
        'to_status' => ChildStatus::Matched->value,
        'actor_user_id' => $admin->id,
    ]);
});

test('cancelling an active match returns child to approved with history', function () {
    $admin = User::factory()->admin()->create();
    $sponsor = User::factory()->sponsor()->create();
    $child = Child::factory()->approved()->create();
    $matching = app(SponsorshipMatching::class);

    $sponsorship = $matching->matchNow($child, $sponsor, $admin);
    expect($child->fresh()->status)->toBe(ChildStatus::Matched->value);

    $matching->cancel($sponsorship, $admin, 'Sponsor relocated');

    $child = $child->fresh();

    expect($child->status)->toBe(ChildStatus::Approved->value)
        ->and($child->matched_at)->toBeNull()
        ->and($sponsorship->fresh()->status)->toBe(SponsorshipStatus::Cancelled->value);

    $this->assertDatabaseHas('child_status_transitions', [
        'child_id' => $child->id,
        'from_status' => ChildStatus::Matched->value,
        'to_status' => ChildStatus::Approved->value,
        'actor_user_id' => $admin->id,
    ]);
});

test('workflow rejects illegal transitions with validation exception', function () {
    $child = Child::factory()->scouted()->create();

    expect(fn () => app(IntakeWorkflow::class)->transition($child, ChildStatus::Matched))
        ->toThrow(ValidationException::class);
});
