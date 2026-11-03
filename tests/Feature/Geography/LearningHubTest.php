<?php

use App\Geography\Models\Country;
use App\Geography\Models\Hub;
use App\Geography\Models\Region;
use App\Models\Church;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test('a hub records coordinator churches trainers programmes calendar events and reports', function () {
    $admin = User::factory()->admin()->create();
    $trainer = User::factory()->caseWorker()->create(['name' => 'Amina Trainer']);
    $churchUser = User::factory()->church()->create();
    $church = Church::query()->create([
        'user_id' => $churchUser->id,
        'name' => 'Lakeside Chapel',
        'status' => 'active',
    ]);

    $country = Country::factory()->create(['name' => 'Kenya', 'iso_code' => 'KE']);
    $region = Region::factory()->create(['country_id' => $country->id, 'name' => 'Nyanza']);

    $this->actingAs($admin)
        ->post(route('hubs.store'), [
            'country_id' => $country->id,
            'region_id' => $region->id,
            'coordinator_user_id' => $admin->id,
            'name' => 'Nyanza Learning Hub',
            'description' => 'Training for church communication teams.',
        ])
        ->assertRedirect();

    $hub = Hub::query()->where('slug', 'nyanza-learning-hub')->first();
    expect($hub)->not->toBeNull()
        ->and($hub->coordinator->is($admin))->toBeTrue()
        ->and($hub->region->name)->toBe('Nyanza');

    $this->actingAs($admin)
        ->post(route('hubs.churches.store', $hub), ['church_id' => $church->id])
        ->assertRedirect();

    $this->actingAs($admin)
        ->post(route('hubs.trainers.store', $hub), ['user_id' => $trainer->id])
        ->assertRedirect();

    $this->actingAs($admin)
        ->post(route('hubs.programmes.store', $hub), [
            'title' => 'Storytelling for churches',
            'status' => 'upcoming',
            'starts_on' => '2026-11-02',
            'description' => 'A three-day communication intensive.',
        ])
        ->assertRedirect();

    $programmeId = $hub->programmes()->where('title', 'Storytelling for churches')->value('id');

    $this->actingAs($admin)
        ->post(route('hubs.calendar.store', $hub), [
            'title' => 'Opening session',
            'hub_programme_id' => $programmeId,
            'starts_at' => '2026-11-02 09:00:00',
            'location' => 'Kisumu',
        ])
        ->assertRedirect();

    $this->actingAs($admin)
        ->post(route('hubs.events.store', $hub), [
            'title' => 'Community media fair',
            'starts_at' => '2026-11-20 10:00:00',
            'location' => 'Kisumu',
        ])
        ->assertRedirect();

    $this->actingAs($admin)
        ->post(route('hubs.reports.store', $hub), [
            'title' => 'Quarterly hub report',
            'period' => '2026-Q4',
            'body' => 'Churches completed the first storytelling module.',
        ])
        ->assertRedirect();

    $this->actingAs($admin)
        ->get(route('hubs.show', $hub))
        ->assertOk()
        ->assertSee('Nyanza Learning Hub')
        ->assertSee('Nyanza')
        ->assertSee($admin->name)
        ->assertSee('Lakeside Chapel')
        ->assertSee('Amina Trainer')
        ->assertSee('Storytelling for churches')
        ->assertSee('Opening session')
        ->assertSee('Community media fair')
        ->assertSee('Quarterly hub report')
        ->assertSee('Projects linked with this hub');

    expect($hub->churches()->count())->toBe(1)
        ->and($hub->trainers()->count())->toBe(1)
        ->and($hub->upcomingProgrammes()->count())->toBe(1)
        ->and($hub->calendarEntries()->count())->toBe(1)
        ->and($hub->events()->count())->toBe(1)
        ->and($hub->reports()->count())->toBe(1)
        ->and($hub->linkedCommunicationProjects())->toHaveCount(0);
});

test('a participating church can open its hub and other churches cannot', function () {
    $country = Country::factory()->create();
    $region = Region::factory()->create(['country_id' => $country->id]);
    $hub = Hub::factory()->forRegion($region)->create(['name' => 'Closed Hub', 'slug' => 'closed-hub']);
    $otherHub = Hub::factory()->forRegion($region)->create(['name' => 'Other Hub', 'slug' => 'other-hub']);

    $member = User::factory()->church()->create();
    $church = Church::query()->create([
        'user_id' => $member->id,
        'name' => 'Member Church',
        'status' => 'active',
    ]);
    $hub->churches()->attach($church->id);

    $outsider = User::factory()->church()->create();
    Church::query()->create([
        'user_id' => $outsider->id,
        'name' => 'Outside Church',
        'status' => 'active',
    ]);

    $this->actingAs($member)
        ->get(route('hubs.index'))
        ->assertOk()
        ->assertSee('Closed Hub')
        ->assertDontSee('Other Hub');

    $this->actingAs($member)
        ->get(route('hubs.show', $hub))
        ->assertOk()
        ->assertSee('Member Church')
        ->assertDontSee('Add a hub');

    $this->actingAs($outsider)
        ->get(route('hubs.show', $hub))
        ->assertNotFound();

    $this->actingAs($outsider)
        ->get(route('hubs.show', $otherHub))
        ->assertNotFound();
});

test('guests cannot open learning hubs', function () {
    $this->get(route('hubs.index'))->assertNotFound();
});
