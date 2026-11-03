<?php

use App\Geography\Models\Hub;
use App\Geography\Models\HubEvent;
use App\Models\Learning\Course;
use App\Models\ProgrammeEvent;
use App\Models\ProgrammeEventRegistration;
use App\Models\User;
use App\Notifications\Comic\EventNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Feature\Learning\LearningHttp;

uses(RefreshDatabase::class);

test('the public calendar lists a programme event once and a separate hub activity', function () {
    $hub = Hub::factory()->create();
    $course = Course::factory()->published()->create(['title' => 'Media Literacy']);
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('events.admin.store'), [
            'title' => 'Foundation workshop',
            'type' => 'workshop',
            'status' => 'published',
            'summary' => 'A workshop for church communicators.',
            'starts_at' => now()->startOfMonth()->addDays(2)->format('Y-m-d H:i:s'),
            'hub_id' => $hub->id,
            'course_id' => $course->id,
        ])
        ->assertRedirect(route('events.admin.index'));

    expect(HubEvent::query()->count())->toBe(1)
        ->and(ProgrammeEvent::query()->count())->toBe(1);

    HubEvent::query()->create([
        'hub_id' => $hub->id,
        'title' => 'Hub open afternoon',
        'starts_at' => now()->startOfMonth()->addDays(4),
        'location' => 'Nairobi',
    ]);

    $this->get(route('events.index'))
        ->assertOk()
        ->assertSee('Foundation workshop')
        ->assertSee('Hub open afternoon')
        ->assertSee('Media Literacy')
        ->assertSee($hub->name);

    $html = $this->get(route('events.index'))->getContent();
    expect(substr_count($html, 'Foundation workshop'))->toBe(1);
});

test('a signed-in person can register from the calendar and a guest cannot', function () {
    Notification::fake();
    $admin = User::factory()->admin()->create();
    $participant = LearningHttp::participant();

    $this->actingAs($admin)->post(route('events.admin.store'), [
        'title' => 'Assessment day',
        'type' => 'assessment_day',
        'status' => 'published',
        'starts_at' => now()->startOfMonth()->addDays(3)->format('Y-m-d H:i:s'),
    ])->assertRedirect();

    $event = ProgrammeEvent::query()->first();

    auth()->logout();
    $this->post(route('events.register', $event))->assertNotFound();

    $this->actingAs($participant)
        ->post(route('events.register', $event))
        ->assertRedirect();
    $this->actingAs($participant)
        ->post(route('events.register', $event))
        ->assertRedirect();

    expect(ProgrammeEventRegistration::query()->count())->toBe(1);
    Notification::assertSentTo($participant, EventNotification::class);

    $this->actingAs(User::factory()->sponsor()->create())
        ->get(route('events.admin.index'))
        ->assertNotFound();
});
