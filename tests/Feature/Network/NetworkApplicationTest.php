<?php

use App\Comic\Access\ComicApplication;
use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicRole;
use App\Comic\Access\ComicRoleAssignment;
use App\Enums\UserRole;
use App\Geography\Models\Country;
use App\Geography\Models\Region;
use App\Mentorship\Models\ExpertProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

function networkApplication(array $overrides = []): array
{
    return array_merge([
        'name' => 'Amina Visitor',
        'email' => 'amina.network@example.com',
        'profession' => 'digital_media_expert',
        'expertise' => 'Short-form video and church social channels',
        'experience' => 'Led a volunteer media team for four years.',
        'country' => 'Kenya',
        'county' => 'Nairobi',
        'region' => 'Nairobi',
        'availability' => 'limited',
        'support_areas' => ['digital_media', 'content_production'],
        'church_name' => 'Hillside Chapel',
    ], $overrides);
}

test('the network form lists the profession types and geography selects', function () {
    $country = Country::factory()->create(['name' => 'Kenya']);
    $region = Region::factory()->create(['country_id' => $country->id, 'name' => 'Nairobi']);

    $this->get(route('comic.join'))
        ->assertOk()
        ->assertSee(__('Join the CoMiC Network'), false)
        ->assertSee('Communication professional', false)
        ->assertSee('AI specialist', false)
        ->assertSee('data-geo="country"', false)
        ->assertSee('Kenya', false)
        ->assertSee('Nairobi', false);

    expect($region->name)->toBe('Nairobi');
});

test('a guest application stores location and support areas', function () {
    $country = Country::factory()->create(['name' => 'Kenya']);
    $region = Region::factory()->create(['country_id' => $country->id, 'name' => 'Nairobi']);

    $this->post(route('comic.join.store'), [
        ...networkApplication(),
        'privacy_consent' => '1',
        'data_processing_consent' => '1',
    ])
        ->assertRedirect(route('comic.join'));

    $application = ComicApplication::query()->where('email', 'amina.network@example.com')->first();

    expect($application)->not->toBeNull()
        ->and($application->profession->value)->toBe('digital_media_expert')
        ->and($application->region_id)->toBe($region->id)
        ->and($application->support_areas)->toBe(['digital_media', 'content_production'])
        ->and($application->status)->toBe('pending');
});

test('approval creates an active expert profile and rejection does not', function () {
    $admin = User::factory()->admin()->create();
    $application = ComicApplication::factory()->create(networkApplication([
        'email' => 'expert.pending@example.com',
    ]));

    expect($admin->can(ComicPermission::NETWORK_MANAGE))->toBeTrue();

    $this->actingAs($admin)
        ->post(route('comic.network.approve', $application))
        ->assertRedirect();

    $application->refresh();
    $profile = ExpertProfile::query()->find($application->expert_profile_id);

    expect($application->status)->toBe('approved')
        ->and($profile)->not->toBeNull()
        ->and($profile->is_approved)->toBeTrue()
        ->and($profile->support_capacity)->toBe('technical_expert')
        ->and($profile->availability)->toBe('limited')
        ->and($profile->expertises)->toHaveCount(2)
        ->and($profile->user->email)->toBe('expert.pending@example.com')
        ->and($profile->user->must_set_password)->toBeTrue()
        ->and($profile->user->notifications()->count())->toBe(1);

    $second = ComicApplication::factory()->create(networkApplication([
        'email' => 'expert.rejected@example.com',
        'name' => 'Rejected Applicant',
    ]));

    $this->actingAs($admin)
        ->post(route('comic.network.reject', $second))
        ->assertRedirect();

    expect($second->refresh()->status)->toBe('rejected')
        ->and(ExpertProfile::query()->where('user_id', User::query()->where('email', 'expert.rejected@example.com')->value('id'))->exists())->toBeFalse();
});

test('approval activates an existing expert profile for the same email', function () {
    $user = User::factory()->role(UserRole::PartnerOrganization)->create([
        'email' => 'already.here@example.com',
    ]);
    $profile = ExpertProfile::factory()->create([
        'user_id' => $user->id,
        'is_approved' => false,
        'availability' => 'unavailable',
    ]);
    $application = ComicApplication::factory()->create(networkApplication([
        'email' => 'already.here@example.com',
        'availability' => 'available',
        'support_areas' => ['training'],
        'profession' => 'trainer',
    ]));

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('comic.network.approve', $application));

    expect($profile->refresh()->is_approved)->toBeTrue()
        ->and($profile->support_capacity)->toBe('trainer')
        ->and(ExpertProfile::query()->where('user_id', $user->id)->count())->toBe(1);
});

test('guests and users without network permission cannot review applications', function () {
    $application = ComicApplication::factory()->create();

    $this->get(route('comic.network.index'))->assertNotFound();
    $this->post(route('comic.network.approve', $application))->assertNotFound();

    $sponsor = User::factory()->sponsor()->create();
    $this->actingAs($sponsor)->get(route('comic.network.index'))->assertNotFound();

    $mentor = User::factory()->role(UserRole::PartnerOrganization)->create();
    ComicRoleAssignment::factory()->create([
        'user_id' => $mentor->id,
        'role' => ComicRole::MentorConsultant,
    ]);

    $this->actingAs($mentor)->get(route('comic.network.index'))->assertNotFound();
});
