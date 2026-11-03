<?php

use App\Comic\Access\ComicRole;
use App\Comic\Access\ComicRoleAssignment;
use App\Enums\UserRole;
use App\Models\Church;
use App\Models\User;
use App\Support\Comic\ComicNavigation;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('church dashboard home shows unified hub links and required KPI labels', function () {
    $user = User::factory()->church()->create([
        'name' => 'Hub Contact',
        'email' => 'hub.church@example.com',
    ]);

    Church::factory()->create([
        'user_id' => $user->id,
        'name' => 'Unified Chapel',
        'email' => 'hub.church@example.com',
        'contact_person' => 'Hub Contact',
    ]);

    $response = $this->actingAs($user)
        ->get(route('portal.church'))
        ->assertOk()
        ->assertSee('Church Dashboard', false)
        ->assertSee('Training Progress', false)
        ->assertSee('Intervention progress', false)
        ->assertSee('Current Level', false)
        ->assertSee('Team Capacity', false)
        ->assertSee('Recommended actions', false)
        ->assertSee('Communication Performance', false)
        ->assertSee(route('portal.church.assessments.index', absolute: false), false)
        ->assertSee(route('portal.church.interventions.index', absolute: false), false)
        ->assertSee(route('portal.church.journey', absolute: false), false)
        ->assertSee(route('portal.church.infrastructure', absolute: false), false)
        ->assertSee(route('portal.church.team.index', absolute: false), false)
        ->assertSee(route('portal.church.technology', absolute: false), false)
        ->assertSee(route('portal.church.passport', absolute: false), false)
        ->assertSee(route('learning.catalogue', absolute: false), false)
        ->assertSee(route('learning.certificates.index', absolute: false), false)
        ->assertSee(route('resources.index', absolute: false), false)
        ->assertSee(route('toolkit.index', absolute: false), false)
        ->assertSee(route('mentorship.index', absolute: false), false)
        ->assertSee(route('hubs.index', absolute: false), false);

    expect($response->getContent())
        ->toContain(__('Training'))
        ->toContain(__('Certification'))
        ->toContain(__('Resource Library'))
        ->toContain(__('Communication toolkit'))
        ->toContain(__('Expert support'))
        ->toContain(__('Regional Learning hubs'));
});

test('church navigation exposes programme modules for church accounts', function () {
    $user = User::factory()->church()->create();

    $this->actingAs($user);

    $groups = ComicNavigation::church('home', $user);
    $labels = collect($groups)->flatMap(fn (array $group) => collect($group['items'])->pluck('label'))->all();

    expect($labels)->toContain(__('Home'))
        ->toContain(__('Assessment'))
        ->toContain(__('Training'))
        ->toContain(__('Certification'))
        ->toContain(__('Resource Library'))
        ->toContain(__('Communication toolkit'))
        ->toContain(__('Expert support'))
        ->toContain(__('Regional Learning hubs'));

    $links = collect(ComicNavigation::churchHubLinks($user))->pluck('href')->all();

    expect($links)->toContain(route('learning.catalogue'))
        ->toContain(route('resources.index'))
        ->toContain(route('toolkit.index'))
        ->toContain(route('mentorship.index'))
        ->toContain(route('hubs.index'));
});

test('church users keep Church Dashboard nav on shared programme modules', function () {
    $user = User::factory()->church()->create([
        'name' => 'Nav Chapel Contact',
        'email' => 'nav.chapel@example.com',
    ]);

    Church::factory()->create([
        'user_id' => $user->id,
        'name' => 'Nav Chapel',
        'email' => 'nav.chapel@example.com',
        'contact_person' => 'Nav Chapel Contact',
    ]);

    $this->withoutVite();

    $churchNavMarkers = [
        'Church Dashboard',
        __('Assessment'),
        __('Resource Library'),
        route('portal.church', absolute: false),
        route('portal.church.assessments.index', absolute: false),
    ];

    foreach ([
        route('resources.index'),
        route('toolkit.index'),
        route('mentorship.index'),
        route('hubs.index'),
        route('learning.catalogue'),
    ] as $url) {
        $response = $this->actingAs($user)->get($url)->assertOk();

        foreach ($churchNavMarkers as $marker) {
            $response->assertSee($marker, false);
        }

        $response->assertDontSee('CoMiC structure', false);
    }
});

test('church learners keep Church Dashboard nav on certificates', function () {
    $user = User::factory()->church()->create();

    ComicRoleAssignment::factory()->role(ComicRole::Participant)->create([
        'user_id' => $user->id,
    ]);

    $this->withoutVite();

    $this->actingAs($user->fresh())
        ->get(route('learning.certificates.index'))
        ->assertOk()
        ->assertSee('Church Dashboard', false)
        ->assertSee(__('Assessment'), false)
        ->assertSee(__('Certification'), false)
        ->assertDontSee('CoMiC structure', false);
});

test('non-church admins still see standalone structure navigation on resources', function () {
    $admin = User::factory()->admin()->create();

    $this->withoutVite();

    $this->actingAs($admin)
        ->get(route('resources.index'))
        ->assertOk()
        ->assertSee('CoMiC structure', false)
        ->assertSee('Resource library', false)
        ->assertDontSee('Church Dashboard', false);
});

test('church administrator also gets communication modules and full metrics in the hub', function () {
    $administrator = User::factory()->church()->create([
        'name' => 'Admin Chapel Contact',
        'email' => 'admin.chapel@example.com',
    ]);

    $church = Church::factory()->create([
        'user_id' => $administrator->id,
        'name' => 'Admin Chapel',
        'email' => 'admin.chapel@example.com',
        'contact_person' => 'Admin Chapel Contact',
    ]);

    ComicRoleAssignment::factory()->create([
        'user_id' => $administrator->id,
        'role' => ComicRole::ChurchAdministrator,
        'church_id' => $church->id,
    ]);

    $administrator = $administrator->fresh();

    $this->actingAs($administrator);

    $links = collect(ComicNavigation::churchHubLinks($administrator))->keyBy('key');

    expect($links->has('projects'))->toBeTrue()
        ->and($links->has('content'))->toBeTrue()
        ->and($links->has('metrics'))->toBeTrue()
        ->and($links['projects']['href'])->toBe(route('communication.projects.index'))
        ->and($links['content']['href'])->toBe(route('communication.content.index'))
        ->and($links['metrics']['href'])->toBe(route('comic.church.dashboard'));

    $this->actingAs($administrator)
        ->get(route('portal.church'))
        ->assertOk()
        ->assertSee(route('communication.projects.index', absolute: false), false)
        ->assertSee(route('communication.content.index', absolute: false), false)
        ->assertSee(route('comic.church.dashboard', absolute: false), false)
        ->assertSee('Training Progress', false)
        ->assertSee('Current Level', false);
});
