<?php

namespace App\Payments;

use App\Enums\DonationStatus;
use App\Models\Donation;
use App\Payments\Mpesa\MpesaClient;
use Illuminate\Support\Str;
use RuntimeException;

class MpesaStkGateway implements PaymentGateway
{
    public function __construct(private MpesaClient $client) {}

    public function driver(): string
    {
        return 'mpesa';
    }

    public function createCheckout(Donation $donation, array $options = []): PaymentCheckoutResult
    {
        $phone = $options['phone'] ?? $donation->payer_phone;
        if (blank($phone)) {
            throw new RuntimeException('M-Pesa phone number is required.');
        }

        $normalized = MpesaClient::normalizePhone((string) $phone);
        $amount = (int) round((float) $donation->amount);

        if ($amount < 1) {
            throw new RuntimeException('Donation amount must be at least 1 KES.');
        }

        $stk = $this->client->stkPush([
            'amount' => $amount,
            'phone' => $normalized,
            'account_reference' => Str::limit(
                (string) config('payments.mpesa.account_reference', 'ME2 Foundation'),
                12,
                '',
            ),
            'transaction_desc' => Str::limit(
                $donation->fund ?: (string) config('payments.mpesa.transaction_desc', 'ME2 Donation'),
                13,
                '',
            ),
        ]);

        $checkoutRequestId = (string) ($stk['CheckoutRequestID'] ?? '');
        $merchantRequestId = (string) ($stk['MerchantRequestID'] ?? '');

        $donation->forceFill([
            'status' => DonationStatus::Pending->value,
            'payment_driver' => $this->driver(),
            'payer_phone' => $normalized,
            'merchant_request_id' => $merchantRequestId ?: null,
            'checkout_session_id' => $checkoutRequestId ?: null,
            'payment_reference' => $donation->payment_reference ?: 'mpesa_pending_'.$donation->id,
        ])->save();

        return new PaymentCheckoutResult(
            redirectUrl: route('give.pending', $donation),
            checkoutSessionId: $checkoutRequestId ?: null,
            paymentReference: $donation->payment_reference,
            message: $stk['CustomerMessage'] ?? 'Check your phone to complete the M-Pesa payment.',
        );
    }

    public function completeCheckout(Donation $donation, array $payload = []): Donation
    {
        if ($donation->status === DonationStatus::Completed->value) {
            return $donation;
        }

        if (isset($payload['ResultCode']) && (int) $payload['ResultCode'] !== 0) {
            $donation->markFailed($payload['ResultDesc'] ?? 'M-Pesa payment failed.');

            return $donation->fresh();
        }

        $receipt = $payload['MpesaReceiptNumber'] ?? $donation->payment_reference;
        if (is_string($receipt) && $receipt !== '') {
            $donation->payment_reference = $receipt;
        }

        $donation->markCompleted();

        return $donation->fresh();
    }

    public function handleWebhook(array $payload, ?string $signature = null): ?Donation
    {
        $callback = data_get($payload, 'Body.stkCallback', $payload['stkCallback'] ?? $payload);
        if (! is_array($callback)) {
            return null;
        }

        $checkoutRequestId = $callback['CheckoutRequestID'] ?? null;
        $merchantRequestId = $callback['MerchantRequestID'] ?? null;

        $donation = Donation::query()
            ->when($checkoutRequestId, fn ($q) => $q->where('checkout_session_id', $checkoutRequestId))
            ->when(! $checkoutRequestId && $merchantRequestId, fn ($q) => $q->where('merchant_request_id', $merchantRequestId))
            ->first();

        if (! $donation) {
            return null;
        }

        $meta = [];
        foreach (data_get($callback, 'CallbackMetadata.Item', []) as $item) {
            if (isset($item['Name'])) {
                $meta[$item['Name']] = $item['Value'] ?? null;
            }
        }

        return $this->completeCheckout($donation, [
            'ResultCode' => $callback['ResultCode'] ?? 1,
            'ResultDesc' => $callback['ResultDesc'] ?? null,
            'MpesaReceiptNumber' => $meta['MpesaReceiptNumber'] ?? null,
            'Amount' => $meta['Amount'] ?? null,
            'PhoneNumber' => $meta['PhoneNumber'] ?? null,
        ]);
    }
}
