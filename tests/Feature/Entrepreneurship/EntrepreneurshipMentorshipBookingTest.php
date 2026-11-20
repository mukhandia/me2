<?php

use App\Entrepreneurship\Enums\MentorBookingStatus;
use App\Entrepreneurship\Enums\MentorPaymentStatus;
use App\Entrepreneurship\Mentorship\Payments\PaymentGateway;
use App\Entrepreneurship\Models\EntrepreneurshipAccessLog;
use App\Entrepreneurship\Models\EntrepreneurshipMentor;
use App\Entrepreneurship\Models\EntrepreneurshipMentorBooking;
use App\Entrepreneurship\Models\EntrepreneurshipMentorSlot;
use App\Entrepreneurship\Notifications\EntrepreneurshipTemplateMailNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

uses(RefreshDatabase::class);

function makePublishedMentorWithSlot(?User $mentorUser = null): array
{
    $mentor = EntrepreneurshipMentor::query()->create([
        'user_id' => $mentorUser?->id,
        'name' => 'Grace Mentor',
        'slug' => 'grace-mentor-'.uniqid(),
        'expertise' => ['business planning'],
        'background' => 'Ten years supporting youth enterprises.',
        'guidance_areas' => ['financial management'],
        'session_format' => 'video',
        'duration_minutes' => 60,
        'fee' => 25,
        'currency' => 'USD',
        'is_published' => true,
        'sort_order' => 1,
    ]);

    $slot = EntrepreneurshipMentorSlot::query()->create([
        'mentor_id' => $mentor->id,
        'starts_at' => now()->addDays(3)->setTime(10, 0),
        'ends_at' => now()->addDays(3)->setTime(11, 0),
        'is_available' => true,
    ]);

    return [$mentor, $slot];
}

function completeFakePayment(EntrepreneurshipMentorBooking $booking, string $outcome = 'success'): void
{
    $url = URL::temporarySignedRoute(
        'entrepreneurship.mentors.payment.complete',
        now()->addHour(),
        ['booking' => $booking],
    );

    test()->post($url, ['outcome' => $outcome]);
}

test('published mentors appear in the entrepreneurship directory and drafts do not', function () {
    [$mentor] = makePublishedMentorWithSlot();

    EntrepreneurshipMentor::query()->create([
        'name' => 'Hidden Mentor',
        'slug' => 'hidden-mentor',
        'session_format' => 'call',
        'duration_minutes' => 30,
        'fee' => 10,
        'currency' => 'USD',
        'is_published' => false,
    ]);

    $this->get(route('entrepreneurship.mentors.index'))
        ->assertOk()
        ->assertSee('Grace Mentor')
        ->assertDontSee('Hidden Mentor');

    $this->get(route('entrepreneurship.mentors.show', $mentor))
        ->assertOk()
        ->assertSee('business planning');
});

test('booking is confirmed only after successful fake payment', function () {
    Notification::fake();
    [$mentor, $slot] = makePublishedMentorWithSlot();

    $this->post(route('entrepreneurship.mentors.book.store', [$mentor, $slot]), [
        'entrepreneur_name' => 'Young Founder',
        'entrepreneur_email' => 'founder@example.com',
        'policy_accepted' => '1',
    ])->assertRedirect();

    $booking = EntrepreneurshipMentorBooking::query()->first();

    expect($booking)->not->toBeNull()
        ->and($booking->booking_status)->toBe(MentorBookingStatus::PendingPayment)
        ->and($booking->payment_status)->toBe(MentorPaymentStatus::Pending)
        ->and($booking->isConfirmed())->toBeFalse();

    completeFakePayment($booking, 'success');

    $booking->refresh();

    expect($booking->booking_status)->toBe(MentorBookingStatus::Confirmed)
        ->and($booking->payment_status)->toBe(MentorPaymentStatus::Paid)
        ->and($booking->isConfirmed())->toBeTrue()
        ->and($slot->fresh()->is_available)->toBeFalse();
});

