<?php

use App\Comic\Access\ComicRole;
use App\Enums\Events\ProgrammeEventType;
use App\Geography\Models\Hub;
use App\Geography\Models\HubEvent;
use App\Mentorship\Models\ExpertProfile;
use App\Mentorship\Models\MentorshipSession;
use App\Mentorship\Models\SupportRequest;
use App\Models\ProgrammeEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\ComicActors;

uses(RefreshDatabase::class);

test('calendar filters split platform church region training and mentorship', function () {
    $church = ComicActors::church('Grace Chapel');
    $admin = ComicActors::role(ComicRole::ChurchAdministrator, ['church_id' => $church->id]);
    $member = ComicActors::role(ComicRole::Participant, ['church_id' => $church->id]);
    $comms = ComicActors::role(ComicRole::CommunicationTeamMember, ['church_id' => $church->id]);
    $outsider = User::factory()->sponsor()->create();
    $starts = now()->startOfMonth()->addDays(2)->format('Y-m-d H:i:s');

    $this->actingAs($admin)->post(route('events.church.store'), [
        'title' => 'Members prayer breakfast',
        'type' => ProgrammeEventType::Workshop->value,
        'starts_at' => $starts,
        'is_public' => '0',
    ])->assertRedirect(route('events.index', ['filter' => 'church']));

    $this->actingAs($comms)->post(route('events.church.store'), [
        'title' => 'Open choir afternoon',
        'type' => ProgrammeEventType::Workshop->value,
        'starts_at' => $starts,
        'is_public' => '1',
    ])->assertRedirect();

    expect(ProgrammeEvent::query()->where('title', 'Members prayer breakfast')->value('church_id'))->toBe($church->id)
        ->and(ProgrammeEvent::query()->where('title', 'Open choir afternoon')->first()->is_public)->toBeTrue();

    ProgrammeEvent::query()->create([
        'title' => 'ME2 assembly',
        'slug' => 'me2-assembly',
        'type' => ProgrammeEventType::Conference,
        'layer' => 'me2',
        'status' => 'published',
        'starts_at' => $starts,
        'is_public' => true,
    ]);
    ProgrammeEvent::query()->create([
        'title' => 'Foundation intensive',
        'slug' => 'foundation-intensive',
        'type' => ProgrammeEventType::Training,
        'layer' => 'training',
        'status' => 'published',
        'starts_at' => $starts,
        'is_public' => true,
    ]);

    $hub = Hub::factory()->create();
    $elsewhere = Hub::factory()->create();
    HubEvent::query()->create([
        'hub_id' => $hub->id,
        'title' => 'Regional clinic',
        'starts_at' => $starts,
    ]);
    HubEvent::query()->create([
        'hub_id' => $elsewhere->id,
        'title' => 'Coastal clinic',
        'starts_at' => $starts,
    ]);
    $coordinator = ComicActors::role(ComicRole::RegionalCoordinator, ['region_id' => $hub->region_id]);

    auth()->logout();

    $this->get(route('events.index'))
        ->assertOk()
        ->assertSee('ME2')
        ->assertSee('CoMiC')
        ->assertSee('Open choir afternoon')
        ->assertSee('Download iCal')
        ->assertDontSee('My Church')
        ->assertDontSee('My Region')
        ->assertDontSee('Members prayer breakfast');

    $this->get(route('events.index', ['filter' => 'church']))->assertNotFound();
    $this->get(route('events.index', ['filter' => 'me2']))
        ->assertOk()
        ->assertSee('ME2 assembly')
        ->assertDontSee('Open choir afternoon')
        ->assertDontSee('Foundation intensive');
    $this->get(route('events.index', ['filter' => 'training']))
        ->assertOk()
        ->assertSee('Foundation intensive')
        ->assertDontSee('ME2 assembly');
    $this->get(route('events.index', ['filter' => 'events']))
        ->assertOk()
        ->assertSee('Open choir afternoon')
        ->assertDontSee('Foundation intensive');
    $this->get(route('events.index', ['view' => 'month']))
        ->assertOk()
        ->assertSee('Monday')
        ->assertSee('Open choir afternoon');

    $this->get(route('events.export', ['filter' => 'all', 'month' => now()->format('Y-m')]))
        ->assertOk()
        ->assertHeader('content-type', 'text/calendar; charset=utf-8')
        ->assertSee('BEGIN:VCALENDAR', false)
        ->assertSee('SUMMARY:Open choir afternoon', false)
        ->assertDontSee('Members prayer breakfast')
        ->assertDontSee('Quiet mentor hour');

    $this->actingAs($member)
        ->get(route('events.index', ['filter' => 'church']))
        ->assertOk()
        ->assertSee('My Church')
        ->assertSee('Members prayer breakfast')
        ->assertDontSee('ME2 assembly');

    $this->actingAs($outsider)
        ->get(route('events.show', ProgrammeEvent::query()->where('title', 'Members prayer breakfast')->first()))
        ->assertNotFound();

    $this->actingAs($member)
        ->get(route('events.show', ProgrammeEvent::query()->where('title', 'Members prayer breakfast')->first()))
        ->assertOk();

    $this->actingAs($outsider)->post(route('events.church.store'), [
        'title' => 'Should fail',
        'type' => ProgrammeEventType::Workshop->value,
        'starts_at' => $starts,
        'is_public' => '0',
    ])->assertNotFound();

    $this->actingAs($coordinator)
        ->get(route('events.index', ['filter' => 'region']))
        ->assertOk()
        ->assertSee('My Region')
        ->assertSee('Regional clinic')
        ->assertDontSee('Coastal clinic');
});

