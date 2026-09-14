<?php

namespace App\Payments;

use App\Enums\DonationStatus;
use App\Models\Donation;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class FakePaymentGateway implements PaymentGateway
{
    public function driver(): string
    {
        return 'fake';
    }

    public function createCheckout(Donation $donation, array $options = []): PaymentCheckoutResult
    {
        $reference = $donation->payment_reference ?: 'fake_'.Str::lower(Str::random(24));

        $donation->forceFill([
            'status' => DonationStatus::Pending->value,
            'payment_driver' => $this->driver(),
            'payment_reference' => $reference,
            'checkout_session_id' => 'fake_cs_'.$donation->id.'_'.Str::lower(Str::random(8)),
        ])->save();

        if (config('payments.fake.auto_complete', true)) {
            $this->completeCheckout($donation->fresh());

            return new PaymentCheckoutResult(
                redirectUrl: route('give.success', $donation),
                checkoutSessionId: $donation->checkout_session_id,
                paymentReference: $reference,
            );
        }

        $confirmUrl = URL::temporarySignedRoute(
            'payments.fake.confirm',
            now()->addHour(),
            ['donation' => $donation->id],
        );

        return new PaymentCheckoutResult(
            redirectUrl: $confirmUrl,
            checkoutSessionId: $donation->checkout_session_id,
            paymentReference: $reference,
        );
    }

    public function completeCheckout(Donation $donation, array $payload = []): Donation
    {
        if ($donation->status === DonationStatus::Completed->value) {
            return $donation;
        }

        $donation->markCompleted();

        return $donation->fresh();
    }

    public function handleWebhook(array $payload, ?string $signature = null): ?Donation
    {
        $id = $payload['donation_id'] ?? null;
        if (! $id) {
            return null;
        }

        $donation = Donation::query()->find($id);
        if (! $donation) {
            return null;
        }

        return $this->completeCheckout($donation, $payload);
    }
}
