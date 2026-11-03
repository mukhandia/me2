<?php

use App\Communication\ContentStatus;
use App\Communication\ContentWorkflow;
use App\Communication\Permissions;
use App\Models\Communication\CommunicationProject;
use App\Models\Communication\ContentItem;
use App\Models\Communication\ContentTransition;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CommunicationWorld;

uses(RefreshDatabase::class);

/**
 * @param  list<string>  $permissions
 */
function contentActor(mixed $church, array $permissions): User
{
    $user = User::factory()->church()->create();
    CommunicationWorld::grant($user, $church, $permissions);

    return $user;
}

test('content moves through every workflow stage and logs approvals', function () {
    [, $church] = CommunicationWorld::church();
    $drafter = contentActor($church, Permissions::teamMember());
    $reviewer = contentActor($church, Permissions::reviewer());
    $publisher = contentActor($church, [Permissions::CONTENT_VIEW, Permissions::CONTENT_PUBLISH]);
    $analyst = contentActor($church, [Permissions::CONTENT_VIEW, Permissions::CONTENT_ANALYTICS]);

    $this->actingAs($drafter)
        ->post(route('communication.content.store'), [
            'title' => 'Easter invitation',
            'channel' => 'WhatsApp',
            'audience' => 'Neighbours',
            'summary' => 'Service times',
            'body' => 'Join us on Easter Sunday.',
        ])
        ->assertRedirect();

    $item = ContentItem::query()->where('title', 'Easter invitation')->firstOrFail();

    expect($item->status)->toBe(ContentStatus::Idea)
        ->and($item->church_id)->toBe($church->id);

    $this->actingAs($drafter)
        ->post(route('communication.content.transition', $item), ['to_status' => 'draft'])
        ->assertRedirect(route('communication.content.show', $item));

    $this->actingAs($drafter)
        ->post(route('communication.content.transition', $item), ['to_status' => 'review', 'notes' => 'Ready for review'])
        ->assertRedirect();

    $this->actingAs($reviewer)
        ->post(route('communication.content.transition', $item), ['to_status' => 'approval', 'notes' => 'Reviewed and passed on'])
        ->assertRedirect();

    $this->actingAs($reviewer)
        ->post(route('communication.content.transition', $item), [
            'to_status' => 'scheduled',
            'scheduled_for' => '2026-04-05 09:00:00',
            'notes' => 'Approved for Easter Sunday',
        ])
        ->assertRedirect();

    $this->actingAs($publisher)
        ->post(route('communication.content.transition', $item), ['to_status' => 'published'])
        ->assertRedirect();

    $this->actingAs($analyst)
        ->post(route('communication.content.transition', $item), [
            'to_status' => 'analytics',
            'notes' => 'Reached 200 households.',
        ])
        ->assertRedirect();

    $item->refresh();

    expect($item->status)->toBe(ContentStatus::Analytics)
        ->and($item->analytics_notes)->toBe('Reached 200 households.')
        ->and($item->published_at)->not->toBeNull()
        ->and($item->scheduled_for)->not->toBeNull();

    expect(ContentTransition::query()->orderBy('id')->pluck('action')->all())->toBe([
        ContentWorkflow::ACTION_DRAFTED,
        ContentWorkflow::ACTION_SUBMITTED,
        ContentWorkflow::ACTION_REVIEWED,
        ContentWorkflow::ACTION_APPROVED,
        ContentWorkflow::ACTION_PUBLISHED,
        ContentWorkflow::ACTION_ANALYTICS,
    ]);

    $approval = ContentTransition::query()->where('action', ContentWorkflow::ACTION_APPROVED)->first();

    expect($approval)->not->toBeNull()
        ->and($approval->user_id)->toBe($reviewer->id)
        ->and($approval->notes)->toBe('Approved for Easter Sunday')
        ->and($approval->isApprovalDecision())->toBeTrue();

    $this->actingAs($reviewer)
        ->get(route('communication.content.show', $item))
        ->assertSee('Approved for Easter Sunday')
        ->assertSee('Reached 200 households.');
});

test('a reviewer can send content back to draft', function () {
    [, $church] = CommunicationWorld::church();
    $reviewer = contentActor($church, Permissions::reviewer());
    $item = ContentItem::factory()->status(ContentStatus::Review)->create([
        'church_id' => $church->id,
        'body' => 'Needs a clearer invitation.',
    ]);

    $this->actingAs($reviewer)
        ->post(route('communication.content.transition', $item), [
            'to_status' => 'draft',
            'notes' => 'Please name the service time.',
        ])
        ->assertRedirect();

    expect($item->fresh()->status)->toBe(ContentStatus::Draft);
    $this->assertDatabaseHas('content_transitions', [
        'content_item_id' => $item->id,
        'action' => ContentWorkflow::ACTION_CHANGES_REQUESTED,
        'user_id' => $reviewer->id,
    ]);
});

