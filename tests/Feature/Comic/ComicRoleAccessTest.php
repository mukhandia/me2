<?php

use App\Comic\Access\ComicApplication;
use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicRole;
use App\Comic\Access\ComicRoleAssignment;
use App\Comic\Access\ComicScope;
use App\Comic\Access\ComicScopeLink;
use App\Enums\UserRole;
use App\Geography\Models\ChurchPlacement;
use App\Geography\Models\Region;
use App\Models\Church;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

function comicRoleUser(ComicRole $role, array $scope = [], ?UserRole $baseRole = null): User
{
    $user = User::factory()->role($baseRole ?? UserRole::PartnerOrganization)->create();

    ComicRoleAssignment::factory()->create([
        'user_id' => $user->id,
        'role' => $role,
        ...$scope,
    ]);

    return $user->fresh();
}

function comicChurch(string $name, ?int $regionId = null): Church
{
    $owner = User::factory()->church()->create();

    $church = Church::query()->create([
        'user_id' => $owner->id,
        'name' => $name,
        'location' => 'Nairobi',
        'status' => 'active',
    ]);

    if ($regionId !== null) {
        ComicScopeLink::factory()->create([
            'church_id' => $church->id,
            'region_id' => $regionId,
        ]);
    }

    return $church;
}

test('every comic role is allowed its permissions and denied the rest', function () {
    foreach (ComicRole::cases() as $role) {
        $user = comicRoleUser($role);
        $allowed = [];
        $denied = [];

        foreach (ComicPermission::names() as $permission) {
            if ($role->allows($permission)) {
                expect($user->can($permission))->toBeTrue("{$role->value} should allow {$permission}");
                $allowed[] = $permission;
            } else {
                expect($user->can($permission))->toBeFalse("{$role->value} should deny {$permission}");
                $denied[] = $permission;
            }
        }

        expect($allowed)->not->toBeEmpty();

        if ($role === ComicRole::SuperAdministrator) {
            expect($denied)->toBeEmpty();
        } else {
            expect($denied)->not->toBeEmpty();
        }
    }
});

test('guests hold only public visitor permissions', function () {
    expect(ComicRole::guestAllows(ComicPermission::PUBLIC_VIEW))->toBeTrue()
        ->and(ComicRole::guestAllows(ComicPermission::REGISTRATION_APPLY))->toBeTrue()
        ->and(ComicRole::guestAllows(ComicPermission::ASSESSMENTS_MANAGE))->toBeFalse();

    $this->get(route('comic.public'))
        ->assertOk()
        ->assertSee('Apply to join');

    $this->post(route('comic.join.store'), [
        'name' => 'Amina Visitor',
        'email' => 'amina@example.com',
        'church_name' => 'Hillside Chapel',
        'message' => 'We want a communication team.',
        'profession' => 'trainer',
        'expertise' => 'Workshop design',
        'experience' => 'Five years training church teams.',
        'country' => 'Kenya',
        'region' => 'Nairobi',
        'availability' => 'available',
        'support_areas' => ['training'],
        'privacy_consent' => '1',
        'data_processing_consent' => '1',
    ])->assertRedirect(route('comic.join'));

    expect(ComicApplication::query()->where('email', 'amina@example.com')->exists())->toBeTrue();

    $this->get(route('comic.workspace'))->assertNotFound();
    $this->get(route('comic.roles.index'))->assertNotFound();
    $this->get(route('comic.churches.index'))->assertNotFound();
});

test('a duplicate public application is rejected', function () {
    ComicApplication::factory()->create(['email' => 'amina@example.com']);

    $this->post(route('comic.join.store'), [
        'name' => 'Amina Visitor',
        'email' => 'amina@example.com',
        'church_name' => 'Hillside Chapel',
        'profession' => 'trainer',
        'expertise' => 'Workshop design',
        'experience' => 'Five years training church teams.',
        'country' => 'Kenya',
        'region' => 'Nairobi',
        'availability' => 'available',
        'support_areas' => ['training'],
        'privacy_consent' => '1',
        'data_processing_consent' => '1',
    ])->assertSessionHasErrors('email');
});

