<?php

$mpesaEnabled = filter_var(env('MPESA_ENABLED', false), FILTER_VALIDATE_BOOL);
$mpesaReady = $mpesaEnabled
    && filled(env('MPESA_CONSUMER_KEY'))
    && filled(env('MPESA_CONSUMER_SECRET'))
    && filled(env('MPESA_PASSKEY'))
    && filled(env('MPESA_SHORTCODE'));

$stripeReady = filled(env('STRIPE_KEY')) && filled(env('STRIPE_SECRET'));

$defaultDriver = match (true) {
    filled(env('PAYMENT_DRIVER')) => env('PAYMENT_DRIVER'),
    $mpesaReady => 'mpesa',
    $stripeReady => 'stripe',
    default => 'fake',
};

return [

    /*
    |--------------------------------------------------------------------------
    | Default payment driver
    |--------------------------------------------------------------------------
    |
    | Primary: mpesa (Safaricom Daraja STK Push) when MPESA_ENABLED + credentials.
    | Secondary: stripe (optional later). Local/tests: fake (no live network).
    |
    */

    'driver' => $defaultDriver,

    'currency' => env('PAYMENT_CURRENCY', 'KES'),

    'mpesa' => [
        'enabled' => $mpesaEnabled,
        'environment' => env('MPESA_ENVIRONMENT', 'sandbox'),
        'base_url' => rtrim(env('MPESA_BASE_URL', 'https://sandbox.safaricom.co.ke'), '/'),
        'consumer_key' => env('MPESA_CONSUMER_KEY'),
        'consumer_secret' => env('MPESA_CONSUMER_SECRET'),
        'passkey' => env('MPESA_PASSKEY'),
        'shortcode' => env('MPESA_SHORTCODE', '174379'),
        'transaction_type' => env('MPESA_TRANSACTION_TYPE', 'CustomerPayBillOnline'),
        /*
         * Public HTTPS URL Safaricom can reach (required for STK Push).
         * Do not rely on APP_URL when it is http://localhost — set explicitly:
         * MPESA_CALLBACK_URL=https://xxxx.ngrok-free.app/payments/mpesa/callback
         * Relative paths are invalid; MpesaClient validates before calling Daraja.
         */
        'callback_url' => env('MPESA_CALLBACK_URL') ?: (rtrim((string) env('APP_URL'), '/').'/payments/mpesa/callback'),
        'account_reference' => env('MPESA_ACCOUNT_REFERENCE', 'ME2 Foundation'),
        'transaction_desc' => env('MPESA_TRANSACTION_DESC', 'ME2 Donation'),
        'token_cache_key' => 'mpesa.oauth.token',
        'token_cache_seconds' => 3500,
    ],

    'stripe' => [
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
        'success_path' => '/give/success',
        'cancel_path' => '/give?cancelled=1',
    ],

    'fake' => [
        'auto_complete' => (bool) env('PAYMENT_FAKE_AUTO_COMPLETE', true),
    ],

];