test('an approver can reject content back to draft', function () {
    [, $church] = CommunicationWorld::church();
    $approver = contentActor($church, [Permissions::CONTENT_VIEW, Permissions::CONTENT_APPROVE]);
    $item = ContentItem::factory()->status(ContentStatus::Approval)->create(['church_id' => $church->id]);

    $this->actingAs($approver)
        ->post(route('communication.content.transition', $item), [
            'to_status' => 'draft',
            'notes' => 'Not approved.',
        ])
        ->assertRedirect();

    expect($item->fresh()->status)->toBe(ContentStatus::Draft);
    $this->assertDatabaseHas('content_transitions', [
        'content_item_id' => $item->id,
        'action' => ContentWorkflow::ACTION_REJECTED,
    ]);
});

test('a publisher can return scheduled content to approval', function () {
    [, $church] = CommunicationWorld::church();
    $publisher = contentActor($church, [Permissions::CONTENT_VIEW, Permissions::CONTENT_PUBLISH]);
    $item = ContentItem::factory()->status(ContentStatus::Scheduled)->create([
        'church_id' => $church->id,
        'scheduled_for' => '2026-04-05 09:00:00',
    ]);

    $this->actingAs($publisher)
        ->post(route('communication.content.transition', $item), ['to_status' => 'approval'])
        ->assertRedirect();

    expect($item->fresh()->status)->toBe(ContentStatus::Approval);
    $this->assertDatabaseHas('content_transitions', [
        'content_item_id' => $item->id,
        'action' => ContentWorkflow::ACTION_UNSCHEDULED,
    ]);
});

test('a church administrator can review and approve', function () {
    [, $church] = CommunicationWorld::church();
    $administrator = contentActor($church, Permissions::churchAdministrator());
    $item = ContentItem::factory()->status(ContentStatus::Review)->create([
        'church_id' => $church->id,
        'body' => 'Approved copy.',
    ]);

    $this->actingAs($administrator)
        ->post(route('communication.content.transition', $item), ['to_status' => 'approval'])
        ->assertRedirect();

    $this->actingAs($administrator)
        ->post(route('communication.content.transition', $item), [
            'to_status' => 'scheduled',
            'scheduled_for' => '2026-12-24 18:00:00',
        ])
        ->assertRedirect();

    expect($item->fresh()->status)->toBe(ContentStatus::Scheduled);
    expect($administrator->can('update', $item->fresh()))->toBeTrue();
});

test('a drafter cannot approve content', function () {
    [, $church] = CommunicationWorld::church();
    $drafter = contentActor($church, Permissions::teamMember());
    $item = ContentItem::factory()->status(ContentStatus::Review)->create(['church_id' => $church->id]);

    expect($drafter->can('view', $item))->toBeTrue()
        ->and($drafter->can('update', $item))->toBeFalse();

    $this->actingAs($drafter)
        ->post(route('communication.content.transition', $item), ['to_status' => 'approval'])
        ->assertForbidden();

    expect($item->fresh()->status)->toBe(ContentStatus::Review);
    $this->assertDatabaseCount('content_transitions', 0);
});

test('a reviewer cannot publish content', function () {
    [, $church] = CommunicationWorld::church();
    $reviewer = contentActor($church, Permissions::reviewer());
    $item = ContentItem::factory()->status(ContentStatus::Scheduled)->create([
        'church_id' => $church->id,
        'scheduled_for' => '2026-04-05 09:00:00',
    ]);

    $this->actingAs($reviewer)
        ->post(route('communication.content.transition', $item), ['to_status' => 'published'])
        ->assertForbidden();

    expect($item->fresh()->status)->toBe(ContentStatus::Scheduled)
        ->and($item->fresh()->published_at)->toBeNull();
});

test('a donor cannot open content and another church cannot see it', function () {
    [, $church] = CommunicationWorld::church('Grace Chapel');
    [, $otherChurch] = CommunicationWorld::church('Hope Chapel');
    $drafter = contentActor($church, Permissions::teamMember());
    $other = contentActor($otherChurch, Permissions::churchAdministrator());
    $item = ContentItem::factory()->create([
        'church_id' => $church->id,
        'title' => 'Members only note',
    ]);

    $this->get(route('communication.content.index'))->assertNotFound();

    $this->actingAs(User::factory()->donor()->create())
        ->get(route('communication.content.index'))
        ->assertForbidden();

    $this->actingAs($other)
        ->get(route('communication.content.show', $item))
        ->assertNotFound();

    $this->actingAs($drafter)
        ->get(route('communication.content.index'))
        ->assertSee('Members only note');
});

test('content cannot jump from idea to published', function () {
    [, $church] = CommunicationWorld::church();
    $administrator = contentActor($church, Permissions::churchAdministrator());
    $item = ContentItem::factory()->create(['church_id' => $church->id, 'body' => 'Not ready.']);

    $this->actingAs($administrator)
        ->from(route('communication.content.show', $item))
        ->post(route('communication.content.transition', $item), ['to_status' => 'published'])
        ->assertRedirect(route('communication.content.show', $item))
        ->assertSessionHasErrors([
            'to_status' => 'Content cannot move from Idea to Published.',
        ]);

    expect($item->fresh()->status)->toBe(ContentStatus::Idea);
});

