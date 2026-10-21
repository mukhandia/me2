<?php

use App\Comic\Access\ComicRole;
use App\Communication\ContentStatus;
use App\Communication\Permissions;
use App\Enums\UserRole;
use App\Models\Communication\ContentItem;
use App\Models\Communication\ContentMetric;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\ComicActors;
use Tests\Support\CommunicationWorld;

uses(RefreshDatabase::class);

test('recording performance stores an import-ready row and moves published content to analytics', function () {
    [, $church] = CommunicationWorld::church();
    $analyst = User::factory()->church()->create();
    CommunicationWorld::grant($analyst, $church, [Permissions::CONTENT_VIEW, Permissions::CONTENT_ANALYTICS]);

    $item = ContentItem::factory()->status(ContentStatus::Published)->create([
        'church_id' => $church->id,
        'channel' => 'WhatsApp',
        'published_at' => now(),
    ]);

    $this->actingAs($analyst)
        ->post(route('communication.content.metrics.store', $item), [
            'channel' => 'WhatsApp',
            'recorded_on' => '2026-10-21',
            'reach' => 1200,
            'engagement' => 80,
            'clicks' => 15,
        ])
        ->assertRedirect(route('communication.content.show', $item));

    $item->refresh();
    $metric = ContentMetric::query()->where('content_item_id', $item->id)->first();

    expect($item->status)->toBe(ContentStatus::Analytics)
        ->and($metric)->not->toBeNull()
        ->and($metric->source)->toBe('manual')
        ->and($metric->import_payload['provider'])->toBe('manual')
        ->and($metric->import_payload['metrics']['reach'])->toBe(1200);

    $this->actingAs($analyst)
        ->post(route('communication.content.metrics.import', $item), [
            'rows' => [[
                'channel' => 'Facebook',
                'recorded_on' => '2026-10-21',
                'reach' => 400,
                'engagement' => 20,
                'clicks' => 4,
                'provider' => 'sample-export',
                'external_id' => 'row-9',
            ]],
        ])
        ->assertRedirect();

    $imported = ContentMetric::query()->where('channel', 'Facebook')->first();

    expect($imported->source)->toBe('import')
        ->and($imported->import_payload['external_id'])->toBe('row-9');
});

test('a viewer without analytics permission cannot record performance', function () {
    [, $church] = CommunicationWorld::church();
    $viewer = User::factory()->church()->create();
    CommunicationWorld::grant($viewer, $church, [Permissions::CONTENT_VIEW]);

    $item = ContentItem::factory()->status(ContentStatus::Published)->create([
        'church_id' => $church->id,
        'published_at' => now(),
    ]);

    $this->actingAs($viewer)
        ->post(route('communication.content.metrics.store', $item), [
            'channel' => 'WhatsApp',
            'recorded_on' => '2026-10-21',
            'reach' => 10,
            'engagement' => 1,
            'clicks' => 0,
        ])
        ->assertForbidden();

    expect(ContentMetric::query()->count())->toBe(0);
});

test('the church dashboard communication widget uses recorded content performance', function () {
    $church = ComicActors::church('Metrics Chapel');
    $church->forceFill([
        'email' => 'office@metrics.test',
        'phone' => '0700000000',
    ])->save();
    $administrator = ComicActors::role(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);

    $item = ContentItem::factory()->status(ContentStatus::Published)->create([
        'church_id' => $church->id,
        'published_at' => now(),
    ]);
    $item->metrics()->create([
        'channel' => 'WhatsApp',
        'reach' => 1200,
        'engagement' => 80,
        'clicks' => 15,
        'recorded_on' => '2026-10-21',
        'source' => 'manual',
        'recorded_by' => $administrator->id,
    ]);

    $this->actingAs($administrator)
        ->get(route('comic.church.dashboard'))
        ->assertOk()
        ->assertSee('Communication performance')
        ->assertSee('1,200')
        ->assertSee('Reach by channel')
        ->assertSee('WhatsApp')
        ->assertDontSee('No communication category scores yet.');
});
