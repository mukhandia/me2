<?php

use App\Enums\UserRole;
use App\Geography\Models\Country;
use App\Geography\Models\Hub;
use App\Geography\Models\Region;
use App\Models\Church;
use App\Models\User;
use App\Resources\Models\LibraryCategory;
use App\Resources\Models\LibraryResource;
use App\Resources\Models\LibraryTag;
use Database\Seeders\ResourceLibrarySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test('seeded resource categories are admin managed data', function () {
    $this->seed(ResourceLibrarySeeder::class);

    expect(LibraryCategory::query()->count())->toBe(count(config('resources.categories')));

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('resources.categories.store'), ['name' => 'Local language media'])
        ->assertRedirect();

    expect(LibraryCategory::query()->where('name', 'Local language media')->exists())->toBeTrue();
});

test('resources can be searched and filtered by category type and tag', function () {
    $sermons = LibraryCategory::factory()->create(['name' => 'Sermon communication']);
    $social = LibraryCategory::factory()->create(['name' => 'Social media']);
    $churchUser = User::factory()->church()->create();
    Church::query()->create([
        'user_id' => $churchUser->id,
        'name' => 'Search Chapel',
        'status' => 'active',
    ]);

    $guide = LibraryResource::factory()->create([
        'library_category_id' => $sermons->id,
        'title' => 'Sermon series guide',
        'type' => 'pdf',
        'summary' => 'A printable sermon communication guide',
        'is_published' => true,
        'access_mode' => 'open',
    ]);
    $guide->tags()->attach(LibraryTag::query()->create(['name' => 'Campaign', 'slug' => 'campaign']));

    LibraryResource::factory()->create([
        'library_category_id' => $social->id,
        'title' => 'Sunday reel',
        'type' => 'video',
        'summary' => 'A short social video',
        'is_published' => true,
        'access_mode' => 'open',
    ]);

    LibraryResource::factory()->create([
        'library_category_id' => $sermons->id,
        'title' => 'Hidden sermon notes',
        'type' => 'pdf',
        'is_published' => false,
        'access_mode' => 'open',
    ]);

    $this->actingAs($churchUser)
        ->get(route('resources.index', ['q' => 'sermon']))
        ->assertOk()
        ->assertSee('Sermon series guide')
        ->assertDontSee('Sunday reel')
        ->assertDontSee('Hidden sermon notes');

    $this->actingAs($churchUser)
        ->get(route('resources.index', ['category' => $social->id]))
        ->assertOk()
        ->assertSee('Sunday reel')
        ->assertDontSee('Sermon series guide');

    $this->actingAs($churchUser)
        ->get(route('resources.index', ['type' => 'video']))
        ->assertOk()
        ->assertSee('Sunday reel')
        ->assertDontSee('Sermon series guide');

    $this->actingAs($churchUser)
        ->get(route('resources.index', ['tag' => 'campaign']))
        ->assertOk()
        ->assertSee('Sermon series guide')
        ->assertDontSee('Sunday reel');
});

test('resource download permissions follow role hub and church grants', function () {
    Storage::fake('local');
    Storage::disk('local')->put('library/guide.pdf', 'guide');

    $category = LibraryCategory::factory()->create();
    $country = Country::factory()->create();
    $region = Region::factory()->create(['country_id' => $country->id]);
    $hub = Hub::factory()->forRegion($region)->create(['name' => 'Permission Hub', 'slug' => 'permission-hub']);

    $churchUser = User::factory()->church()->create();
    $church = Church::query()->create([
        'user_id' => $churchUser->id,
        'name' => 'Granted Church',
        'status' => 'active',
    ]);
    $hub->churches()->attach($church->id);

    $otherUser = User::factory()->church()->create();
    Church::query()->create([
        'user_id' => $otherUser->id,
        'name' => 'Other Church',
        'status' => 'active',
    ]);
    $sponsor = User::factory()->role(UserRole::Sponsor)->create();
    $admin = User::factory()->admin()->create();

    $open = LibraryResource::factory()->create([
        'library_category_id' => $category->id,
        'title' => 'Open photography notes',
        'file_path' => 'library/guide.pdf',
        'is_published' => true,
        'access_mode' => 'open',
    ]);

    $byRole = LibraryResource::factory()->create([
        'library_category_id' => $category->id,
        'title' => 'Sponsor only brief',
        'file_path' => 'library/guide.pdf',
        'is_published' => true,
        'access_mode' => 'restricted',
    ]);
    $byRole->accessGrants()->create(['grant_type' => 'role', 'role' => UserRole::Sponsor->value]);

    $byChurch = LibraryResource::factory()->create([
        'library_category_id' => $category->id,
        'title' => 'Granted church policy',
        'file_path' => 'library/guide.pdf',
        'is_published' => true,
        'access_mode' => 'restricted',
    ]);
    $byChurch->accessGrants()->create(['grant_type' => 'church', 'church_id' => $church->id]);

    $byHub = LibraryResource::factory()->create([
        'library_category_id' => $category->id,
        'title' => 'Hub training video',
        'type' => 'video',
        'file_path' => 'library/guide.pdf',
        'is_published' => true,
        'access_mode' => 'restricted',
    ]);
    $byHub->accessGrants()->create(['grant_type' => 'hub', 'hub_id' => $hub->id]);

    $this->actingAs($churchUser)->get(route('resources.download', $open))->assertOk();
    $this->actingAs($churchUser)->get(route('resources.show', $byRole))->assertNotFound();
    $this->actingAs($sponsor)->get(route('resources.download', $byRole))->assertOk();
    $this->actingAs($admin)->get(route('resources.show', $byRole))->assertOk();

    $this->actingAs($churchUser)->get(route('resources.download', $byChurch))->assertOk();
    $this->actingAs($otherUser)->get(route('resources.download', $byChurch))->assertNotFound();

    $this->actingAs($churchUser)->get(route('resources.show', $byHub))->assertOk()->assertSee('Hub training video');
    $this->actingAs($otherUser)->get(route('resources.show', $byHub))->assertNotFound();

    $this->actingAs($admin)
        ->post(route('hubs.library.store', $hub), ['library_resource_id' => $byHub->id])
        ->assertRedirect();

    $this->actingAs($churchUser)
        ->get(route('hubs.show', $hub))
        ->assertOk()
        ->assertSee('Hub training video');
});

test('guests cannot browse the resource library', function () {
    $this->get(route('resources.index'))->assertNotFound();
});
