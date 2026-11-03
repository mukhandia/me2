<?php

use App\Geography\Models\Country;
use App\Geography\Models\Region;
use App\Mentorship\Models\ExpertProfile;
use App\Mentorship\Models\SupportRequest;
use App\Models\Church;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test('a church request suggests matches and an administrator assigns one', function () {
    $country = Country::factory()->create(['name' => 'Kenya', 'iso_code' => 'KE']);
    $region = Region::factory()->create(['country_id' => $country->id, 'name' => 'Nairobi']);

    $bestUser = User::factory()->create(['name' => 'Best Mentor']);
    $otherUser = User::factory()->create(['name' => 'Other Mentor']);
    $best = ExpertProfile::factory()->create([
        'user_id' => $bestUser->id,
        'region_id' => $region->id,
        'availability' => 'available',
        'support_capacity' => 'mentor',
        'is_approved' => true,
    ]);
    $best->expertises()->create([
        'area' => 'crisis_communication',
        'is_primary' => true,
        'position' => 0,
    ]);
    $other = ExpertProfile::factory()->create([
        'user_id' => $otherUser->id,
        'region_id' => null,
        'availability' => 'limited',
        'support_capacity' => 'consultant',
        'is_approved' => true,
    ]);
    $other->expertises()->create([
        'area' => 'branding',
        'is_primary' => true,
        'position' => 0,
    ]);
    $other->expertises()->create([
        'area' => 'crisis_communication',
        'is_primary' => false,
        'position' => 1,
    ]);

    $admin = User::factory()->admin()->create();
    $churchUser = User::factory()->church()->create();
    $church = Church::query()->create([
        'user_id' => $churchUser->id,
        'name' => 'Crisis Chapel',
        'status' => 'active',
    ]);
    $outsider = User::factory()->church()->create();
    Church::query()->create([
        'user_id' => $outsider->id,
        'name' => 'Outside Chapel',
        'status' => 'active',
    ]);

    $this->actingAs($churchUser)
        ->post(route('mentorship.requests.store'), [
            'area' => 'crisis_communication',
            'region_id' => $region->id,
            'details' => 'Need help with a Sunday statement.',
        ])
        ->assertRedirect();

    $supportRequest = SupportRequest::query()->where('church_id', $church->id)->first();

    expect($supportRequest->status)->toBe('suggested')
        ->and($supportRequest->suggestions()->orderBy('rank')->pluck('expert_profile_id')->all())
        ->toBe([$best->id, $other->id]);

    $this->actingAs($churchUser)
        ->get(route('mentorship.requests.show', $supportRequest))
        ->assertOk()
        ->assertSeeInOrder(['Best Mentor', 'Other Mentor'])
        ->assertSee('Primary expertise')
        ->assertSee('Secondary expertise');

    $this->actingAs($outsider)
        ->get(route('mentorship.requests.show', $supportRequest))
        ->assertNotFound();

    $this->actingAs($admin)
        ->post(route('mentorship.requests.assign', $supportRequest), [
            'expert_profile_id' => $best->id,
        ])
        ->assertRedirect();

    expect($supportRequest->fresh()->assigned_expert_profile_id)->toBe($best->id)
        ->and($supportRequest->fresh()->status)->toBe('assigned');

    $this->actingAs($churchUser)
        ->get(route('mentorship.requests.show', $supportRequest))
        ->assertSee('Assigned to Best Mentor');
});

test('guests cannot open mentorship', function () {
    $this->get(route('mentorship.index'))->assertNotFound();
});
