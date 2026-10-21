<?php

use App\Comic\Access\ComicRole;
use App\Comic\Payments\Models\AccessGrant;
use App\Comic\Payments\Models\Offering;
use App\Comic\Payments\Models\Order;
use App\Comic\Payments\Models\PartnershipGrant;
use App\Comic\Payments\Models\Voucher;
use App\Comic\Payments\RevenueReport;
use App\Geography\Models\ChurchPlacement;
use App\Geography\Models\Country;
use App\Geography\Models\Region;
use App\Mentorship\Models\SupportRequest;
use App\Models\AuditLog;
use App\Models\Learning\Course;
use App\Models\Learning\Enrollment;
use App\Notifications\Comic\SystemAnnouncementNotification;
use Database\Seeders\ComicPaymentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

test('seeded services have no real prices and free courses stay open', function () {
    $this->seed(ComicPaymentSeeder::class);

    expect(Offering::query()->where('price_set', true)->count())->toBe(0)
        ->and(Offering::query()->where('price_amount', '>', 0)->count())->toBe(0)
        ->and(Offering::query()->count())->toBe(7);

    $this->get(route('comic.services'))
        ->assertOk()
        ->assertSee('Price not set')
        ->assertSee('ME2 consultancy is optional and never required.');

    $course = Course::factory()->published()->create();
    $participant = comicRoleUser(ComicRole::Participant);

    $this->actingAs($participant)
        ->post(route('learning.courses.register', $course))
        ->assertRedirect();

    expect(Enrollment::query()->count())->toBe(1);
});

test('a paid course stays locked until the price is set and then enrols on payment', function () {
    $this->seed(ComicPaymentSeeder::class);
    $administrator = comicRoleUser(ComicRole::ComicAdministrator);
    $participant = comicRoleUser(ComicRole::Participant);
    $course = Course::factory()->published()->create(['title' => 'Studio practice']);
    $offering = Offering::query()->where('slug', 'advanced-course')->firstOrFail();

    $this->actingAs($participant)
        ->get(route('comic.payments.offerings.index'))
        ->assertNotFound();

    $this->actingAs($administrator)
        ->put(route('comic.payments.offerings.update', $offering), [
            'kind' => 'advanced_course',
            'name' => 'Advanced communication course',
            'summary' => 'Optional professional training.',
            'currency' => 'KES',
            'price_amount' => 0,
            'course_id' => $course->id,
            'is_active' => '1',
        ])
        ->assertRedirect();

    $course->refresh();
    expect($course->is_paid)->toBeTrue()->and($course->price_amount)->toBe(0);

    $this->actingAs($participant)
        ->post(route('learning.courses.register', $course))
        ->assertSessionHas('status');

    expect(Enrollment::query()->count())->toBe(0);

    $this->actingAs($administrator)
        ->put(route('comic.payments.offerings.update', $offering), [
            'kind' => 'advanced_course',
            'name' => 'Advanced communication course',
            'summary' => 'Optional professional training.',
            'currency' => 'KES',
            'price_amount' => 1800,
            'course_id' => $course->id,
            'is_active' => '1',
        ])
        ->assertRedirect();

    Notification::fake();

    $this->actingAs($participant)
        ->post(route('learning.courses.register', $course))
        ->assertRedirect(route('comic.checkout.show', $offering));

    $this->actingAs($participant)
        ->get(route('comic.checkout.show', $offering))
        ->assertOk()
        ->assertSee('value="manual"', false)
        ->assertSee('value="fake"', false)
        ->assertDontSee('value="mpesa"', false)
        ->assertDontSee('value="card"', false);

    $this->actingAs($participant)
        ->post(route('comic.checkout.store', $offering), ['driver' => 'fake'])
        ->assertRedirect();

    $order = Order::query()->firstOrFail();

    expect($order->status)->toBe('paid')
        ->and($order->amount)->toBe(1800)
        ->and($order->currency)->toBe('KES')
        ->and(Enrollment::query()->where('course_id', $course->id)->where('user_id', $participant->id)->count())->toBe(1)
        ->and(AccessGrant::query()->where('order_id', $order->id)->count())->toBe(1)
        ->and(AuditLog::query()->where('event', 'comic.payment.completed')->exists())->toBeTrue();

    Notification::assertSentTo($participant, SystemAnnouncementNotification::class);

    $this->actingAs($participant)
        ->get(route('comic.purchases.index'))
        ->assertOk()
        ->assertSee('Advanced communication course')
        ->assertSee('Paid');

    $this->actingAs($participant)
        ->get(route('comic.purchases.receipt', $order))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});

