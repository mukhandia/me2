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

test('church registration rejects location text that is not in the geography catalogue', function () {
    $country = Country::factory()->create(['name' => 'Kenya']);
    $region = Region::factory()->create(['country_id' => $country->id, 'name' => 'Nairobi Metro']);
    County::factory()->create([
        'country_id' => $country->id,
        'region_id' => $region->id,
        'name' => 'Nairobi',
    ]);
    $otherRegion = Region::factory()->create(['country_id' => $country->id, 'name' => 'Coast']);
    $coastCounty = County::factory()->create([
        'country_id' => $country->id,
        'region_id' => $otherRegion->id,
        'name' => 'Mombasa',
    ]);

    $form = $this->get(route('register.church'))->assertOk();
    expect($form->getContent())
        ->toContain('name="country"')
        ->toContain('value="Kenya"')
        ->not->toMatch('/<input[^>]*name="country"/');

    $this->from(route('register.church'))
        ->post(route('register.church.store'), churchRegistrationPayload([
            'country' => 'Typed country',
            'region' => 'Nairobi Metro',
            'county' => 'Nairobi',
            'email' => 'typed.country@example.com',
        ]))
        ->assertRedirect(route('register.church'))
        ->assertSessionHasErrors('country');

    $this->from(route('register.church'))
        ->post(route('register.church.store'), churchRegistrationPayload([
            'country' => 'Kenya',
            'region' => 'Nairobi Metro',
            'county' => 'Mombasa',
            'email' => 'wrong.county@example.com',
        ]))
        ->assertRedirect(route('register.church'))
        ->assertSessionHasErrors('county');

    expect(User::query()->whereIn('email', ['typed.country@example.com', 'wrong.county@example.com'])->count())->toBe(0)
        ->and($coastCounty->name)->toBe('Mombasa');
});

test('choosing catalogue names stores the text fields and the geography ids', function () {
    $country = Country::factory()->create(['name' => 'Kenya']);
    $region = Region::factory()->create(['country_id' => $country->id, 'name' => 'Nairobi']);
    $county = County::factory()->create([
        'country_id' => $country->id,
        'region_id' => $region->id,
        'name' => 'Nairobi',
    ]);
    $denomination = Denomination::factory()->create(['name' => 'Pentecostal']);

    $this->post(route('register.church.store'), churchRegistrationPayload([
        'country' => 'Kenya',
        'region' => 'Nairobi',
        'county' => 'Nairobi',
        'denomination' => 'Pentecostal',
        'email' => 'named.geo@example.com',
    ]))->assertRedirect(route('portal.church'));

    $church = User::query()->where('email', 'named.geo@example.com')->first()->churchProfile;
    $placement = ChurchPlacement::query()->where('church_id', $church->id)->first();

    expect($church->country)->toBe('Kenya')
        ->and($church->county)->toBe('Nairobi')
        ->and($church->region)->toBe('Nairobi')
        ->and($placement->country_id)->toBe($country->id)
        ->and($placement->region_id)->toBe($region->id)
        ->and($placement->county_id)->toBe($county->id)
        ->and($placement->denomination_id)->toBe($denomination->id);
});
