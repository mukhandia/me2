<?php

namespace App\Payments;

readonly class PaymentCheckoutResult
{
    public function __construct(
        public string $redirectUrl,
        public ?string $checkoutSessionId = null,
        public ?string $paymentReference = null,
        public ?string $message = null,
    ) {}
}