test('manual confirmation opens consultancy and mpesa webhooks are signed and idempotent', function () {
    $this->seed(ComicPaymentSeeder::class);
    $administrator = comicRoleUser(ComicRole::ComicAdministrator);
    $church = comicChurch('Grace Chapel');
    $consultancy = Offering::query()->where('slug', 'consultancy-package')->firstOrFail();

    $consultancy->update([
        'price_amount' => 2500,
        'price_set' => true,
    ]);

    Notification::fake();

    $this->actingAs($administrator)
        ->post(route('comic.checkout.store', $consultancy), [
            'driver' => 'manual',
            'church_id' => $church->id,
            'details' => 'Optional strategy help',
        ])
        ->assertRedirect();

    $manual = Order::query()->firstOrFail();
    expect($manual->status)->toBe('pending')->and(SupportRequest::query()->count())->toBe(0);

    $this->actingAs($administrator)
        ->post(route('comic.payments.orders.confirm', $manual))
        ->assertRedirect();

    expect($manual->fresh()->status)->toBe('paid')
        ->and(SupportRequest::query()->where('church_id', $church->id)->count())->toBe(1);

    $course = Course::factory()->published()->create();
    $advanced = Offering::query()->where('slug', 'advanced-course')->firstOrFail();
    $advanced->update([
        'price_amount' => 900,
        'price_set' => true,
        'course_id' => $course->id,
    ]);
    $course->forceFill(['is_paid' => true, 'price_amount' => 900])->save();

    config([
        'payments.mpesa.enabled' => true,
        'payments.mpesa.consumer_key' => 'key',
        'payments.mpesa.consumer_secret' => 'secret',
        'payments.mpesa.passkey' => 'pass',
        'payments.mpesa.shortcode' => '174379',
        'payments.mpesa.base_url' => 'https://sandbox.safaricom.co.ke',
        'comic-payments.mpesa_webhook_secret' => 'hook-secret',
        'comic-payments.mpesa_callback_url' => 'https://example.com/comic/payments/mpesa/callback?token=hook-secret',
    ]);

    Http::fake([
        'https://sandbox.safaricom.co.ke/oauth/v1/generate*' => Http::response(['access_token' => 'tok']),
        'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest' => Http::response([
            'ResponseCode' => '0',
            'CheckoutRequestID' => 'ws_CO_1',
            'MerchantRequestID' => 'mr_1',
            'CustomerMessage' => 'Success. Request accepted for processing',
        ]),
    ]);

    $this->actingAs($administrator)
        ->post(route('comic.checkout.store', $advanced), [
            'driver' => 'mpesa',
            'phone' => '0712345678',
        ])
        ->assertRedirect();

    $mpesa = Order::query()->where('driver', 'mpesa')->firstOrFail();
    expect($mpesa->status)->toBe('pending')->and($mpesa->checkout_id)->toBe('ws_CO_1');

    $callback = [
        'Body' => [
            'stkCallback' => [
                'CheckoutRequestID' => 'ws_CO_1',
                'ResultCode' => 0,
                'ResultDesc' => 'The service request is processed successfully.',
                'CallbackMetadata' => [
                    'Item' => [
                        ['Name' => 'MpesaReceiptNumber', 'Value' => 'ABC123'],
                    ],
                ],
            ],
        ],
    ];

    $this->postJson(route('comic.payments.mpesa.callback'), $callback)->assertUnauthorized();

    $this->postJson(route('comic.payments.mpesa.callback', ['token' => 'hook-secret']), $callback)->assertOk();
    $this->postJson(route('comic.payments.mpesa.callback', ['token' => 'hook-secret']), $callback)->assertOk();

    expect($mpesa->fresh()->status)->toBe('paid')
        ->and($mpesa->fresh()->provider_reference)->toBe('ABC123')
        ->and(Enrollment::query()->where('course_id', $course->id)->count())->toBe(1);
});

