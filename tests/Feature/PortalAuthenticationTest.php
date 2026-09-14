<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests can view the private sign-in page', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertDontSee('Administrator')
        ->assertDontSee('Administrative')
        ->assertDontSee('Sponsor Portal')
        ->assertDontSee('sponsor or admin', false)
        ->assertDontSee('User Roles')
        ->assertDontSee('Portals');
});

test('public portal hub and legacy login urls are not found', function () {
    $this->get('/portal')->assertNotFound();
    $this->get('/portal/login')->assertNotFound();
});

test('users can authenticate and are redirected by role', function () {
    $admin = User::factory()->admin()->create([
        'email' => 'admin@example.com',
        'password' => 'password',
    ]);

    $this->post(route('login.store'), [
        'email' => $admin->email,
        'password' => 'password',
    ])->assertRedirect(route('portal.admin'));

    $this->assertAuthenticatedAs($admin);
});

test('sponsors are redirected to the sponsor dashboard after login', function () {
    $sponsor = User::factory()->sponsor()->create([
        'email' => 'sponsor@example.com',
        'password' => 'password',
    ]);

    $this->post(route('login.store'), [
        'email' => $sponsor->email,
        'password' => 'password',
    ])->assertRedirect(route('portal.sponsor'));
});

test('invalid credentials are rejected without revealing roles', function () {
    User::factory()->create([
        'email' => 'sponsor@example.com',
        'password' => 'password',
        'role' => UserRole::Sponsor,
    ]);

    $this->from(route('login'))
        ->post(route('login.store'), [
            'email' => 'sponsor@example.com',
            'password' => 'wrong-password',
        ])
        ->assertSessionHasErrors('email')
        ->assertSessionMissing('role');

    $this->assertGuest();
});

test('authenticated users can log out', function () {
    $user = User::factory()->sponsor()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});

test('guests receive not found for protected dashboards', function () {
    $this->get(route('portal.sponsor'))->assertNotFound();
    $this->get(route('portal.admin'))->assertNotFound();
});

test('public marketing pages do not advertise portals or roles', function () {
    foreach (['home', 'sponsorship', 'partner', 'give', 'contact'] as $route) {
        $this->get(route($route))
            ->assertOk()
            ->assertDontSee('Portals Overview')
            ->assertDontSee('Administrative Dashboard')
            ->assertDontSee('Sponsor Portal')
            ->assertDontSee('Open the Sponsor Portal')
            ->assertDontSee('/portal/admin')
            ->assertDontSee('/portal/sponsor')
            ->assertDontSee(route('login'));
    }
});
