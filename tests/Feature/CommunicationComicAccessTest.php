<?php

use App\Comic\Access\ComicRole;
use App\Comic\Access\ComicRoleAssignment;
use App\Communication\ContentStatus;
use App\Communication\ContentWorkflow;
use App\Models\Communication\CommunicationProject;
use App\Models\Communication\ContentItem;
use App\Models\Communication\ContentTransition;
use App\Models\Crisis\CrisisIncident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CommunicationWorld;

uses(RefreshDatabase::class);

test('comic church administrator manages projects content and crisis for that church only', function () {
    [, $church] = CommunicationWorld::church('Grace Chapel');
    [, $other] = CommunicationWorld::church('Hope Chapel');
    $administrator = User::factory()->church()->create();

    ComicRoleAssignment::factory()->role(ComicRole::ChurchAdministrator)->create([
        'user_id' => $administrator->id,
        'church_id' => $church->id,
    ]);

    $this->actingAs($administrator)
        ->post(route('communication.projects.store'), [
            'church_id' => $church->id,
            'name' => 'Youth Week',
            'campaign_objective' => 'Welcome young people.',
            'target_audience' => 'Youth',
            'key_message' => 'You belong here.',
            'communication_channels' => ['Youth meeting'],
            'content_plan' => 'Announce, remind, and thank.',
            'responsible_team' => 'Youth communication team',
            'performance_indicators_text' => 'Attendance',
            'status' => 'planning',
        ])
        ->assertRedirect();

    $project = CommunicationProject::query()->where('name', 'Youth Week')->first();

    expect($project)->not->toBeNull()
        ->and($project->church_id)->toBe($church->id);

    $this->actingAs($administrator)
        ->post(route('communication.content.store'), [
            'church_id' => $church->id,
            'title' => 'Youth week notice',
            'channel' => 'WhatsApp',
            'body' => 'Meet on Saturday.',
        ])
        ->assertRedirect();

    $item = ContentItem::query()->where('title', 'Youth week notice')->firstOrFail();

    $this->actingAs($administrator)
        ->post(route('communication.content.transition', $item), ['to_status' => 'draft'])
        ->assertRedirect();

    $this->actingAs($administrator)
        ->post(route('communication.content.transition', $item), ['to_status' => 'review'])
        ->assertRedirect();

    $this->actingAs($administrator)
        ->post(route('communication.content.transition', $item), [
            'to_status' => 'approval',
            'notes' => 'Church administrator reviewed this.',
        ])
        ->assertRedirect();

    $this->actingAs($administrator)
        ->post(route('communication.content.transition', $item), [
            'to_status' => 'scheduled',
            'scheduled_for' => '2026-08-01 10:00:00',
            'notes' => 'Approved by the church administrator.',
        ])
        ->assertRedirect();

    expect($item->fresh()->status)->toBe(ContentStatus::Scheduled)
        ->and(ContentTransition::query()->where('action', ContentWorkflow::ACTION_APPROVED)->value('user_id'))->toBe($administrator->id);

    $this->actingAs($administrator)
        ->get(route('crisis.index'))
        ->assertOk()
        ->assertSee('Crisis communication');

    $foreign = CrisisIncident::factory()->create([
        'church_id' => $other->id,
        'title' => 'Hope Chapel confidential',
    ]);

    $this->actingAs($administrator)
        ->get(route('crisis.incidents.show', $foreign))
        ->assertNotFound();
});

test('a communication team member can draft content but cannot approve it or open crisis records', function () {
    [, $church] = CommunicationWorld::church();
    $member = User::factory()->church()->create();

    ComicRoleAssignment::factory()->role(ComicRole::CommunicationTeamMember)->create([
        'user_id' => $member->id,
        'church_id' => $church->id,
    ]);

    $item = ContentItem::factory()->create([
        'church_id' => $church->id,
        'created_by' => $member->id,
        'title' => 'Team draft',
        'body' => 'First draft.',
        'status' => ContentStatus::Draft,
    ]);

    $this->actingAs($member)
        ->post(route('communication.content.transition', $item), ['to_status' => 'review'])
        ->assertRedirect();

    expect($item->fresh()->status)->toBe(ContentStatus::Review);

    $this->actingAs($member)
        ->post(route('communication.content.transition', $item), ['to_status' => 'approval'])
        ->assertForbidden();

    $this->actingAs($member)
        ->get(route('crisis.index'))
        ->assertForbidden();
});

test('a configured comic administrator can open platform crisis records', function () {
    $administrator = User::factory()->create();

    ComicRoleAssignment::factory()->role(ComicRole::ComicAdministrator)->create([
        'user_id' => $administrator->id,
    ]);

    $incident = CrisisIncident::factory()->create([
        'church_id' => null,
        'hub_id' => null,
        'title' => 'Platform crisis note',
        'logged_by' => $administrator->id,
    ]);

    $this->actingAs($administrator)
        ->get(route('crisis.incidents.show', $incident))
        ->assertOk()
        ->assertSee('Platform crisis note');
});
