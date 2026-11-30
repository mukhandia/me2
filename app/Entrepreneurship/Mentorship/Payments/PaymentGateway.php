<?php

namespace App\Entrepreneurship\Mentorship\Payments;

use App\Entrepreneurship\Models\EntrepreneurshipMentorshipSetting;

final class PaymentGateway
{
    public static function driver(?string $name = null): PaymentDriver
    {
        $settings = EntrepreneurshipMentorshipSetting::current();
        $name ??= $settings['payment_driver'] ?? 'fake';

        return match ($name) {
            'manual' => new ManualPaymentDriver,
            default => new FakePaymentDriver,
        };
    }
}
