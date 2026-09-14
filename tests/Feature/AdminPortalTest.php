<?php

use App\Models\Child;
use App\Models\NewsPost;
use App\Models\User;
use App\Models\Volunteer;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admins can view the admin dashboard', function () {
    $admin = User::factory()->admin()->create(['name' => 'ME2 Admin']);

    $this->actingAs($admin)
        ->get(route('portal.admin'))
        ->assertOk()
        ->assertSee('Foundation overview')
        ->assertSee('data-dashboard-nav-open', false)
        ->assertSee('data-dashboard-sidebar', false)
        ->assertSee('data-dashboard-backdrop', false)
        ->assertSee('Open navigation')
        ->assertSee('Close navigation');
});

test('admins can create a child record', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('portal.admin.children.store'), [
            'first_name' => 'Brian',
            'last_name' => 'Kamau',
            'programme' => 'Education',
            'school' => 'Hope Primary',
            'grade' => 'Grade 4',
            'status' => 'awaiting_match',
            'bio' => 'Needs sponsorship support.',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('children', [
        'first_name' => 'Brian',
        'last_name' => 'Kamau',
        'status' => 'awaiting_match',
    ]);
});

test('admins can match a sponsor to a child', function () {
    $admin = User::factory()->admin()->create();
    $sponsor = User::factory()->sponsor()->create();
    $child = Child::factory()->create(['status' => 'awaiting_match']);

    $this->actingAs($admin)
        ->post(route('portal.admin.children.match', $child), [
            'user_id' => $sponsor->id,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('sponsorships', [
        'user_id' => $sponsor->id,
        'child_id' => $child->id,
        'status' => 'active',
    ]);

    expect($child->fresh()->status)->toBe('matched');
});

test('admins can record a donation', function () {
    $admin = User::factory()->admin()->create();
    $sponsor = User::factory()->sponsor()->create();

    $this->actingAs($admin)
        ->post(route('portal.admin.donations.store'), [
            'user_id' => $sponsor->id,
            'amount' => 5500,
            'fund' => 'Monthly sponsorship',
            'notes' => 'March gift',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('donations', [
        'user_id' => $sponsor->id,
        'amount' => 5500,
        'fund' => 'Monthly sponsorship',
    ]);
});

test('admins can update volunteer status', function () {
    $admin = User::factory()->admin()->create();
    $volunteer = Volunteer::factory()->create(['status' => 'pending']);

    $this->actingAs($admin)
        ->put(route('portal.admin.volunteers.update', $volunteer), [
            'status' => 'engaged',
        ])
        ->assertRedirect();

    expect($volunteer->fresh()->status)->toBe('engaged');
});

test('admins can create a news post', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('portal.admin.news.store'), [
            'title' => 'Mentorship day success',
            'body' => 'Learners met mentors across Nairobi.',
            'status' => 'published',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('news_posts', [
        'title' => 'Mentorship day success',
        'status' => 'published',
        'author_id' => $admin->id,
    ]);

    expect(NewsPost::query()->count())->toBe(1);
});

test('sponsors cannot create children', function () {
    $sponsor = User::factory()->sponsor()->create();

    $this->actingAs($sponsor)
        ->post(route('portal.admin.children.store'), [
            'first_name' => 'Nope',
            'last_name' => 'Denied',
            'programme' => 'Education',
            'status' => 'awaiting_match',
        ])
        ->assertNotFound();
});

test('footer no longer exposes portal links', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Portals Overview')
        ->assertDontSee('Administrative Dashboard');
});
