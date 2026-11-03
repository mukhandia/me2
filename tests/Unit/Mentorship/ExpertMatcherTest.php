<?php

use App\Geography\Models\Country;
use App\Geography\Models\Region;
use App\Mentorship\Matching\ExpertMatcher;
use App\Mentorship\Models\ExpertProfile;
use App\Mentorship\Models\SupportRequest;
use App\Models\Church;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('mentor matching orders by need then expertise then region then availability', function () {
    $kenya = Country::factory()->create(['name' => 'Kenya', 'iso_code' => 'KE']);
    $uganda = Country::factory()->create(['name' => 'Uganda', 'iso_code' => 'UG']);
    $nairobi = Region::factory()->create(['country_id' => $kenya->id, 'name' => 'Nairobi']);
    $coast = Region::factory()->create(['country_id' => $kenya->id, 'name' => 'Coast']);
    $central = Region::factory()->create(['country_id' => $uganda->id, 'name' => 'Central']);

    $primaryAvailable = expertProfile('Dora Primary', $nairobi, 'available', ['communication_strategy'], 'communication_strategy');
    $primaryLimited = expertProfile('Caleb Limited', $nairobi, 'limited', ['communication_strategy'], 'communication_strategy');
    $primaryUnavailable = expertProfile('Fiona Away', $nairobi, 'unavailable', ['communication_strategy'], 'communication_strategy');
    $sameCountry = expertProfile('Grace Coast', $coast, 'available', ['communication_strategy'], 'communication_strategy');
    $otherCountry = expertProfile('Asha Uganda', $central, 'available', ['communication_strategy'], 'communication_strategy');
    $secondary = expertProfile('Ben Secondary', $nairobi, 'available', ['branding', 'communication_strategy'], 'branding');
    expertProfile('Eve Other Need', $nairobi, 'available', ['branding'], 'branding');
    expertProfile('Una Unapproved', $nairobi, 'available', ['communication_strategy'], 'communication_strategy', false);

    $churchUser = User::factory()->church()->create();
    $church = Church::query()->create([
        'user_id' => $churchUser->id,
        'name' => 'Matcher Church',
        'status' => 'active',
    ]);

    $request = SupportRequest::query()->create([
        'church_id' => $church->id,
        'user_id' => $churchUser->id,
        'area' => 'communication_strategy',
        'region_id' => $nairobi->id,
        'status' => 'open',
    ]);

    $names = array_map(
        fn (array $match) => $match['profile']->user->name,
        app(ExpertMatcher::class)->rank($request),
    );

    expect($names)->toBe([
        $primaryAvailable->user->name,
        $primaryLimited->user->name,
        $primaryUnavailable->user->name,
        $sameCountry->user->name,
        $otherCountry->user->name,
        $secondary->user->name,
    ]);
});

function expertProfile(string $name, Region $region, string $availability, array $areas, string $primary, bool $approved = true): ExpertProfile
{
    $user = User::factory()->create(['name' => $name]);

    $profile = ExpertProfile::factory()->create([
        'user_id' => $user->id,
        'region_id' => $region->id,
        'availability' => $availability,
        'is_approved' => $approved,
        'support_capacity' => 'mentor',
    ]);

    $position = 1;

    foreach ($areas as $area) {
        $profile->expertises()->create([
            'area' => $area,
            'is_primary' => $area === $primary,
            'position' => $area === $primary ? 0 : $position++,
        ]);
    }

    return $profile->fresh(['user', 'expertises']);
}
