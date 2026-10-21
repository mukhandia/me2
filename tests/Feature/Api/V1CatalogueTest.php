<?php

use App\Comic\Access\ComicRole;
use App\Enums\Learning\CourseStatus;
use App\Enums\UserRole;
use App\Geography\Models\Hub;
use App\Geography\Models\HubEvent;
use App\Models\ComicAssessment;
use App\Models\Learning\Course;
use App\Resources\Models\LibraryResource;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\ComicActors;

uses(RefreshDatabase::class);

test('catalogue routes require a sanctum token', function () {
    $this->getJson('/api/v1/churches')->assertUnauthorized();
    $this->getJson('/api/v1/assessments')->assertUnauthorized();
    $this->getJson('/api/v1/reports')->assertUnauthorized();
    $this->getJson('/api/v1/courses')->assertUnauthorized();
    $this->getJson('/api/v1/resources')->assertUnauthorized();
    $this->getJson('/api/v1/events')->assertUnauthorized();
});

test('a comic administrator can read the versioned catalogue', function () {
    $admin = ComicActors::role(ComicRole::ComicAdministrator);
    $church = ComicActors::church('API Chapel');
    $church->forceFill([
        'email' => 'secret@api.test',
        'phone' => '0711111111',
        'notes' => 'private note',
        'contact_person' => 'Ada',
    ])->save();

    ComicAssessment::query()->create([
        'church_id' => $church->id,
        'user_id' => $admin->id,
        'status' => 'completed',
        'overall_score' => 4,
        'report' => ['summary' => 'Steady progress'],
        'completed_at' => now(),
    ]);

    Course::factory()->create([
        'title' => 'Welcome course',
        'status' => CourseStatus::Published,
        'published_at' => now(),
        'church_id' => null,
    ]);

    LibraryResource::factory()->create([
        'title' => 'Open guide',
        'is_published' => true,
        'access_mode' => 'open',
    ]);

    $hub = Hub::factory()->create();
    HubEvent::query()->create([
        'hub_id' => $hub->id,
        'title' => 'Hub gathering',
        'starts_at' => now()->addDay(),
        'location' => 'Hall',
    ]);

    $token = $admin->createToken('catalogue')->plainTextToken;

    $this->withToken($token)->getJson('/api/v1/churches')
        ->assertOk()
        ->assertJsonFragment(['name' => 'API Chapel'])
        ->assertJsonMissing(['email' => 'secret@api.test'])
        ->assertJsonMissing(['phone' => '0711111111'])
        ->assertJsonMissing(['notes' => 'private note']);

    $this->withToken($token)->getJson('/api/v1/assessments')
        ->assertOk()
        ->assertJsonFragment(['church_id' => $church->id, 'overall_score' => '4.00']);

    $this->withToken($token)->getJson('/api/v1/reports')
        ->assertOk()
        ->assertJsonFragment(['summary' => 'Steady progress']);

    $this->withToken($token)->getJson('/api/v1/courses')
        ->assertOk()
        ->assertJsonFragment(['title' => 'Welcome course']);

    $this->withToken($token)->getJson('/api/v1/resources')
        ->assertOk()
        ->assertJsonFragment(['title' => 'Open guide']);

    $this->withToken($token)->getJson('/api/v1/events')
        ->assertOk()
        ->assertJsonFragment(['title' => 'Hub gathering']);
});

test('a church administrator sees only their church and cannot list hub events', function () {
    $mine = ComicActors::church('Scoped Chapel');
    $mine->forceFill(['email' => 'office@scoped.test'])->save();
    $other = ComicActors::church('Elsewhere Chapel');
    $administrator = ComicActors::role(ComicRole::ChurchAdministrator, ['church_id' => $mine->id], UserRole::Church);
    $token = $administrator->createToken('church')->plainTextToken;

    ComicAssessment::query()->create([
        'church_id' => $mine->id,
        'user_id' => $administrator->id,
        'status' => 'completed',
        'overall_score' => 2,
        'report' => ['summary' => 'Our report'],
        'completed_at' => now(),
    ]);
    ComicAssessment::query()->create([
        'church_id' => $other->id,
        'user_id' => $administrator->id,
        'status' => 'completed',
        'overall_score' => 5,
        'report' => ['summary' => 'Their report'],
        'completed_at' => now(),
    ]);

    $this->withToken($token)->getJson('/api/v1/churches')
        ->assertOk()
        ->assertJsonFragment(['name' => 'Scoped Chapel'])
        ->assertJsonMissing(['name' => 'Elsewhere Chapel'])
        ->assertJsonMissing(['email' => 'office@scoped.test']);

    $this->withToken($token)->getJson('/api/v1/assessments')
        ->assertOk()
        ->assertJsonFragment(['church_id' => $mine->id])
        ->assertJsonMissing(['church_id' => $other->id]);

    $reports = $this->withToken($token)->getJson('/api/v1/reports')->assertOk()->json('data');

    expect(collect($reports)->pluck('church_id')->all())->toBe([$mine->id]);

    $this->withToken($token)->getJson('/api/v1/events')->assertForbidden();
});
