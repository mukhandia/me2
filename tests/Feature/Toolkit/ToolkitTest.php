<?php

use App\Models\Church;
use App\Models\User;
use App\Toolkit\Models\ToolkitItem;
use App\Toolkit\Models\ToolkitSubmission;
use Database\Seeders\ToolkitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test('the toolkit seeds every communication resource', function () {
    Storage::fake('local');
    $this->seed(ToolkitSeeder::class);

    $names = [
        'Communication strategy template',
        'Social media calendar',
        'Content calendar',
        'Church media policy',
        'Crisis communication template',
        'Press release template',
        'Event communication checklist',
        'Social media guidelines',
        'Photography guidelines',
        'Video production checklist',
        'Branding checklist',
        'Website checklist',
        'AI usage guidelines',
        'Communication team job descriptions',
        'Content approval workflow',
    ];

    expect(ToolkitItem::query()->count())->toBe(15);

    foreach ($names as $name) {
        expect(ToolkitItem::query()->where('name', $name)->exists())->toBeTrue();
    }
});

test('administrators choose whether a toolkit item is a file or a saved form', function () {
    Storage::fake('local');
    $this->seed(ToolkitSeeder::class);

    $admin = User::factory()->admin()->create();
    $churchUser = User::factory()->church()->create();
    Church::query()->create([
        'user_id' => $churchUser->id,
        'name' => 'Media Policy Church',
        'status' => 'active',
    ]);

    $policy = ToolkitItem::query()->where('name', 'Church media policy')->first();
    expect($policy->delivery)->toBe('download');

    $this->actingAs($churchUser)
        ->get(route('toolkit.download', $policy))
        ->assertOk();

    $this->actingAs($admin)
        ->put(route('toolkit.update', $policy), ['delivery' => 'interactive'])
        ->assertRedirect()
        ->assertSessionHas('status');

    expect($policy->fresh()->delivery)->toBe('interactive');

    $this->actingAs($churchUser)
        ->get(route('toolkit.show', $policy))
        ->assertOk()
        ->assertSee('Church response')
        ->assertSee('Policy purpose');

    $this->actingAs($churchUser)
        ->get(route('toolkit.download', $policy))
        ->assertNotFound();
});

test('a church saves an interactive toolkit checklist', function () {
    Storage::fake('local');
    $this->seed(ToolkitSeeder::class);

    $churchUser = User::factory()->church()->create();
    $church = Church::query()->create([
        'user_id' => $churchUser->id,
        'name' => 'Checklist Church',
        'status' => 'active',
    ]);
    $otherUser = User::factory()->church()->create();
    Church::query()->create([
        'user_id' => $otherUser->id,
        'name' => 'Second Church',
        'status' => 'active',
    ]);

    $item = ToolkitItem::query()->where('name', 'Event communication checklist')->first();

    $this->actingAs($churchUser)
        ->post(route('toolkit.submissions.store', $item), [
            'answers' => [
                'event_name' => 'Youth Sunday',
                'checks' => ['audience', 'channels'],
            ],
        ])
        ->assertRedirect()
        ->assertSessionHas('status');

    $submission = ToolkitSubmission::query()->where('church_id', $church->id)->first();

    expect($submission)->not->toBeNull()
        ->and($submission->answers['event_name'])->toBe('Youth Sunday')
        ->and($submission->answers['checks'])->toBe(['audience', 'channels'])
        ->and($submission->status)->toBe('submitted');

    $this->actingAs($churchUser)
        ->get(route('toolkit.show', $item))
        ->assertOk()
        ->assertSee('Youth Sunday');

    $this->actingAs($otherUser)
        ->get(route('toolkit.show', $item))
        ->assertOk()
        ->assertDontSee('Youth Sunday');
});
