<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests get a public assessment start page instead of the private assessment route', function () {
    $this->get(route('portal.church.assessments.index'))->assertNotFound();

    $this->get(route('comic.assess'))
        ->assertOk()
        ->assertSee(__('Start your assessment'), false)
        ->assertSee(__('The CoMiC church assessment is a guided check of communication systems, capacity, and readiness. It uses a church account. Answers stay with that church and produce a report with recommended actions.'), false)
        ->assertSee(route('login', absolute: false), false)
        ->assertSee(route('register.church', absolute: false), false);

    expect(session('url.intended'))->toBe(route('comic.assess'));
});

test('a signed-in church user goes straight from the start page into the assessment', function () {
    $church = User::factory()->church()->create();

    $this->actingAs($church)
        ->get(route('comic.assess'))
        ->assertRedirect(route('portal.church.assessments.index'));
});

test('signing in or registering from the start page continues into the assessment', function () {
    $existing = User::factory()->church()->create([
        'email' => 'already.church@example.com',
    ]);

    $this->get(route('comic.assess'))->assertOk();

    $this->post(route('login.store'), [
        'email' => $existing->email,
        'password' => 'password',
    ])->assertRedirect(route('comic.assess'));

    $this->actingAs($existing)
        ->get(route('comic.assess'))
        ->assertRedirect(route('portal.church.assessments.index'));

    auth()->logout();

    $this->get(route('comic.assess'))->assertOk();

    $this->post(route('register.church.store'), churchRegistrationPayload([
        'email' => 'new.assess.church@example.com',
    ]))->assertRedirect(route('comic.assess'));

    $this->get(route('comic.assess'))
        ->assertRedirect(route('portal.church.assessments.index'));
});

test('a signed-in user without a church account sees the start page', function () {
    $sponsor = User::factory()->sponsor()->create();

    $this->actingAs($sponsor)
        ->get(route('comic.assess'))
        ->assertOk()
        ->assertSee(__('The assessment opens for a registered church account.'), false)
        ->assertDontSee(route('register.church', absolute: false), false);
});