test('failed payment does not confirm the booking', function () {
    [$mentor, $slot] = makePublishedMentorWithSlot();

    $this->post(route('entrepreneurship.mentors.book.store', [$mentor, $slot]), [
        'entrepreneur_name' => 'Young Founder',
        'entrepreneur_email' => 'founder@example.com',
        'policy_accepted' => '1',
    ])->assertRedirect();

    $booking = EntrepreneurshipMentorBooking::query()->first();
    completeFakePayment($booking, 'fail');

    $booking->refresh();

    expect($booking->booking_status)->toBe(MentorBookingStatus::Failed)
        ->and($booking->payment_status)->toBe(MentorPaymentStatus::Failed)
        ->and($booking->isConfirmed())->toBeFalse()
        ->and($slot->fresh()->is_available)->toBeTrue();
});

test('booking form shows policy text before payment', function () {
    [$mentor, $slot] = makePublishedMentorWithSlot();

    $this->get(route('entrepreneurship.mentors.book', [$mentor, $slot]))
        ->assertOk()
        ->assertSee('pending ME2 approval', false)
        ->assertSee('confirmed only after successful payment', false);
});

test('admins can create mentors and guests cannot access mentor admin', function () {
    $this->get(route('portal.admin.entrepreneurship.mentors.index'))
        ->assertNotFound();

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('portal.admin.entrepreneurship.mentors.store'), [
            'name' => 'Admin Added Mentor',
            'session_format' => 'video',
            'duration_minutes' => 45,
            'fee' => 40,
            'currency' => 'USD',
            'expertise' => 'markets, finance',
            'is_published' => '1',
        ])
        ->assertRedirect(route('portal.admin.entrepreneurship.mentors.index'));

    $this->assertDatabaseHas('entrepreneurship_mentors', [
        'name' => 'Admin Added Mentor',
        'is_published' => true,
    ]);
});

test('entrepreneurs only see their own mentor bookings', function () {
    [$mentor, $slot] = makePublishedMentorWithSlot();
    $owner = User::factory()->youthParticipant()->create();
    $other = User::factory()->youthParticipant()->create();

    $own = EntrepreneurshipMentorBooking::query()->create([
        'reference' => 'EMB-OWN',
        'mentor_id' => $mentor->id,
        'slot_id' => $slot->id,
        'entrepreneur_user_id' => $owner->id,
        'entrepreneur_name' => 'Owner',
        'entrepreneur_email' => $owner->email,
        'session_format' => 'video',
        'duration_minutes' => 60,
        'fee' => 25,
        'currency' => 'USD',
        'starts_at' => $slot->starts_at,
        'ends_at' => $slot->ends_at,
        'booking_status' => MentorBookingStatus::Confirmed,
        'payment_status' => MentorPaymentStatus::Paid,
        'payment_provider' => 'fake',
        'policy_accepted_at' => now(),
    ]);

    EntrepreneurshipMentorBooking::query()->create([
        'reference' => 'EMB-OTHER',
        'mentor_id' => $mentor->id,
        'entrepreneur_user_id' => $other->id,
        'entrepreneur_name' => 'Other',
        'entrepreneur_email' => $other->email,
        'session_format' => 'video',
        'duration_minutes' => 60,
        'fee' => 25,
        'currency' => 'USD',
        'starts_at' => $slot->starts_at->copy()->addDay(),
        'ends_at' => $slot->ends_at->copy()->addDay(),
        'booking_status' => MentorBookingStatus::Confirmed,
        'payment_status' => MentorPaymentStatus::Paid,
        'payment_provider' => 'fake',
        'policy_accepted_at' => now(),
    ]);

    $this->actingAs($owner)
        ->get(route('entrepreneurship.mentors.bookings'))
        ->assertOk()
        ->assertSee('EMB-OWN')
        ->assertDontSee('EMB-OTHER');

    $this->actingAs($owner)
        ->get(route('entrepreneurship.mentors.booking.show', $own))
        ->assertOk()
        ->assertSee('EMB-OWN');

    expect(EntrepreneurshipAccessLog::query()->where('action', 'booking_viewed')->exists())->toBeTrue();

    $this->actingAs($other)
        ->get(route('entrepreneurship.mentors.booking.show', $own))
        ->assertNotFound();
});

