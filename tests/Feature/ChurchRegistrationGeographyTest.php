<?php

use App\Geography\Models\ChurchPlacement;
use App\Geography\Models\Country;
use App\Geography\Models\County;
use App\Geography\Models\Denomination;
use App\Geography\Models\Region;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test('church registration uses geography names and still stores the existing text fields', function () {
    $country = Country::factory()->create(['name' => 'Kenya']);
    $region = Region::factory()->create(['country_id' => $country->id, 'name' => 'Nairobi Metro']);
    $county = County::factory()->create([
        'country_id' => $country->id,
        'region_id' => $region->id,
        'name' => 'Nairobi',
    ]);
    $denomination = Denomination::factory()->create(['name' => 'Pentecostal']);

    $this->get(route('register.church'))
        ->assertOk()
        ->assertSee('Register Your Church', false)
        ->assertSee('data-geo="country"', false)
        ->assertSee('data-geo="region"', false)
        ->assertSee('data-geo="county"', false)
        ->assertSee('Pentecostal', false)
        ->assertSee('Nairobi Metro', false);

    $this->post(route('register.church.store'), churchRegistrationPayload([
        'country_id' => $country->id,
        'region_id' => $region->id,
        'county_id' => $county->id,
        'denomination_id' => $denomination->id,
        'country' => 'Ignored when the id matches',
        'region' => 'Ignored region',
        'county' => 'Ignored county',
        'denomination' => 'Ignored denomination',
        'email' => 'geo.church@example.com',
    ]))->assertRedirect(route('portal.church'));

    $church = User::query()->where('email', 'geo.church@example.com')->first()->churchProfile;

    expect($church->country)->toBe('Kenya')
        ->and($church->region)->toBe('Nairobi Metro')
        ->and($church->county)->toBe('Nairobi')
        ->and($church->denomination)->toBe('Pentecostal');

    $placement = ChurchPlacement::query()->where('church_id', $church->id)->first();

    expect($placement)->not->toBeNull()
        ->and($placement->country_id)->toBe($country->id)
        ->and($placement->region_id)->toBe($region->id)
        ->and($placement->county_id)->toBe($county->id)
        ->and($placement->denomination_id)->toBe($denomination->id);
});
