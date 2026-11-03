<?php

namespace App\Comic\Payments;

use App\Comic\Payments\Models\PaymentSetting;
use Illuminate\Support\Facades\Schema;

class Currency
{
    public static function current(): string
    {
        if (Schema::hasTable('comic_payment_settings')) {
            $stored = PaymentSetting::query()->value('currency');

            if (is_string($stored) && strlen($stored) === 3) {
                return strtoupper($stored);
            }
        }

        return strtoupper((string) config('comic-payments.currency', 'KES'));
    }
}
