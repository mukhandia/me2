<?php

use App\Models\Child;
use App\Models\Communication;
use App\Models\Sponsorship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('sponsors can view their dashboard with sponsored child data', function () {
    $sponsor = User::factory()->sponsor()->create(['name' => 'Grace Mwangi']);
    $child = Child::factory()->create([
        'first_name' => 'Amina',
        'last_name' => 'Njeri',
        'status' => 'matched',
    ]);

    Sponsorship::factory()->create([
        'user_id' => $sponsor->id,
        'child_id' => $child->id,
    ]);

    $this->actingAs($sponsor)
        ->get(route('portal.sponsor'))
        ->assertOk()
        ->assertSee('Karibu, Grace')
        ->assertSee('Amina Njeri')
        ->assertSee('data-dashboard-nav-open', false)
        ->assertSee('Open navigation');
});

test('sponsors cannot open the admin dashboard', function () {
    $sponsor = User::factory()->sponsor()->create();

    $this->actingAs($sponsor)
        ->get(route('portal.admin'))
        ->assertNotFound();
});

test('sponsors can send a message for their matched child', function () {
    $sponsor = User::factory()->sponsor()->create();
    $child = Child::factory()->create(['status' => 'matched']);

    Sponsorship::factory()->create([
        'user_id' => $sponsor->id,
        'child_id' => $child->id,
    ]);

    $this->actingAs($sponsor)
        ->post(route('portal.sponsor.messages.store'), [
            'type' => 'letter',
            'summary' => 'Thinking of you this term!',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('communications', [
        'user_id' => $sponsor->id,
        'child_id' => $child->id,
        'summary' => 'Thinking of you this term!',
        'type' => 'letter',
    ]);
});

test('sponsors can update their profile settings', function () {
    $sponsor = User::factory()->sponsor()->create([
        'name' => 'Old Name',
        'email' => 'old@example.com',
    ]);

    $this->actingAs($sponsor)
        ->put(route('portal.sponsor.settings.update'), [
            'name' => 'Grace Mwangi',
            'email' => 'grace@example.com',
        ])
        ->assertRedirect();

    expect($sponsor->fresh()->name)->toBe('Grace Mwangi')
        ->and($sponsor->fresh()->email)->toBe('grace@example.com');
});

test('sponsors can mark communications as read', function () {
    $sponsor = User::factory()->sponsor()->create();
    $child = Child::factory()->create();

    $message = Communication::factory()->create([
        'user_id' => $sponsor->id,
        'child_id' => $child->id,
        'is_read' => false,
        'status' => 'new',
    ]);

    $this->actingAs($sponsor)
        ->post(route('portal.sponsor.messages.read', $message))
        ->assertRedirect();

    expect($message->fresh()->is_read)->toBeTrue();
});
