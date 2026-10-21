<?php

use App\Ai\AiTask;
use App\Comic\Access\ComicRole;
use App\Communication\ContentStatus;
use App\Communication\Permissions;
use App\Enums\UserRole;
use App\Models\AiUsageLog;
use App\Models\Communication\ContentItem;
use App\Models\Communication\SermonPack;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\Support\ComicActors;
use Tests\Support\CommunicationWorld;

uses(RefreshDatabase::class);

test('a transcript becomes one sermon pack of labelled drafts', function () {
    $church = ComicActors::church('Sermon Chapel');
    $administrator = ComicActors::role(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);

    $this->actingAs($administrator)
        ->get(route('communication.ai.sermons.create'))
        ->assertOk()
        ->assertSee('AI assists communication. It is not a theological authority.');

    $this->actingAs($administrator)
        ->post(route('communication.ai.sermons.store'), [
            'church_id' => $church->id,
            'transcript' => 'John 3:16 was the text. The preacher spoke about welcome.',
        ])
        ->assertRedirect();

    $pack = SermonPack::query()->first();

    expect($pack)->not->toBeNull()
        ->and($pack->source)->toBe('text')
        ->and($pack->audio_path)->toBeNull()
        ->and($pack->items)->toHaveCount(8);

    $tasks = $pack->items->pluck('ai_task')->all();

    expect($tasks)->toEqual(array_map(fn (AiTask $task) => $task->value, AiTask::sermonPack()));

    foreach ($pack->items as $item) {
        expect($item->status)->toBe(ContentStatus::Draft)
            ->and($item->ai_generated)->toBeTrue()
            ->and($item->human_approved_at)->toBeNull()
            ->and($item->summary)->toBe('AI-generated')
            ->and($item->body)->toContain('not a theological authority');
    }

    expect(AiUsageLog::query()->count())->toBe(8);

    $publisher = User::factory()->church()->create();
    CommunicationWorld::grant($publisher, $church, [Permissions::CONTENT_VIEW, Permissions::CONTENT_PUBLISH]);
    $draft = $pack->items->first();
    $draft->forceFill([
        'status' => ContentStatus::Scheduled,
        'scheduled_for' => now()->subMinute(),
    ])->save();

    $this->actingAs($publisher)
        ->post(route('communication.content.transition', $draft), ['to_status' => 'published'])
        ->assertSessionHasErrors('to_status');

    expect($draft->fresh()->status)->toBe(ContentStatus::Scheduled);
});

test('sermon audio is stored privately and transcribed before the pack is drafted', function () {
    Storage::fake('sermons');
    $church = ComicActors::church('Audio Chapel');
    $administrator = ComicActors::role(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);
    $other = ComicActors::role(ComicRole::ChurchAdministrator, ['church_id' => ComicActors::church('Other Chapel')->id], UserRole::Church);

    $this->actingAs($administrator)
        ->post(route('communication.ai.sermons.store'), [
            'church_id' => $church->id,
            'audio' => UploadedFile::fake()->create('sunday.mp3', 20, 'audio/mpeg'),
        ])
        ->assertRedirect();

    $pack = SermonPack::query()->firstOrFail();

    expect($pack->source)->toBe('audio')
        ->and($pack->transcript)->toContain('John 3:16')
        ->and($pack->audio_path)->not->toBeNull();

    Storage::disk('sermons')->assertExists($pack->audio_path);
    expect(Storage::disk('public')->exists($pack->audio_path))->toBeFalse();

    auth()->logout();

    $this->get(route('communication.ai.sermons.audio', $pack))->assertNotFound();

    $this->actingAs($other)
        ->get(route('communication.ai.sermons.audio', $pack))
        ->assertNotFound();

    $response = $this->actingAs($administrator)
        ->get(route('communication.ai.sermons.audio', $pack))
        ->assertOk();

    $cache = (string) $response->headers->get('Cache-Control');

    expect($cache)->toContain('private')->and($cache)->toContain('no-store');
});

test('sermon audio rejects other file types and files over the size limit', function () {
    $church = ComicActors::church('Limit Chapel');
    $administrator = ComicActors::role(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);
    config(['ai.speech.max_kilobytes' => 5]);

    $this->actingAs($administrator)
        ->post(route('communication.ai.sermons.store'), [
            'church_id' => $church->id,
            'audio' => UploadedFile::fake()->create('notes.pdf', 2, 'application/pdf'),
        ])
        ->assertSessionHasErrors('audio');

    $this->actingAs($administrator)
        ->post(route('communication.ai.sermons.store'), [
            'church_id' => $church->id,
            'audio' => UploadedFile::fake()->create('long.mp3', 8, 'audio/mpeg'),
        ])
        ->assertSessionHasErrors('audio');

    expect(SermonPack::query()->count())->toBe(0);
});

test('the null speech driver does not send audio or save a pack', function () {
    Http::fake();
    Storage::fake('sermons');
    $church = ComicActors::church('Silent Chapel');
    $administrator = ComicActors::role(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);
    config(['ai.speech.driver' => 'null']);

    $this->actingAs($administrator)
        ->from(route('communication.ai.sermons.create'))
        ->post(route('communication.ai.sermons.store'), [
            'church_id' => $church->id,
            'audio' => UploadedFile::fake()->create('sunday.mp3', 10, 'audio/mpeg'),
        ])
        ->assertRedirect(route('communication.ai.sermons.create'))
        ->assertSessionHasErrors('transcript');

    expect(SermonPack::query()->count())->toBe(0)
        ->and(ContentItem::query()->count())->toBe(0);

    Http::assertNothingSent();
    Storage::disk('sermons')->assertDirectoryEmpty('churches/'.$church->id);
});

test('the whisper driver sends audio only with the configured key', function () {
    Storage::fake('sermons');
    Http::fake([
        'https://speech.example/v1/audio/transcriptions' => Http::response(['text' => 'Whisper transcript. John 3:16.']),
    ]);

    $church = ComicActors::church('Whisper Chapel');
    $administrator = ComicActors::role(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);

    config([
        'ai.speech.driver' => 'openai',
        'ai.speech.key' => 'whisper-key-from-config',
        'ai.speech.url' => 'https://speech.example/v1',
        'ai.speech.model' => 'whisper-1',
    ]);

    $this->actingAs($administrator)
        ->post(route('communication.ai.sermons.store'), [
            'church_id' => $church->id,
            'audio' => UploadedFile::fake()->create('sunday.wav', 12, 'audio/wav'),
            'language' => 'en',
        ])
        ->assertRedirect();

    Http::assertSent(function ($request): bool {
        return str_contains($request->url(), '/audio/transcriptions')
            && $request->hasHeader('Authorization', 'Bearer whisper-key-from-config')
            && str_contains($request->body(), 'whisper-1');
    });

    expect(SermonPack::query()->first()->transcript)->toBe('Whisper transcript. John 3:16.');
});

test('a person without ai.use cannot prepare a sermon pack', function () {
    $donor = User::factory()->create();

    $this->actingAs($donor)
        ->get(route('communication.ai.sermons.create'))
        ->assertForbidden();
});
