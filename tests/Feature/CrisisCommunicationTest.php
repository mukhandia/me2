<?php

use App\Communication\Permissions;
use App\Models\Communication\CommunicationAccessGrant;
use App\Models\Crisis\CrisisChecklistItem;
use App\Models\Crisis\CrisisEmergencyContact;
use App\Models\Crisis\CrisisIncident;
use App\Models\Crisis\CrisisIncidentLog;
use App\Models\Crisis\CrisisPlan;
use App\Models\Crisis\CrisisReview;
use App\Models\User;
use Database\Seeders\ComicAccessSeeder;
use Database\Seeders\CommunicationAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CommunicationWorld;

uses(RefreshDatabase::class);

test('an authorized crisis user can prepare the crisis workspace', function () {
    [, $church] = CommunicationWorld::church();
    $administrator = User::factory()->church()->create();
    CommunicationWorld::grant($administrator, $church, Permissions::crisis());

    $this->actingAs($administrator)
        ->get(route('crisis.index'))
        ->assertOk()
        ->assertSee('Crisis communication')
        ->assertSee('Preparedness checklist');

    $this->actingAs($administrator)
        ->post(route('crisis.plan.store'), [
            'title' => 'Grace Chapel crisis plan',
            'status' => 'active',
            'purpose' => 'Protect people and share only confirmed news.',
            'spokesperson' => 'Church administrator',
            'holding_statement' => 'We are caring for the people affected.',
            'internal_alert_process' => 'Alert the crisis team before any public message.',
            'audience_notes' => 'Congregation first.',
        ])
        ->assertRedirect();

    $plan = CrisisPlan::query()->where('title', 'Grace Chapel crisis plan')->firstOrFail();

    expect($plan->church_id)->toBe($church->id)
        ->and($plan->checklistItems)->toHaveCount(8);

    $item = $plan->checklistItems()->firstOrFail();

    $this->actingAs($administrator)
        ->put(route('crisis.checklist.update', $item), ['is_complete' => '1'])
        ->assertRedirect();

    expect($item->fresh()->is_complete)->toBeTrue()
        ->and($item->fresh()->completed_by)->toBe($administrator->id);

    $this->actingAs($administrator)
        ->post(route('crisis.contacts.store'), [
            'church_id' => $church->id,
            'crisis_plan_id' => $plan->id,
            'name' => 'Safeguarding lead',
            'role' => 'Pastoral care',
            'phone' => '+254700000001',
            'priority' => 1,
        ])
        ->assertRedirect();

    $this->actingAs($administrator)
        ->post(route('crisis.hierarchy.store'), [
            'church_id' => $church->id,
            'crisis_plan_id' => $plan->id,
            'level' => 1,
            'title' => 'Church administrator',
            'responsibility' => 'Approve every public statement.',
        ])
        ->assertRedirect();

    $this->actingAs($administrator)
        ->post(route('crisis.templates.store'), [
            'church_id' => $church->id,
            'title' => 'Holding statement',
            'channel' => 'WhatsApp',
            'scenario' => 'Facts are still being confirmed',
            'body' => 'Please wait for the approved update.',
        ])
        ->assertRedirect();

    $this->actingAs($administrator)
        ->post(route('crisis.guidelines.store'), [
            'church_id' => $church->id,
            'kind' => 'media_response',
            'title' => 'Media response guidelines',
            'body' => 'Only the spokesperson speaks to journalists.',
        ])
        ->assertRedirect();

    $this->actingAs($administrator)
        ->post(route('crisis.guidelines.store'), [
            'church_id' => $church->id,
            'kind' => 'social_media',
            'title' => 'Social media response guidance',
            'body' => 'Pause scheduled posts and do not argue in comments.',
        ])
        ->assertRedirect();

    $this->actingAs($administrator)
        ->get(route('crisis.index', ['church_id' => $church->id]))
        ->assertSee('Safeguarding lead')
        ->assertSee('Approve every public statement.')
        ->assertSee('Please wait for the approved update.')
        ->assertSee('Only the spokesperson speaks to journalists.')
        ->assertSee('Pause scheduled posts');

    expect(CrisisEmergencyContact::query()->count())->toBe(1);
});

