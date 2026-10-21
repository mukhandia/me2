<?php

use App\Geography\Models\Hub;
use App\Models\Church;
use App\Models\User;
use App\Resources\Models\LibraryResource;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test('a hub page lists only library resources that viewer can open', function () {
    $hub = Hub::factory()->create(['name' => 'Resource Hub', 'slug' => 'resource-hub']);
    $churchUser = User::factory()->church()->create();
    $church = Church::query()->create([
        'user_id' => $churchUser->id,
        'name' => 'Hub Member Church',
        'status' => 'active',
    ]);
    $hub->churches()->attach($church->id);

    $visible = LibraryResource::factory()->create([
        'title' => 'Hub visible handbook',
        'is_published' => true,
        'access_mode' => 'open',
    ]);
    $hidden = LibraryResource::factory()->create([
        'title' => 'Hub unpublished draft',
        'is_published' => false,
        'access_mode' => 'open',
    ]);
    $hub->libraryResources()->attach([$visible->id, $hidden->id]);

    $this->actingAs($churchUser)
        ->get(route('hubs.show', $hub))
        ->assertOk()
        ->assertSee('Library resources', false)
        ->assertSee('Hub visible handbook', false)
        ->assertDontSee('Hub unpublished draft');

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('hubs.show', $hub))
        ->assertOk()
        ->assertSee('Hub unpublished draft', false);
});
