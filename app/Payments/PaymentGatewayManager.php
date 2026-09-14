<?php

namespace App\Payments;

use InvalidArgumentException;

class PaymentGatewayManager
{
    public function __construct(
        private FakePaymentGateway $fake,
        private MpesaStkGateway $mpesa,
        private StripeCheckoutGateway $stripe,
    ) {}

    public function driver(?string $name = null): PaymentGateway
    {
        $name ??= (string) config('payments.driver', 'fake');

        return match ($name) {
            'fake' => $this->fake,
            'mpesa' => $this->mpesa,
            'stripe' => $this->stripe,
            default => throw new InvalidArgumentException("Unsupported payment driver [{$name}]."),
        };
    }

    public function default(): PaymentGateway
    {
        return $this->driver();
    }
}
