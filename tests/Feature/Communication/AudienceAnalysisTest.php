<?php

use App\Ai\AiTask;
use App\Comic\Access\ComicRole;
use App\Communication\ContentStatus;
use App\Enums\UserRole;
use App\Models\Communication\AudienceGroup;
use App\Models\Communication\AudienceObservation;
use App\Models\Communication\ContentItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\Support\ComicActors;

uses(RefreshDatabase::class);

test('audience suggestions use church aggregates and do not track individuals', function () {
    $church = ComicActors::church('Audience Chapel');
    $other = ComicActors::church('Elsewhere Chapel');
    $administrator = ComicActors::role(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);

    $this->actingAs($administrator)
        ->get(route('communication.audience.index'))
        ->assertOk()
        ->assertSee('CoMiC does not track individual people.')
        ->assertDontSee('name="email"', false)
        ->assertDontSee('name="person_name"', false);

    $this->actingAs($administrator)
        ->post(route('communication.audience.groups.store'), [
            'church_id' => $church->id,
            'name' => 'Youth',
        ])
        ->assertRedirect();

    $groupId = $church->fresh()->id
        ? AudienceGroup::query()->where('church_id', $church->id)->value('id')
        : null;

    $this->actingAs($administrator)
        ->post(route('communication.audience.observations.store'), [
            'church_id' => $church->id,
            'audience_group_id' => $groupId,
            'channel' => 'Instagram',
            'content_type' => 'Short video',
            'campaign' => 'Easter',
            'reach' => 20,
            'engagement' => 16,
            'clicks' => 2,
            'recorded_on' => '2026-10-21',
            'person_name' => 'Ada Private',
            'email' => 'ada@example.test',
        ])
        ->assertRedirect();

    $this->actingAs($administrator)
        ->post(route('communication.audience.observations.store'), [
            'church_id' => $church->id,
            'channel' => 'WhatsApp',
            'content_type' => 'Announcement',
            'reach' => 100,
            'engagement' => 5,
            'clicks' => 1,
            'recorded_on' => '2026-10-21',
        ])
        ->assertRedirect();

    AudienceObservation::query()->create([
        'church_id' => $other->id,
        'channel' => 'SecretChannel',
        'content_type' => 'Private',
        'reach' => 9999,
        'engagement' => 9999,
        'clicks' => 1,
        'recorded_on' => '2026-10-21',
    ]);

    $columns = Schema::getColumnListing('audience_observations');

    expect($columns)->not->toContain('email')
        ->and($columns)->not->toContain('phone')
        ->and($columns)->not->toContain('person_name');

    $this->actingAs($administrator)
        ->get(route('communication.audience.index'))
        ->assertOk()
        ->assertSee('Instagram')
        ->assertSee('Short-form video')
        ->assertSee('Easter')
        ->assertDontSee('SecretChannel')
        ->assertDontSee('Ada Private');

    $this->withSession(['locale' => 'sw'])
        ->actingAs($administrator)
        ->get(route('communication.audience.index'))
        ->assertOk()
        ->assertSee('Uchambuzi wa hadhira')
        ->assertSee('haifuatilii mtu mmoja mmoja');
});

test('an optional AI audience suggestion stays a draft and uses only this church', function () {
    Http::fake([
        'https://example.test/v1/chat/completions' => Http::response([
            'choices' => [['message' => ['content' => 'Instagram is the stronger youth channel.']]],
        ]),
    ]);

    $church = ComicActors::church('Suggest Chapel');
    $other = ComicActors::church('Hidden Chapel');
    $administrator = ComicActors::role(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);

    $this->actingAs($administrator)->post(route('communication.audience.groups.store'), [
        'church_id' => $church->id,
        'name' => 'Youth',
    ]);
    $groupId = AudienceGroup::query()->where('name', 'Youth')->value('id');

    $this->actingAs($administrator)->post(route('communication.audience.observations.store'), [
        'church_id' => $church->id,
        'audience_group_id' => $groupId,
        'channel' => 'Instagram',
        'content_type' => 'Short video',
        'reach' => 40,
        'engagement' => 20,
        'clicks' => 4,
        'recorded_on' => '2026-10-21',
    ]);

    AudienceObservation::query()->create([
        'church_id' => $other->id,
        'channel' => 'SecretChannel',
        'content_type' => 'Private',
        'reach' => 50,
        'engagement' => 50,
        'clicks' => 1,
        'recorded_on' => '2026-10-21',
    ]);

    config([
        'ai.driver' => 'openai',
        'ai.openai.key' => 'audience-key-from-config',
        'ai.openai.url' => 'https://example.test/v1',
        'ai.openai.model' => 'test-model',
    ]);

    $this->actingAs($administrator)
        ->post(route('communication.audience.suggest'), ['church_id' => $church->id])
        ->assertRedirect();

    Http::assertSent(function ($request): bool {
        $body = $request->body();

        return $request->hasHeader('Authorization', 'Bearer audience-key-from-config')
            && str_contains($body, 'Instagram')
            && str_contains($body, 'Youth')
            && ! str_contains($body, 'SecretChannel');
    });

    $draft = ContentItem::query()->where('ai_task', AiTask::AnalyzeAudience->value)->first();

    expect($draft)->not->toBeNull()
        ->and($draft->status)->toBe(ContentStatus::Draft)
        ->and($draft->ai_generated)->toBeTrue()
        ->and($draft->body)->toContain('not a theological authority');

    config(['ai.driver' => 'null']);

    $this->actingAs($administrator)
        ->from(route('communication.audience.index'))
        ->post(route('communication.audience.suggest'), ['church_id' => $church->id])
        ->assertRedirect()
        ->assertSessionHasErrors('ai');

    expect(ContentItem::query()->count())->toBe(1);

    $this->actingAs($administrator)
        ->get(route('communication.audience.index'))
        ->assertOk()
        ->assertSee('Instagram');
});

test('a donor cannot record audience groups', function () {
    $church = ComicActors::church('Closed Chapel');
    $donor = User::factory()->create();

    $this->actingAs($donor)
        ->post(route('communication.audience.groups.store'), [
            'church_id' => $church->id,
            'name' => 'Youth',
        ])
        ->assertForbidden();
});