test('drafting requires a body and scheduling requires a date', function () {
    [, $church] = CommunicationWorld::church();
    $drafter = contentActor($church, Permissions::teamMember());
    $approver = contentActor($church, [Permissions::CONTENT_VIEW, Permissions::CONTENT_APPROVE]);
    $idea = ContentItem::factory()->create(['church_id' => $church->id, 'body' => null]);
    $approval = ContentItem::factory()->status(ContentStatus::Approval)->create([
        'church_id' => $church->id,
        'scheduled_for' => null,
    ]);

    $this->actingAs($drafter)
        ->from(route('communication.content.show', $idea))
        ->post(route('communication.content.transition', $idea), ['to_status' => 'draft'])
        ->assertSessionHasErrors(['body' => 'Add the content body before moving it to draft.']);

    $this->actingAs($approver)
        ->from(route('communication.content.show', $approval))
        ->post(route('communication.content.transition', $approval), ['to_status' => 'scheduled'])
        ->assertSessionHasErrors(['scheduled_for' => 'Choose a publish date before scheduling this content.']);

    expect($idea->fresh()->status)->toBe(ContentStatus::Idea)
        ->and($approval->fresh()->status)->toBe(ContentStatus::Approval);
});

test('archived content leaves the calendar and can be restored', function () {
    [, $church] = CommunicationWorld::church();
    $archivist = contentActor($church, [Permissions::CONTENT_VIEW, Permissions::CONTENT_ARCHIVE]);
    $item = ContentItem::factory()->status(ContentStatus::Published)->create([
        'church_id' => $church->id,
        'title' => 'Christmas thank you',
        'published_at' => now(),
        'scheduled_for' => now(),
    ]);

    $this->actingAs($archivist)
        ->post(route('communication.content.archive.store', $item))
        ->assertRedirect(route('communication.content.archive'));

    expect($item->fresh()->archived_at)->not->toBeNull()
        ->and($item->fresh()->status)->toBe(ContentStatus::Published);

    $this->actingAs($archivist)
        ->get(route('communication.content.index'))
        ->assertDontSee('Christmas thank you');

    $this->actingAs($archivist)
        ->get(route('communication.content.archive'))
        ->assertSee('Christmas thank you');

    $this->actingAs($archivist)
        ->get(route('communication.content.calendar'))
        ->assertDontSee('Christmas thank you');

    $this->actingAs($archivist)
        ->post(route('communication.content.restore', $item))
        ->assertRedirect(route('communication.content.show', $item));

    expect($item->fresh()->archived_at)->toBeNull();

    $this->assertDatabaseHas('content_transitions', [
        'content_item_id' => $item->id,
        'action' => ContentWorkflow::ACTION_ARCHIVED,
    ]);
});

test('content can belong to a communication project and appear on the calendar', function () {
    [, $church] = CommunicationWorld::church();
    $author = contentActor($church, Permissions::churchAdministrator());
    $project = CommunicationProject::factory()->create([
        'church_id' => $church->id,
        'name' => 'Community Outreach',
        'created_by' => $author->id,
    ]);

    $this->actingAs($author)
        ->post(route('communication.content.store'), [
            'title' => 'Outreach reminder',
            'channel' => 'SMS',
            'body' => 'We will be in the neighbourhood on Saturday.',
            'communication_project_id' => $project->id,
            'scheduled_for' => now()->format('Y-m-d H:i:s'),
        ])
        ->assertRedirect();

    $item = ContentItem::query()->where('title', 'Outreach reminder')->firstOrFail();

    expect($item->communication_project_id)->toBe($project->id)
        ->and($item->church_id)->toBe($church->id);

    $this->actingAs($author)
        ->get(route('communication.content.show', $item))
        ->assertSee('Community Outreach');

    $this->actingAs($author)
        ->post(route('communication.content.transition', $item), ['to_status' => 'draft'])
        ->assertRedirect();

    $item->update([
        'status' => ContentStatus::Scheduled,
        'scheduled_for' => now(),
    ]);

    $this->actingAs($author)
        ->get(route('communication.content.calendar', ['month' => now()->format('Y-m')]))
        ->assertSee('Outreach reminder');
});

test('content titles are escaped', function () {
    [, $church] = CommunicationWorld::church();
    $author = contentActor($church, Permissions::teamMember());
    $item = ContentItem::factory()->create([
        'church_id' => $church->id,
        'title' => '<script>alert(1)</script>',
    ]);

    $this->actingAs($author)
        ->get(route('communication.content.show', $item))
        ->assertSee('<script>alert(1)</script>')
        ->assertDontSee('<script>alert(1)</script>', false);
});
