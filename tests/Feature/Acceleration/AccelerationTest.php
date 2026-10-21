<?php

use App\Acceleration\AccelerationCategory;
use App\Acceleration\AccelerationTechnology;
use App\Models\User;
use Database\Seeders\AccelerationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test('seeded acceleration guidance is public and new technologies can be added', function () {
    $this->seed(AccelerationSeeder::class);

    $this->get(route('comic.acceleration'))
        ->assertOk()
        ->assertSee('Artificial intelligence', false)
        ->assertSee('Facebook', false)
        ->assertSee('WhatsApp', false)
        ->assertSee('Audience demographics', false)
        ->assertSee('Content scheduling', false);

    $technology = AccelerationTechnology::query()->where('name', 'WhatsApp')->first();

    $this->get(route('comic.acceleration.show', $technology))
        ->assertOk()
        ->assertSee('WhatsApp', false);

    $admin = User::factory()->admin()->create();
    $category = AccelerationCategory::query()->where('slug', 'digital-media')->first();

    $this->actingAs($admin)
        ->post(route('comic.acceleration.technologies.store'), [
            'acceleration_category_id' => $category->id,
            'name' => 'Community radio',
            'summary' => 'A local station partnership.',
            'body' => 'Agree who approves scripts before they are read on air.',
            'applications' => "Script approval\nWeekly slot",
            'position' => 20,
            'is_published' => '1',
        ])
        ->assertRedirect();

    $added = AccelerationTechnology::query()->where('name', 'Community radio')->first();

    expect($added)->not->toBeNull()
        ->and($added->applications)->toBe(['Script approval', 'Weekly slot']);

    $this->get(route('comic.acceleration'))
        ->assertOk()
        ->assertSee('Community radio', false);

    $this->actingAs(User::factory()->sponsor()->create())
        ->get(route('comic.acceleration.manage'))
        ->assertNotFound();
});

test('unpublished technology guidance is hidden', function () {
    $technology = AccelerationTechnology::factory()->create([
        'name' => 'Secret automation draft',
        'is_published' => false,
    ]);

    $this->get(route('comic.acceleration.show', $technology))->assertNotFound();
    $this->get(route('comic.acceleration'))->assertDontSee('Secret automation draft');
});
