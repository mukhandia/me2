<?php

namespace App\Payments;

use App\Models\Donation;

interface PaymentGateway
{
    public function driver(): string;

    /**
     * Begin checkout and return a redirect URL for the payer.
     */
    public function createCheckout(Donation $donation, array $options = []): PaymentCheckoutResult;

    /**
     * Mark a donation paid when the gateway confirms success (redirect or webhook).
     */
    public function completeCheckout(Donation $donation, array $payload = []): Donation;

    /**
     * Verify and apply an inbound webhook payload. Returns the affected donation when known.
     */
    public function handleWebhook(array $payload, ?string $signature = null): ?Donation;
}