test('a sponsor code enrols one seat and revenue ignores grants and voucher redemptions', function () {
    $this->seed(ComicPaymentSeeder::class);
    $administrator = comicRoleUser(ComicRole::ComicAdministrator);
    $participant = comicRoleUser(ComicRole::Participant);
    $country = Country::query()->create(['name' => 'Kenya', 'iso_code' => 'KE']);
    $region = Region::query()->create(['country_id' => $country->id, 'name' => 'Coast']);
    $church = comicChurch('Coast Chapel');
    ChurchPlacement::query()->create(['church_id' => $church->id, 'region_id' => $region->id]);

    $course = Course::factory()->published()->create();
    $sponsored = Offering::query()->where('slug', 'sponsored-training')->firstOrFail();
    $sponsored->update([
        'price_amount' => 4000,
        'price_set' => true,
        'seats' => 1,
        'course_id' => $course->id,
        'currency' => 'KES',
    ]);

    $institutional = Offering::query()->where('slug', 'institutional-package')->firstOrFail();
    $institutional->update(['price_amount' => 10000, 'price_set' => true, 'seats' => 8]);

    Notification::fake();

    $this->actingAs($administrator)
        ->post(route('comic.checkout.store', $sponsored), [
            'driver' => 'fake',
            'church_id' => $church->id,
        ])
        ->assertRedirect();

    $voucher = Voucher::query()->firstOrFail();
    expect($voucher->seats_total)->toBe(1)->and(Enrollment::query()->count())->toBe(0);

    $this->actingAs($participant)
        ->post(route('comic.vouchers.redeem'), ['code' => $voucher->code, 'church_id' => $church->id])
        ->assertRedirect();

    expect(Enrollment::query()->where('user_id', $participant->id)->count())->toBe(1)
        ->and($voucher->fresh()->seats_used)->toBe(1);

    $this->actingAs($participant)
        ->post(route('comic.vouchers.redeem'), ['code' => $voucher->code])
        ->assertSessionHasErrors('code');

    $this->actingAs($administrator)
        ->post(route('comic.checkout.store', $institutional), [
            'driver' => 'fake',
            'church_id' => $church->id,
        ])
        ->assertRedirect();

    expect(AccessGrant::query()->where('offering_id', $institutional->id)->firstOrFail()->seats)->toBe(8);

    $this->actingAs($administrator)
        ->post(route('comic.payments.grants.store'), [
            'partner_name' => 'Hope Trust',
            'title' => 'County training grant',
            'amount' => 9000,
            'currency' => 'KES',
            'churches_covered' => 3,
        ])
        ->assertRedirect();

    expect(PartnershipGrant::query()->count())->toBe(1);

    $report = app(RevenueReport::class)->build(null);

    expect($report['total'])->toBe(14000)
        ->and(collect($report['by_region'])->firstWhere('label', 'Coast')['amount'])->toBe(14000)
        ->and(collect($report['by_month']))->not->toBeEmpty()
        ->and(collect($report['grants'])->sum('amount'))->toBe(9000);

    $this->actingAs($administrator)
        ->get(route('comic.payments.revenue'))
        ->assertOk()
        ->assertSee('Coast')
        ->assertSee('Hope Trust')
        ->assertSee('14,000');
});

test('card webhooks verify the stripe signature', function () {
    $this->seed(ComicPaymentSeeder::class);
    $administrator = comicRoleUser(ComicRole::ComicAdministrator);
    $offering = Offering::query()->where('slug', 'certification-programme')->firstOrFail();
    $offering->update(['price_amount' => 500, 'price_set' => true]);

    $order = Order::query()->create([
        'number' => 'COM-TEST-CARD',
        'user_id' => $administrator->id,
        'offering_id' => $offering->id,
        'currency' => 'KES',
        'amount' => 500,
        'status' => 'pending',
        'driver' => 'card',
        'checkout_id' => 'cs_test_1',
    ]);

    config([
        'payments.stripe.webhook_secret' => 'whsec_test',
        'comic-payments.card_provider' => 'stripe',
    ]);

    $payload = [
        'id' => 'evt_card_1',
        'type' => 'checkout.session.completed',
        'data' => [
            'object' => [
                'id' => 'cs_test_1',
                'client_reference_id' => (string) $order->id,
                'payment_intent' => 'pi_123',
                'metadata' => ['order_id' => (string) $order->id],
            ],
        ],
    ];
    $body = json_encode($payload);
    $timestamp = (string) time();
    $signature = hash_hmac('sha256', $timestamp.'.'.$body, 'whsec_test');

    $this->call('POST', route('comic.payments.card.webhook'), [], [], [], [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_ACCEPT' => 'application/json',
    ], $body)->assertUnauthorized();

    Notification::fake();

    $this->call('POST', route('comic.payments.card.webhook'), [], [], [], [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_ACCEPT' => 'application/json',
        'HTTP_STRIPE_SIGNATURE' => 't='.$timestamp.',v1='.$signature,
    ], $body)->assertOk();

    expect($order->fresh()->status)->toBe('paid')
        ->and($order->fresh()->provider_reference)->toBe('pi_123');
});
