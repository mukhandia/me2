<?php

use App\Comic\Access\ComicRole;
use App\Comic\Access\ComicRoleAssignment;
use App\Enums\UserRole;
use App\Models\Church;
use App\Models\User;
use App\Support\Comic\ComicNavigation;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('church accounts can open the certifications page from the Church Dashboard', function () {
    $user = User::factory()->church()->create();
    Church::factory()->create([
        'user_id' => $user->id,
        'email' => $user->email,
        'contact_person' => $user->name,
        'name' => 'Cert Chapel',
    ]);

    $this->withoutVite();

    $this->actingAs($user)
        ->get(route('learning.certificates.index'))
        ->assertOk()
        ->assertSee(__('Certificates'), false)
        ->assertSee('Church Dashboard', false)
        ->assertSee(__('Certification'), false);
});

test('church administrators can open certifications without a participant role', function () {
    $user = User::factory()->church()->create();
    $church = Church::factory()->create([
        'user_id' => $user->id,
        'email' => $user->email,
        'contact_person' => $user->name,
        'name' => 'Admin Cert Chapel',
    ]);
    ComicRoleAssignment::factory()->create([
        'user_id' => $user->id,
        'role' => ComicRole::ChurchAdministrator,
        'church_id' => $church->id,
    ]);

    $this->withoutVite();

    $this->actingAs($user->fresh())
        ->get(route('learning.certificates.index'))
        ->assertOk();
});

test('church users can open CoMiC profile when a church record exists', function () {
    $user = User::factory()->church()->create([
        'name' => 'Profile Contact',
        'email' => 'profile.church@example.com',
    ]);
    Church::factory()->create([
        'user_id' => $user->id,
        'name' => 'Profile Chapel',
        'email' => 'profile.church@example.com',
        'contact_person' => 'Profile Contact',
    ]);

    $this->withoutVite();

    $this->actingAs($user)
        ->get(route('portal.church.profile'))
        ->assertOk()
        ->assertSee('Profile Chapel', false)
        ->assertSee('Church CoMiC Profile', false);
});

test('church users without a church record are redirected from CoMiC profile instead of 404', function () {
    $user = User::factory()->church()->create();

    $this->actingAs($user)
        ->get(route('portal.church.profile'))
        ->assertRedirect(route('portal.church'));
});

test('comic admin Home nav points at the CoMiC administrator dashboard not portal.admin', function () {
    $admin = User::factory()->role(UserRole::PartnerOrganization)->create();
    ComicRoleAssignment::factory()->create([
        'user_id' => $admin->id,
        'role' => ComicRole::ComicAdministrator,
    ]);
    $admin = $admin->fresh();

    $this->actingAs($admin);

    $groups = collect(ComicNavigation::admin('home'));
    $items = $groups->flatMap(fn (array $group) => $group['items'])->keyBy('label');

    expect($groups->pluck('label')->all())->toBe([__('Oversight'), __('Tools')])
        ->and($items->get(__('Home'))['href'])->toBe(route('comic.admin.dashboard'))
        ->and($items->get(__('Assessments'))['href'])->toBe(route('portal.admin.comic.assessments.index'))
        ->and($items->get(__('Assessment settings'))['href'])->toBe(route('portal.admin.comic.framework'))
        ->and($items->get(__('Training'))['href'])->toBe(route('learning.admin.courses.index'))
        ->and($items->has('Dashboard'))->toBeFalse()
        ->and($items->has(__('CoMiC assessment')))->toBeFalse();

    // Oversight destinations come before Tools (Training / Assessment settings).
    $labels = $items->keys()->values()->all();
    expect(array_search(__('Churches'), $labels, true))
        ->toBeLessThan(array_search(__('Training'), $labels, true))
        ->and(array_search(__('Assessments'), $labels, true))
        ->toBeLessThan(array_search(__('Assessment settings'), $labels, true));

    $this->withoutVite();

    $this->actingAs($admin)
        ->get(route('comic.admin.dashboard'))
        ->assertOk()
        ->assertSee(__('Church assessments'), false)
        ->assertDontSee(__('Start assessment'), false);

    $this->actingAs($admin)
        ->get(route('portal.admin.comic.assessments.index'))
        ->assertOk()
        ->assertSee(__('Church assessments'), false)
        ->assertDontSee(__('Start assessment'), false);

    $this->actingAs($admin)
        ->get(route('learning.admin.courses.index'))
        ->assertOk()
        ->assertSee(__('Courses'), false);

    $this->actingAs($admin)
        ->get(route('portal.admin'))
        ->assertNotFound();
});

test('me2 foundation admins still open the foundation home dashboard', function () {
    $admin = User::factory()->admin()->create();

    $this->withoutVite();

    $this->actingAs($admin)
        ->get(route('portal.admin'))
        ->assertOk()
        ->assertSee('Foundation overview', false);

    $this->actingAs($admin)
        ->get(route('learning.admin.courses.index'))
        ->assertOk();
});
