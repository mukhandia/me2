<?php

use App\Models\Child;
use App\Models\EducationSupport;
use App\Models\Sponsorship;
use App\Models\User;
use App\Notifications\SetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

test('sponsor can register view sponsored child and download sponsorship report', function () {
    $this->post(route('register.sponsor.store'), [
        'name' => 'Nova Sponsor',
        'email' => 'nova.sponsor@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'country' => 'Kenya',
        'privacy_consent' => '1',
        'data_processing_consent' => '1',
    ])->assertRedirect(route('portal.sponsor'));

    $sponsor = User::query()->where('email', 'nova.sponsor@example.com')->first();
    expect($sponsor)->not->toBeNull()
        ->and($sponsor->isSponsor())->toBeTrue();

    $child = Child::factory()->create([
        'first_name' => 'Amina',
        'last_name' => 'Njeri',
        'status' => 'matched',
        'school' => 'Hope Primary School',
    ]);

    $sponsorship = Sponsorship::factory()->create([
        'user_id' => $sponsor->id,
        'child_id' => $child->id,
        'status' => 'active',
    ]);

    EducationSupport::factory()->create([
        'child_id' => $child->id,
        'school_name' => 'Hope Primary School',
        'term_label' => '2026-T1',
        'school_fees_status' => 'paid',
    ]);

    $this->actingAs($sponsor)
        ->get(route('portal.sponsor.child'))
        ->assertOk()
        ->assertSee('Amina Njeri')
        ->assertSee('Hope Primary School');

    $this->actingAs($sponsor)
        ->get(route('portal.sponsor.report'))
        ->assertOk()
        ->assertSee('Sponsorship reports')
        ->assertSee('Amina Njeri')
        ->assertSee(route('portal.sponsor.sponsorships.report', $sponsorship), false);

    $report = $this->actingAs($sponsor)
        ->get(route('portal.sponsor.sponsorships.report', $sponsorship))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf')
        ->assertHeader('content-disposition');

    expect($report->headers->get('content-disposition'))
        ->toContain('sponsorship-report-amina-njeri-')
        ->toContain('.pdf')
        ->and($report->getContent())->toStartWith('%PDF');
});

test('sponsor report index returns 200 without active sponsorships', function () {
    $sponsor = User::factory()->sponsor()->create();

    $this->actingAs($sponsor)
        ->get(route('portal.sponsor.report'))
        ->assertOk()
        ->assertSee('No downloadable sponsorship reports yet');
});

test('guests and non-sponsors cannot open sponsor report routes', function () {
    $sponsorship = Sponsorship::factory()->create();

    $this->get(route('portal.sponsor.report'))->assertNotFound();
    $this->get(route('portal.sponsor.sponsorships.report', $sponsorship))->assertNotFound();

    $admin = User::factory()->admin()->create();
    $this->actingAs($admin)
        ->get(route('portal.sponsor.report'))
        ->assertNotFound();

    $otherSponsor = User::factory()->sponsor()->create();
    $this->actingAs($otherSponsor)
        ->get(route('portal.sponsor.sponsorships.report', $sponsorship))
        ->assertNotFound();
});

test('guest sponsorship apply sends set-password invite instead of silent random password', function () {
    Notification::fake();

    $child = Child::factory()->create([
        'status' => 'approved',
        'public_slug' => 'brian-apply',
        'is_featured' => true,
    ]);

    $this->post(route('sponsorship.children.apply', 'brian-apply'), [
        'name' => 'Guest Sponsor',
        'email' => 'guest.sponsor@example.com',
        'message' => 'I would like to sponsor Brian.',
        'agreement' => '1',
    ])->assertRedirect();

    $user = User::query()->where('email', 'guest.sponsor@example.com')->first();
    expect($user)->not->toBeNull()
        ->and($user->must_set_password)->toBeTrue();

    Notification::assertSentTo($user, SetPasswordNotification::class);
});