test('existing portal roles keep their homes and do not gain comic permissions', function () {
    $sponsor = User::factory()->sponsor()->create();
    $admin = User::factory()->admin()->create();

    expect($sponsor->can(ComicPermission::ASSESSMENTS_MANAGE))->toBeFalse()
        ->and($sponsor->homeRouteName())->toBe('portal.sponsor')
        ->and($admin->can(ComicPermission::ROLES_ASSIGN))->toBeTrue()
        ->and($admin->homeRouteName())->toBe('portal.admin');

    $this->actingAs($sponsor)->get(route('comic.roles.index'))->assertNotFound();
    $this->actingAs($sponsor)->get(route('comic.churches.index'))->assertNotFound();
    $this->actingAs($admin)->get(route('comic.roles.index'))->assertOk()->assertSee('Assign a role');
});

test('each comic role can open its workspace and is denied a foreign route', function (ComicRole $role, string $deniedRoute) {
    $user = comicRoleUser($role);

    $this->actingAs($user)
        ->get(route('comic.workspace'))
        ->assertOk()
        ->assertSee($role->label());

    $this->actingAs($user)
        ->get(route($deniedRoute))
        ->assertNotFound();
})->with([
    'super still cannot use the sponsor portal' => [ComicRole::SuperAdministrator, 'portal.sponsor'],
    'comic administrator' => [ComicRole::ComicAdministrator, 'portal.admin'],
    'regional coordinator' => [ComicRole::RegionalCoordinator, 'comic.roles.index'],
    'church administrator' => [ComicRole::ChurchAdministrator, 'comic.roles.index'],
    'communication team member' => [ComicRole::CommunicationTeamMember, 'comic.churches.index'],
    'trainer' => [ComicRole::Trainer, 'comic.roles.index'],
    'mentor' => [ComicRole::MentorConsultant, 'comic.roles.index'],
    'participant' => [ComicRole::Participant, 'comic.churches.index'],
    'public visitor' => [ComicRole::PublicVisitor, 'comic.churches.index'],
]);

test('comic administrators can assign scoped roles and cannot assign super administrator', function () {
    $admin = comicRoleUser(ComicRole::ComicAdministrator);
    $church = comicChurch('Alpha Chapel', 101);
    $member = User::factory()->church()->create();

    $this->actingAs($admin)->post(route('comic.roles.store'), [
        'user_id' => $member->id,
        'role' => ComicRole::ChurchAdministrator->value,
        'church_id' => $church->id,
        'region_id' => '',
        'hub_id' => '',
    ])->assertRedirect(route('comic.roles.index'));

    $member = $member->fresh();

    expect($member->can(ComicPermission::DASHBOARDS_CHURCH))->toBeTrue()
        ->and($member->can(ComicPermission::ROLES_ASSIGN))->toBeFalse()
        ->and($member->can('comic.scope.church', $church))->toBeTrue();

    $this->actingAs($admin)->post(route('comic.roles.store'), [
        'user_id' => $member->id,
        'role' => ComicRole::SuperAdministrator->value,
    ])->assertForbidden();

    $this->actingAs($admin)
        ->delete(route('comic.roles.destroy', ComicRoleAssignment::query()->where('user_id', $member->id)->where('role', ComicRole::ChurchAdministrator)->first()))
        ->assertRedirect(route('comic.roles.index'));

    expect($member->fresh()->can(ComicPermission::DASHBOARDS_CHURCH))->toBeFalse();
});

test('super administrators can assign another super administrator', function () {
    $super = comicRoleUser(ComicRole::SuperAdministrator);
    $target = User::factory()->create();

    $this->actingAs($super)->post(route('comic.roles.store'), [
        'user_id' => $target->id,
        'role' => ComicRole::SuperAdministrator->value,
    ])->assertRedirect(route('comic.roles.index'));

    expect($target->fresh()->can(ComicPermission::PLATFORM_MANAGE))->toBeTrue();
});

test('a comic role sends the user to the comic workspace after sign in', function () {
    $user = comicRoleUser(ComicRole::Trainer, baseRole: UserRole::PartnerOrganization);
    $user->update(['password' => 'password']);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('comic.workspace'));
});