test('the crisis team can log an incident and record a post-crisis review', function () {
    [, $church] = CommunicationWorld::church();
    $team = User::factory()->church()->create();
    CommunicationWorld::grant($team, $church, Permissions::crisisTeam());

    $this->actingAs($team)
        ->post(route('crisis.incidents.store'), [
            'title' => 'Hall flood',
            'description' => 'Water entered the hall before the service.',
            'severity' => 'high',
            'occurred_at' => '2026-10-19 08:30:00',
            'location' => 'Main hall',
            'actions_taken' => 'Moved the service to the courtyard.',
            'channels_affected' => "WhatsApp\nSunday service",
        ])
        ->assertRedirect();

    $incident = CrisisIncident::query()->where('title', 'Hall flood')->firstOrFail();

    expect($incident->church_id)->toBe($church->id)
        ->and($incident->logged_by)->toBe($team->id)
        ->and($incident->status->value)->toBe('open')
        ->and($incident->channels_affected)->toBe(['WhatsApp', 'Sunday service']);

    $this->assertDatabaseHas('crisis_incident_logs', [
        'crisis_incident_id' => $incident->id,
        'user_id' => $team->id,
    ]);

    $this->actingAs($team)
        ->post(route('crisis.incidents.logs.store', $incident), [
            'entry' => 'Families have been called.',
            'status' => 'contained',
            'actions_taken' => 'Hall closed until it is safe.',
        ])
        ->assertRedirect(route('crisis.incidents.show', $incident));

    expect($incident->fresh()->status->value)->toBe('contained')
        ->and($incident->fresh()->actions_taken)->toBe('Hall closed until it is safe.')
        ->and(CrisisIncidentLog::query()->where('crisis_incident_id', $incident->id)->count())->toBe(2);

    $this->actingAs($team)
        ->post(route('crisis.incidents.review.store', $incident), [
            'summary' => 'The courtyard worked as a backup.',
            'what_worked' => 'The phone tree reached families quickly.',
            'what_to_improve' => 'The hall drain needs repair.',
            'follow_up_actions' => 'Ask the facilities team to repair the drain this week.',
        ])
        ->assertRedirect(route('crisis.incidents.show', $incident));

    $review = CrisisReview::query()->where('crisis_incident_id', $incident->id)->first();

    expect($review)->not->toBeNull()
        ->and($review->conducted_by)->toBe($team->id)
        ->and($review->summary)->toBe('The courtyard worked as a backup.');

    $this->actingAs($team)
        ->get(route('crisis.incidents.show', $incident))
        ->assertSee('Families have been called.')
        ->assertSee('The hall drain needs repair.');
});

test('crisis records are refused for people outside the crisis team', function (string $role) {
    [, $church] = CommunicationWorld::church();
    $outsider = match ($role) {
        'donor' => User::factory()->donor()->create(),
        'drafter' => tap(User::factory()->church()->create(), function (User $user) use ($church): void {
            CommunicationWorld::grant($user, $church, Permissions::teamMember());
        }),
        'admin' => User::factory()->admin()->create(),
        default => User::factory()->create(),
    };

    $incident = CrisisIncident::factory()->create([
        'church_id' => $church->id,
        'title' => 'Confidential incident',
        'logged_by' => User::factory()->admin(),
    ]);

    $this->actingAs($outsider)
        ->get(route('crisis.index'))
        ->assertForbidden();

    $this->actingAs($outsider)
        ->get(route('crisis.incidents.show', $incident))
        ->assertForbidden();

    $this->actingAs($outsider)
        ->post(route('crisis.incidents.store'), [
            'title' => 'Should not save',
            'description' => 'No access',
            'severity' => 'low',
            'occurred_at' => now()->toDateTimeString(),
        ])
        ->assertForbidden();

    $this->assertDatabaseMissing('crisis_incidents', ['title' => 'Should not save']);
})->with(['donor', 'drafter', 'admin']);

test('a configured administrator can open crisis records', function () {
    $admin = User::factory()->admin()->create();
    CommunicationAccessGrant::storeFor($admin, 'global', null, null, Permissions::crisis());

    $incident = CrisisIncident::factory()->create([
        'church_id' => null,
        'hub_id' => null,
        'title' => 'Platform incident',
        'logged_by' => $admin->id,
    ]);

    $this->actingAs($admin)
        ->get(route('crisis.incidents.show', $incident))
        ->assertOk()
        ->assertSee('Platform incident');
});

