<?php

return [

    /*
    | CoMiC paid services reuse the donation module credentials
    | (config/payments.php) and wrap MpesaClient plus the Stripe HTTP API.
    | They do not write donation rows. See docs/PAYMENTS.md.
    */

    'currency' => env('COMIC_PAYMENT_CURRENCY', env('PAYMENT_CURRENCY', 'KES')),

    'mpesa_webhook_secret' => env('COMIC_MPESA_WEBHOOK_SECRET'),

    'mpesa_callback_url' => env('COMIC_MPESA_CALLBACK_URL'),

    'card_provider' => env('COMIC_CARD_PROVIDER', 'stripe'),

    'paystack_secret' => env('PAYSTACK_SECRET_KEY'),

    'flutterwave_secret' => env('FLUTTERWAVE_SECRET_KEY'),

    'flutterwave_hash' => env('FLUTTERWAVE_WEBHOOK_HASH'),

    'fake_enabled' => filter_var(env('COMIC_PAYMENT_FAKE', false), FILTER_VALIDATE_BOOL),

    'fake_secret' => env('COMIC_PAYMENT_FAKE_SECRET', 'testing'),

];
