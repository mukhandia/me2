<?php

use App\Enums\DonationStatus;
use App\Models\Donation;
use App\Payments\Mpesa\MpesaClient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use RuntimeException;

uses(RefreshDatabase::class);

test('donation completes end to end and generates a receipt', function () {
    config(['payments.driver' => 'fake', 'payments.fake.auto_complete' => true]);

    $response = $this->post(route('give.store'), [
        'amount' => 2500,
        'fund' => 'Education',
        'frequency' => 'one-time',
        'name' => 'Aisha Hassan',
        'email' => 'aisha.give@example.com',
        'phone' => '0712345678',
    ]);

    $donation = Donation::query()->latest('id')->first();
    expect($donation)->not->toBeNull();

    $response->assertRedirect(route('give.success', $donation));

    $donation->refresh();
    expect($donation->status)->toBe(DonationStatus::Completed->value)
        ->and($donation->receipt_number)->not->toBeEmpty()
        ->and($donation->isPaid())->toBeTrue();

    $this->get(route('give.receipt', $donation))
        ->assertOk()
        ->assertSee($donation->receipt_number)
        ->assertSee('2,500.00');

    $download = $this->get(route('give.receipt', ['donation' => $donation, 'download' => 1]))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf')
        ->assertHeader('content-disposition');

    expect($download->headers->get('content-disposition'))
        ->toContain($donation->receipt_number)
        ->toContain('.pdf')
        ->and($download->getContent())->toStartWith('%PDF');
});

test('mpesa stk push callback marks donation paid with receipt', function () {
    config([
        'payments.driver' => 'mpesa',
        'payments.mpesa.enabled' => true,
        'payments.mpesa.base_url' => 'https://sandbox.safaricom.co.ke',
        'payments.mpesa.consumer_key' => 'test-key',
        'payments.mpesa.consumer_secret' => 'test-secret',
        'payments.mpesa.passkey' => 'test-passkey',
        'payments.mpesa.shortcode' => '174379',
        'payments.mpesa.callback_url' => 'https://xxxx.ngrok-free.app/payments/mpesa/callback',
    ]);

    Http::fake([
        'https://sandbox.safaricom.co.ke/oauth/v1/generate*' => Http::response([
            'access_token' => 'test-token',
            'expires_in' => '3599',
        ], 200),
        'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest' => Http::response([
            'MerchantRequestID' => 'mr-100',
            'CheckoutRequestID' => 'ws_CO_123',
            'ResponseCode' => '0',
            'ResponseDescription' => 'Success. Request accepted for processing',
            'CustomerMessage' => 'Success. Request accepted for processing',
        ], 200),
    ]);

    $this->post(route('give.store'), [
        'amount' => 1000,
        'fund' => 'General Foundation Fund',
        'frequency' => 'one-time',
        'name' => 'Mpesa Donor',
        'email' => 'mpesa.donor@example.com',
        'phone' => '254712345678',
    ])->assertRedirect();

    $donation = Donation::query()->latest('id')->first();
    expect($donation->status)->toBe(DonationStatus::Pending->value)
        ->and($donation->checkout_session_id)->toBe('ws_CO_123')
        ->and($donation->payment_driver)->toBe('mpesa');

    $this->postJson(route('payments.mpesa.callback'), [
        'Body' => [
            'stkCallback' => [
                'MerchantRequestID' => 'mr-100',
                'CheckoutRequestID' => 'ws_CO_123',
                'ResultCode' => 0,
                'ResultDesc' => 'The service request is processed successfully.',
                'CallbackMetadata' => [
                    'Item' => [
                        ['Name' => 'Amount', 'Value' => 1000],
                        ['Name' => 'MpesaReceiptNumber', 'Value' => 'NLJ7RT61SV'],
                        ['Name' => 'PhoneNumber', 'Value' => 254712345678],
                    ],
                ],
            ],
        ],
    ])->assertOk();

    $donation->refresh();
    expect($donation->status)->toBe(DonationStatus::Completed->value)
        ->and($donation->payment_reference)->toBe('NLJ7RT61SV')
        ->and($donation->receipt_number)->not->toBeEmpty();

    $this->get(route('give.receipt', $donation))
        ->assertOk()
        ->assertSee('NLJ7RT61SV')
        ->assertSee($donation->receipt_number);
});

test('mpesa phone normalization accepts local formats', function () {
    expect(MpesaClient::normalizePhone('0712 345 678'))->toBe('254712345678')
        ->and(MpesaClient::normalizePhone('712345678'))->toBe('254712345678');
});

test('mpesa rejects non-public callback urls before stk push', function () {
    foreach ([
        '',
        '/payments/mpesa/callback',
        'http://localhost:8000/payments/mpesa/callback',
        'https://127.0.0.1/payments/mpesa/callback',
        'https://app.test/payments/mpesa/callback',
    ] as $url) {
        expect(fn () => MpesaClient::assertPublicHttpsCallbackUrl($url))
            ->toThrow(RuntimeException::class);
    }

    expect(fn () => MpesaClient::assertPublicHttpsCallbackUrl('https://xxxx.ngrok-free.app/payments/mpesa/callback'))
        ->not->toThrow(RuntimeException::class);
});

test('mpesa stk push fails clearly when callback url is localhost', function () {
    config([
        'payments.driver' => 'mpesa',
        'payments.mpesa.enabled' => true,
        'payments.mpesa.base_url' => 'https://sandbox.safaricom.co.ke',
        'payments.mpesa.consumer_key' => 'test-key',
        'payments.mpesa.consumer_secret' => 'test-secret',
        'payments.mpesa.passkey' => 'test-passkey',
        'payments.mpesa.shortcode' => '174379',
        'payments.mpesa.callback_url' => 'http://localhost:8000/payments/mpesa/callback',
    ]);

    Http::fake();

    $this->from(route('give'))
        ->post(route('give.store'), [
            'amount' => 500,
            'fund' => 'General Foundation Fund',
            'frequency' => 'one-time',
            'name' => 'Local Donor',
            'email' => 'local.donor@example.com',
            'phone' => '0712345678',
        ])
        ->assertRedirect(route('give'))
        ->assertSessionHasErrors('payment');

    Http::assertNothingSent();
});