test('regional coordinators see only churches linked to their region', function () {
    $alpha = comicChurch('Alpha Chapel', 101);
    $beta = comicChurch('Beta Chapel', 202);
    $coordinator = comicRoleUser(ComicRole::RegionalCoordinator, ['region_id' => 101]);
    $unscoped = comicRoleUser(ComicRole::ComicAdministrator);

    $this->actingAs($coordinator)
        ->get(route('comic.churches.index'))
        ->assertOk()
        ->assertSee('Alpha Chapel')
        ->assertDontSee('Beta Chapel');

    $this->actingAs($unscoped)
        ->get(route('comic.churches.index'))
        ->assertOk()
        ->assertSee('Alpha Chapel')
        ->assertSee('Beta Chapel');

    expect(app(ComicScope::class)->allowsRegion($coordinator, 101))->toBeTrue()
        ->and(app(ComicScope::class)->allowsRegion($coordinator, 202))->toBeFalse()
        ->and($coordinator->can('comic.scope.church', $alpha))->toBeTrue()
        ->and($coordinator->can('comic.scope.church', $beta))->toBeFalse();

    $visible = app(ComicScope::class)->apply(ComicScopeLink::query(), $coordinator)->pluck('church_id')->all();

    expect($visible)->toContain($alpha->id)->not->toContain($beta->id);
});

test('church administrators see only their own church', function () {
    $own = comicChurch('Own Chapel');
    comicChurch('Other Chapel', 202);
    $administrator = comicRoleUser(ComicRole::ChurchAdministrator, ['church_id' => $own->id], UserRole::Church);

    $this->actingAs($administrator)
        ->get(route('comic.churches.index'))
        ->assertOk()
        ->assertSee('Own Chapel')
        ->assertDontSee('Other Chapel');
});

test('a coordinator with no region or church sees an empty directory', function () {
    comicChurch('Hidden Chapel', 101);
    $coordinator = comicRoleUser(ComicRole::RegionalCoordinator);

    $this->actingAs($coordinator)
        ->get(route('comic.churches.index'))
        ->assertOk()
        ->assertSee('No churches are available')
        ->assertDontSee('Hidden Chapel');
});

test('regional coordinators see churches placed by the geography module', function () {
    $region = Region::factory()->create();
    $other = Region::factory()->create(['country_id' => $region->country_id]);
    $inside = comicChurch('Placed Chapel');
    $outside = comicChurch('Far Chapel');

    ChurchPlacement::query()->create([
        'church_id' => $inside->id,
        'country_id' => $region->country_id,
        'region_id' => $region->id,
    ]);
    ChurchPlacement::query()->create([
        'church_id' => $outside->id,
        'country_id' => $other->country_id,
        'region_id' => $other->id,
    ]);

    $coordinator = comicRoleUser(ComicRole::RegionalCoordinator, ['region_id' => $region->id]);

    $this->actingAs($coordinator)
        ->get(route('comic.churches.index'))
        ->assertOk()
        ->assertSee('Placed Chapel')
        ->assertDontSee('Far Chapel');
});

test('regional scope uses churches.region_id when that column exists', function () {
    Schema::table('churches', function (Blueprint $table) {
        $table->unsignedBigInteger('region_id')->nullable()->index();
    });

    $inside = comicChurch('Inside Parish');
    $inside->forceFill(['region_id' => 15])->save();
    $outside = comicChurch('Outside Parish');
    $outside->forceFill(['region_id' => 16])->save();

    $coordinator = comicRoleUser(ComicRole::RegionalCoordinator, ['region_id' => 15]);

    $names = app(ComicScope::class)->churches($coordinator)->pluck('name')->all();

    expect($names)->toContain('Inside Parish')->not->toContain('Outside Parish')
        ->and(app(ComicScope::class)->allowsChurch($coordinator, $inside->id))->toBeTrue()
        ->and(app(ComicScope::class)->allowsChurch($coordinator, $outside->id))->toBeFalse();
});