test('linked mentor can view their booking and cancel is blocked while policy pending', function () {
    $mentorUser = User::factory()->create();
    [$mentor, $slot] = makePublishedMentorWithSlot($mentorUser);
    $owner = User::factory()->youthParticipant()->create();

    $booking = EntrepreneurshipMentorBooking::query()->create([
        'reference' => 'EMB-MENTOR',
        'mentor_id' => $mentor->id,
        'slot_id' => $slot->id,
        'entrepreneur_user_id' => $owner->id,
        'entrepreneur_name' => 'Owner',
        'entrepreneur_email' => $owner->email,
        'session_format' => 'video',
        'duration_minutes' => 60,
        'fee' => 25,
        'currency' => 'USD',
        'starts_at' => $slot->starts_at,
        'ends_at' => $slot->ends_at,
        'booking_status' => MentorBookingStatus::Confirmed,
        'payment_status' => MentorPaymentStatus::Paid,
        'payment_provider' => 'fake',
        'policy_accepted_at' => now(),
    ]);

    $this->actingAs($mentorUser)
        ->get(route('entrepreneurship.mentors.booking.show', $booking))
        ->assertOk()
        ->assertSee('pending ME2 policy approval', false);

    $this->actingAs($owner)
        ->from(route('entrepreneurship.mentors.booking.show', $booking))
        ->post(route('entrepreneurship.mentors.booking.cancel', $booking))
        ->assertRedirect()
        ->assertSessionHasErrors('policy');

    expect($booking->fresh()->booking_status)->toBe(MentorBookingStatus::Confirmed);
});

test('fake payment driver never requires card fields and confirms only when paid', function () {
    [$mentor, $slot] = makePublishedMentorWithSlot();

    $this->post(route('entrepreneurship.mentors.book.store', [$mentor, $slot]), [
        'entrepreneur_name' => 'Young Founder',
        'entrepreneur_email' => 'founder@example.com',
        'policy_accepted' => '1',
        'card_number' => '4111111111111111',
        'cvv' => '123',
    ])->assertRedirect();

    $booking = EntrepreneurshipMentorBooking::query()->first();
    $driver = PaymentGateway::driver('fake');

    $result = $driver->complete($booking, [
        'card_number' => '4111111111111111',
        'cvv' => '123',
        'outcome' => 'success',
    ]);

    expect($result['ok'])->toBeTrue()
        ->and($result['reference'])->toStartWith('FAKE-');
});

test('scheduled command sends mentorship session reminders once to entrepreneur and mentor', function () {
    Notification::fake();

    $mentorUser = User::factory()->create(['email' => 'mentor-remind@example.com']);
    [$mentor, $slot] = makePublishedMentorWithSlot();
    $mentor->update(['user_id' => $mentorUser->id]);

    $booking = EntrepreneurshipMentorBooking::query()->create([
        'reference' => 'EMB-REMIND',
        'mentor_id' => $mentor->id,
        'slot_id' => $slot->id,
        'entrepreneur_name' => 'Remind Me',
        'entrepreneur_email' => 'remind@example.com',
        'session_format' => 'video',
        'duration_minutes' => 60,
        'fee' => 25,
        'currency' => 'USD',
        'starts_at' => now()->addHours(12),
        'ends_at' => now()->addHours(13),
        'booking_status' => MentorBookingStatus::Confirmed,
        'payment_status' => MentorPaymentStatus::Paid,
        'payment_provider' => 'fake',
        'policy_accepted_at' => now(),
    ]);

    $this->artisan('entrepreneurship:send-mentor-session-reminders')
        ->assertSuccessful();

    Notification::assertSentOnDemand(EntrepreneurshipTemplateMailNotification::class, function ($notification, $channels, $notifiable) {
        return ($notifiable->routes['mail'] ?? null) === 'remind@example.com'
            && $notification->templateKey === 'mentor_session_reminder';
    });

    Notification::assertSentOnDemand(EntrepreneurshipTemplateMailNotification::class, function ($notification, $channels, $notifiable) {
        return ($notifiable->routes['mail'] ?? null) === 'mentor-remind@example.com'
            && $notification->templateKey === 'mentor_session_reminder_mentor';
    });

    expect($booking->fresh()->reminder_sent_at)->not->toBeNull();

    Notification::fake();

    $this->artisan('entrepreneurship:send-mentor-session-reminders')
        ->assertSuccessful();

    Notification::assertNothingSent();
});
