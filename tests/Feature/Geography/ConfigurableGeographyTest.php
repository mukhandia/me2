<?php

use App\Geography\Models\ChurchPlacement;
use App\Geography\Models\Country;
use App\Geography\Models\County;
use App\Geography\Models\Denomination;
use App\Geography\Models\Hub;
use App\Geography\Models\Region;
use App\Models\Church;
use App\Models\User;
use Database\Seeders\GeographySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test('kenya and its counties are seeded as data', function () {
    $this->seed(GeographySeeder::class);

    $kenya = Country::query()->where('iso_code', 'KE')->first();

    expect($kenya)->not->toBeNull()
        ->and($kenya->counties)->toHaveCount(47)
        ->and($kenya->regions)->toHaveCount(8)
        ->and($kenya->counties->firstWhere('name', 'Nairobi')?->region?->name)->toBe('Nairobi');
});

test('an administrator can add a country county region and hub without code changes', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('geography.countries.store'), [
            'name' => 'Uganda',
            'iso_code' => 'ug',
        ])
        ->assertRedirect()
        ->assertSessionHas('status');

    $uganda = Country::query()->where('iso_code', 'UG')->first();
    expect($uganda)->not->toBeNull()->and($uganda->is_active)->toBeTrue();

    $this->actingAs($admin)
        ->post(route('geography.regions.store'), [
            'country_id' => $uganda->id,
            'name' => 'Central',
        ])
        ->assertRedirect();

    $region = Region::query()->where('country_id', $uganda->id)->where('name', 'Central')->first();
    expect($region)->not->toBeNull();

    $this->actingAs($admin)
        ->post(route('geography.counties.store'), [
            'country_id' => $uganda->id,
            'region_id' => $region->id,
            'name' => 'Kampala',
            'code' => 'KLA',
        ])
        ->assertRedirect();

    expect(County::query()->where('name', 'Kampala')->where('region_id', $region->id)->exists())->toBeTrue();

    $this->actingAs($admin)
        ->post(route('geography.denominations.store'), [
            'name' => 'Church of Uganda',
        ])
        ->assertRedirect();

    $this->actingAs($admin)
        ->post(route('hubs.store'), [
            'country_id' => $uganda->id,
            'region_id' => $region->id,
            'name' => 'Kampala Learning Hub',
            'description' => 'Hub created from data, not from a Kenya-specific code path.',
        ])
        ->assertRedirect();

    $hub = Hub::query()->where('name', 'Kampala Learning Hub')->first();

    expect($hub)->not->toBeNull()
        ->and($hub->country->is($uganda))->toBeTrue()
        ->and($hub->region->is($region))->toBeTrue();

    $this->actingAs($admin)
        ->get(route('geography.index'))
        ->assertOk()
        ->assertSee('Uganda')
        ->assertSee('Kampala')
        ->assertSee('Church of Uganda');
});

test('church users cannot manage geography', function () {
    $churchUser = User::factory()->church()->create();

    $this->actingAs($churchUser)
        ->get(route('geography.index'))
        ->assertNotFound();

    $this->actingAs($churchUser)
        ->post(route('geography.countries.store'), [
            'name' => 'Tanzania',
            'iso_code' => 'TZ',
        ])
        ->assertNotFound();
});

test('guests cannot open geography', function () {
    $this->get(route('geography.index'))->assertNotFound();
});

test('a church can be placed in a country county region and denomination', function () {
    $admin = User::factory()->admin()->create();
    $churchUser = User::factory()->church()->create();
    $church = Church::query()->create([
        'user_id' => $churchUser->id,
        'name' => 'Kampala Community Church',
        'status' => 'active',
    ]);

    $country = Country::factory()->create(['name' => 'Uganda', 'iso_code' => 'UG']);
    $region = Region::factory()->create(['country_id' => $country->id, 'name' => 'Central']);
    $county = County::factory()->create([
        'country_id' => $country->id,
        'region_id' => $region->id,
        'name' => 'Kampala',
    ]);

    $this->actingAs($admin)
        ->post(route('geography.denominations.store'), ['name' => 'Anglican'])
        ->assertRedirect();

    $this->actingAs($admin)
        ->post(route('geography.placements.store'), [
            'church_id' => $church->id,
            'country_id' => $country->id,
            'region_id' => $region->id,
            'county_id' => $county->id,
            'denomination_id' => Denomination::query()->where('name', 'Anglican')->value('id'),
        ])
        ->assertRedirect();

    $placement = ChurchPlacement::query()->where('church_id', $church->id)->first();

    expect($placement)->not->toBeNull()
        ->and($placement->country_id)->toBe($country->id)
        ->and($placement->region_id)->toBe($region->id)
        ->and($placement->county_id)->toBe($county->id);
});

test('region and hub relations support regional scoping', function () {
    $country = Country::factory()->create(['name' => 'Uganda', 'iso_code' => 'UG']);
    $region = Region::factory()->create(['country_id' => $country->id, 'name' => 'Central']);
    $other = Region::factory()->create(['country_id' => $country->id, 'name' => 'Western']);
    County::factory()->create([
        'country_id' => $country->id,
        'region_id' => $region->id,
        'name' => 'Kampala',
    ]);

    Hub::factory()->forRegion($region)->create(['name' => 'Kampala Hub', 'slug' => 'kampala-hub']);
    Hub::factory()->forRegion($other)->create(['name' => 'Mbarara Hub', 'slug' => 'mbarara-hub']);

    expect($region->hubs)->toHaveCount(1)
        ->and($region->counties)->toHaveCount(1)
        ->and(Hub::query()->inRegion($region)->pluck('name')->all())->toBe(['Kampala Hub'])
        ->and(Hub::query()->inCountry($country)->count())->toBe(2);
});
