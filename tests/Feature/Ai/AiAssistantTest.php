<?php

use App\Ai\AiTask;
use App\Comic\Access\ComicRole;
use App\Communication\ContentStatus;
use App\Communication\Permissions;
use App\Enums\UserRole;
use App\Models\AiUsageLog;
use App\Models\Communication\ContentItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\Support\ComicActors;
use Tests\Support\CommunicationWorld;

uses(RefreshDatabase::class);

test('the assistant page is hidden until the feature flag is on', function () {
    $church = ComicActors::church('Hidden AI Chapel');
    $administrator = ComicActors::role(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);

    config(['ai.assistant_enabled' => false]);

    $this->actingAs($administrator)
        ->get(route('communication.ai.index'))
        ->assertNotFound();
});

test('a person without ai.use cannot open the assistant', function () {
    $donor = User::factory()->create();

    $this->actingAs($donor)
        ->get(route('communication.ai.index'))
        ->assertForbidden();
});

test('the fake driver saves a labelled sermon draft that cannot be published directly', function () {
    $church = ComicActors::church('Sermon Chapel');
    $administrator = ComicActors::role(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);

    $this->actingAs($administrator)
        ->get(route('communication.ai.index'))
        ->assertOk()
        ->assertSee('CoMiC AI Assistant');

    $this->actingAs($administrator)
        ->post(route('communication.ai.store'), [
            'task' => AiTask::SummarizeSermon->value,
            'church_id' => $church->id,
            'input' => 'John 3:16 was the text. The preacher spoke about welcome.',
        ])
        ->assertRedirect();

    $item = ContentItem::query()->first();

    expect($item)->not->toBeNull()
        ->and($item->status)->toBe(ContentStatus::Draft)
        ->and($item->ai_generated)->toBeTrue()
        ->and($item->ai_task)->toBe(AiTask::SummarizeSermon->value)
        ->and($item->summary)->toBe('AI-generated')
        ->and($item->body)->toContain('AI-generated')
        ->and($item->human_approved_at)->toBeNull();

    expect(AiUsageLog::query()->where('content_item_id', $item->id)->where('driver', 'fake')->exists())->toBeTrue();

    $item->forceFill([
        'status' => ContentStatus::Scheduled,
        'scheduled_for' => now()->subMinute(),
    ])->save();

    $publisher = User::factory()->church()->create();
    CommunicationWorld::grant($publisher, $church, [Permissions::CONTENT_VIEW, Permissions::CONTENT_PUBLISH]);

    $this->actingAs($publisher)
        ->post(route('communication.content.transition', $item), ['to_status' => 'published'])
        ->assertSessionHasErrors('to_status');

    expect($item->fresh()->status)->toBe(ContentStatus::Scheduled);
});

test('the null driver does not call the network or save a draft', function () {
    Http::fake();
    $church = ComicActors::church('Quiet AI Chapel');
    $administrator = ComicActors::role(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);
    config(['ai.driver' => 'null']);

    $this->actingAs($administrator)
        ->from(route('communication.ai.index'))
        ->post(route('communication.ai.store'), [
            'task' => AiTask::DraftContent->value,
            'church_id' => $church->id,
            'input' => 'Announce the youth meeting.',
        ])
        ->assertRedirect(route('communication.ai.index'))
        ->assertSessionHasErrors('input');

    expect(ContentItem::query()->count())->toBe(0);
    Http::assertNothingSent();
});

test('audience analysis uses only the chosen church aggregates', function () {
    Http::fake([
        'https://example.test/v1/chat/completions' => Http::response([
            'choices' => [['message' => ['content' => 'The WhatsApp channel has the recorded reach.']]],
        ]),
    ]);

    $church = ComicActors::church('Audience Chapel');
    $other = ComicActors::church('Other Chapel');
    $administrator = ComicActors::role(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);

    $item = ContentItem::factory()->status(ContentStatus::Analytics)->create([
        'church_id' => $church->id,
        'published_at' => now(),
    ]);
    $item->metrics()->create([
        'channel' => 'WhatsApp',
        'reach' => 90,
        'engagement' => 12,
        'clicks' => 3,
        'recorded_on' => '2026-10-21',
        'source' => 'manual',
    ]);
    $otherItem = ContentItem::factory()->status(ContentStatus::Analytics)->create([
        'church_id' => $other->id,
    ]);
    $otherItem->metrics()->create([
        'channel' => 'SecretChannel',
        'reach' => 9999,
        'engagement' => 1,
        'clicks' => 1,
        'recorded_on' => '2026-10-21',
        'source' => 'manual',
    ]);

    config([
        'ai.driver' => 'openai',
        'ai.openai.key' => 'test-key-from-config',
        'ai.openai.url' => 'https://example.test/v1',
        'ai.openai.model' => 'test-model',
    ]);

    $this->actingAs($administrator)
        ->post(route('communication.ai.store'), [
            'task' => AiTask::AnalyzeAudience->value,
            'input' => 'What does our channel mix show?',
        ])
        ->assertSessionHasErrors('church_id');

    $this->actingAs($administrator)
        ->post(route('communication.ai.store'), [
            'task' => AiTask::AnalyzeAudience->value,
            'church_id' => $other->id,
            'input' => 'What does our channel mix show?',
        ])
        ->assertSessionHasErrors('church_id');

    $this->actingAs($administrator)
        ->post(route('communication.ai.store'), [
            'task' => AiTask::AnalyzeAudience->value,
            'church_id' => $church->id,
            'input' => 'What does our channel mix show?',
        ])
        ->assertRedirect();

    Http::assertSent(function ($request): bool {
        $body = $request->body();

        return $request->hasHeader('Authorization', 'Bearer test-key-from-config')
            && str_contains($body, 'reach 90')
            && str_contains($body, 'WhatsApp')
            && ! str_contains($body, 'SecretChannel')
            && ! str_contains($body, '9999');
    });

    $draft = ContentItem::query()->where('ai_task', AiTask::AnalyzeAudience->value)->first();

    expect($draft)->not->toBeNull()
        ->and($draft->status)->toBe(ContentStatus::Draft)
        ->and($draft->ai_generated)->toBeTrue()
        ->and($draft->body)->toContain('AI-generated');
});
