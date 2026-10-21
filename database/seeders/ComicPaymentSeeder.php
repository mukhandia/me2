<?php

namespace Database\Seeders;

use App\Comic\Payments\Currency;
use App\Comic\Payments\Models\Offering;
use App\Comic\Payments\Models\PaymentSetting;
use App\Comic\Payments\OfferingKind;
use Illuminate\Database\Seeder;

/**
 * Placeholder catalogue only. Prices stay at 0 until an administrator sets them.
 */
class ComicPaymentSeeder extends Seeder
{
    public function run(): void
    {
        PaymentSetting::query()->firstOrCreate([], ['currency' => 'KES']);

        $currency = Currency::current();
        $rows = [
            ['advanced-course', OfferingKind::AdvancedCourse, 'Advanced communication course', 'Optional professional training. The introductory assessment stays free.', null],
            ['certification-programme', OfferingKind::Certification, 'Certification programme', 'Optional certification fee for a course or programme.', null],
            ['consultancy-package', OfferingKind::Consultancy, 'Consultancy and technical support', 'Optional ME2 consultancy. A church can use CoMiC without buying this.', null],
            ['strategy-package', OfferingKind::Strategy, 'Communication strategy and digital transformation', 'Optional strategy and digital transformation support.', null],
            ['institutional-package', OfferingKind::Institutional, 'Denominational package', 'Optional package that covers seats for several churches.', 10],
            ['sponsored-training', OfferingKind::Sponsored, 'Sponsored training', 'A sponsor can pay for a number of churches or participants. Issue codes after the price is set.', 5],
            ['partnership-grant', OfferingKind::Grant, 'Strategic partnership', 'Non-transactional record for a grant or partnership. Not a checkout item.', null],
        ];

        foreach ($rows as $index => [$slug, $kind, $name, $summary, $seats]) {
            Offering::query()->updateOrCreate(['slug' => $slug], [
                'kind' => $kind,
                'name' => $name,
                'summary' => $summary,
                'currency' => $currency,
                'price_amount' => 0,
                'price_set' => false,
                'seats' => $seats,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }
    }
}
