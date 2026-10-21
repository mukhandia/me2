<?php

use App\Communication\ContentStatus;
use App\Communication\Permissions;
use App\Models\Communication\ContentItem;
use App\Models\User;
use App\Notifications\Comic\EventNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Support\CommunicationWorld;

uses(RefreshDatabase::class);

test('the scheduler registers content publishing and reminders', function () {
    $this->artisan('schedule:list')
        ->assertSuccessful()
        ->expectsOutputToContain('communication:publish-due')
        ->expectsOutputToContain('communication:remind-due');
});

test('due scheduled content is published and future content stays scheduled', function () {
    Notification::fake();
    [, $church] = CommunicationWorld::church();
    $author = User::factory()->church()->create();

    $due = ContentItem::factory()->status(ContentStatus::Scheduled)->create([
        'church_id' => $church->id,
        'created_by' => $author->id,
        'title' => 'Sunday notice',
        'scheduled_for' => now()->subMinute(),
    ]);
    $later = ContentItem::factory()->status(ContentStatus::Scheduled)->create([
        'church_id' => $church->id,
        'created_by' => $author->id,
        'scheduled_for' => now()->addDays(3),
    ]);

    $this->artisan('communication:publish-due')->assertSuccessful();

    expect($due->fresh()->status)->toBe(ContentStatus::Published)
        ->and($due->fresh()->published_at)->not->toBeNull()
        ->and($later->fresh()->status)->toBe(ContentStatus::Scheduled);

    Notification::assertSentTo($author, EventNotification::class, function (EventNotification $notification) use ($due): bool {
        return str_contains($notification->body, $due->title);
    });
});

test('the scheduler skips unapproved AI content and a person cannot publish it directly', function () {
    [, $church] = CommunicationWorld::church();
    $publisher = User::factory()->church()->create();
    CommunicationWorld::grant($publisher, $church, [Permissions::CONTENT_VIEW, Permissions::CONTENT_PUBLISH]);

    $item = ContentItem::factory()->status(ContentStatus::Scheduled)->create([
        'church_id' => $church->id,
        'created_by' => $publisher->id,
        'ai_generated' => true,
        'human_approved_at' => null,
        'scheduled_for' => now()->subMinute(),
        'body' => 'AI-generated draft body',
    ]);

    $this->artisan('communication:publish-due')->assertSuccessful();
    expect($item->fresh()->status)->toBe(ContentStatus::Scheduled);

    $this->actingAs($publisher)
        ->post(route('communication.content.transition', $item), ['to_status' => 'published'])
        ->assertSessionHasErrors('to_status');

    expect($item->fresh()->status)->toBe(ContentStatus::Scheduled)
        ->and($item->fresh()->published_at)->toBeNull();

    $item->forceFill(['human_approved_at' => now()])->save();

    $this->artisan('communication:publish-due')->assertSuccessful();
    expect($item->fresh()->status)->toBe(ContentStatus::Published);
});

test('a schedule reminder is sent once for content due within a day', function () {
    Notification::fake();
    [, $church] = CommunicationWorld::church();
    $author = User::factory()->church()->create();

    $item = ContentItem::factory()->status(ContentStatus::Scheduled)->create([
        'church_id' => $church->id,
        'created_by' => $author->id,
        'scheduled_for' => now()->addHours(6),
    ]);

    $this->artisan('communication:remind-due')->assertSuccessful();
    $this->artisan('communication:remind-due')->assertSuccessful();

    expect($item->fresh()->schedule_reminded_at)->not->toBeNull();
    Notification::assertSentToTimes($author, EventNotification::class, 1);
});