test('a view-only crisis user can read an incident but cannot log or review it', function () {
    [, $church] = CommunicationWorld::church();
    $reader = User::factory()->church()->create();
    CommunicationWorld::grant($reader, $church, [Permissions::CRISIS_VIEW]);
    $incident = CrisisIncident::factory()->create([
        'church_id' => $church->id,
        'title' => 'Visible incident',
    ]);

    $this->actingAs($reader)
        ->get(route('crisis.incidents.show', $incident))
        ->assertOk()
        ->assertSee('Visible incident')
        ->assertDontSee('Add log entry');

    $this->actingAs($reader)
        ->post(route('crisis.incidents.logs.store', $incident), ['entry' => 'Not allowed'])
        ->assertForbidden();

    $this->actingAs($reader)
        ->post(route('crisis.incidents.review.store', $incident), ['summary' => 'Not allowed'])
        ->assertForbidden();

    expect(CrisisIncidentLog::query()->where('entry', 'Not allowed')->exists())->toBeFalse()
        ->and(CrisisReview::query()->count())->toBe(0);
});

test('another church cannot see crisis contacts or incidents', function () {
    [, $church] = CommunicationWorld::church('Grace Chapel');
    [, $otherChurch] = CommunicationWorld::church('Hope Chapel');
    $team = User::factory()->church()->create();
    $other = User::factory()->church()->create();
    CommunicationWorld::grant($team, $church, Permissions::crisisTeam());
    CommunicationWorld::grant($other, $otherChurch, Permissions::crisisTeam());

    $plan = CrisisPlan::factory()->create([
        'church_id' => $church->id,
        'title' => 'Grace plan',
        'created_by' => $team->id,
    ]);
    $plan->checklistItems()->create([
        'label' => 'Spokesperson identified',
        'sort_order' => 1,
    ]);
    CrisisEmergencyContact::query()->create([
        'church_id' => $church->id,
        'name' => 'Grace only contact',
        'role' => 'Spokesperson',
        'phone' => '+254700000009',
        'priority' => 1,
    ]);
    $incident = CrisisIncident::factory()->create([
        'church_id' => $church->id,
        'title' => 'Grace only incident',
        'logged_by' => $team->id,
    ]);

    $this->actingAs($other)
        ->get(route('crisis.index'))
        ->assertOk()
        ->assertDontSee('Grace only contact')
        ->assertDontSee('Grace plan');

    $this->actingAs($other)
        ->get(route('crisis.incidents.show', $incident))
        ->assertNotFound();

    $this->actingAs($other)
        ->put(route('crisis.checklist.update', CrisisChecklistItem::query()->first()), ['is_complete' => '1'])
        ->assertNotFound();

    $this->actingAs($team)
        ->get(route('crisis.index', ['church_id' => $church->id]))
        ->assertSee('Grace only contact');
});

test('guests cannot open the crisis module', function () {
    $this->get(route('crisis.index'))->assertNotFound();
    $this->get(route('crisis.incidents.index'))->assertNotFound();
});

test('the general church administrator is denied crisis and the crisis team is allowed', function () {
    [$owner] = CommunicationWorld::church('Grace Chapel Nairobi');
    $owner->update(['email' => 'church@me2foundation.org']);

    $this->seed(CommunicationAccessSeeder::class);
    $this->seed(ComicAccessSeeder::class);

    $churchAccount = User::query()->where('email', 'church@me2foundation.org')->firstOrFail();
    $comicChurchAdmin = User::query()->where('email', 'church.admin@comic.me2.test')->firstOrFail();
    $crisisTeam = User::query()->where('email', 'crisis.team@me2foundation.org')->firstOrFail();

    $grant = CommunicationAccessGrant::query()->where('user_id', $churchAccount->id)->firstOrFail();

    expect($grant->permissions)->not->toContain(Permissions::CRISIS_VIEW)
        ->and($grant->permissions)->not->toContain(Permissions::CRISIS_MANAGE);

    $this->actingAs($churchAccount)
        ->get(route('crisis.index'))
        ->assertForbidden();

    $this->actingAs($comicChurchAdmin)
        ->get(route('crisis.index'))
        ->assertForbidden();

    $this->actingAs($crisisTeam)
        ->get(route('crisis.index'))
        ->assertOk()
        ->assertSee('Crisis communication');
});