test('mentorship sessions stay with the people involved', function () {
    $church = ComicActors::church('Hope Church');
    $requester = $church->user;
    $mentor = User::factory()->create();
    $profile = ExpertProfile::factory()->create([
        'user_id' => $mentor->id,
        'support_capacity' => 'mentor_consultant',
        'is_approved' => true,
    ]);
    $stranger = User::factory()->create();
    $starts = now()->startOfMonth()->addDays(3)->format('Y-m-d H:i:s');

    $support = SupportRequest::query()->create([
        'church_id' => $church->id,
        'user_id' => $requester->id,
        'area' => 'digital_media',
        'status' => 'assigned',
        'assigned_expert_profile_id' => $profile->id,
    ]);

    $this->actingAs($requester)->post(route('mentorship.requests.sessions.store', $support), [
        'title' => 'Quiet mentor hour',
        'starts_at' => $starts,
        'notes' => 'Bring the draft calendar.',
    ])->assertRedirect();

    expect(MentorshipSession::query()->count())->toBe(1);

    auth()->logout();
    $this->get(route('events.index'))->assertDontSee('Quiet mentor hour');
    $this->get(route('events.export', ['filter' => 'mentorship', 'month' => now()->format('Y-m')]))
        ->assertOk()
        ->assertDontSee('Quiet mentor hour');

    $this->actingAs($stranger)->get(route('events.index', ['filter' => 'mentorship']))->assertDontSee('Quiet mentor hour');
    $this->actingAs($stranger)->get(route('events.mentorship', MentorshipSession::query()->first()))->assertNotFound();

    $this->actingAs($requester)
        ->get(route('events.index', ['filter' => 'mentorship']))
        ->assertOk()
        ->assertSee('Quiet mentor hour');

    $this->actingAs($mentor)
        ->get(route('events.export', ['filter' => 'all', 'month' => now()->format('Y-m')]))
        ->assertOk()
        ->assertSee('SUMMARY:Quiet mentor hour', false);

    $this->actingAs($mentor)
        ->get(route('events.index', ['filter' => 'events']))
        ->assertDontSee('Quiet mentor hour');
});
