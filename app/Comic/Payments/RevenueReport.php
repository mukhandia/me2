<?php

namespace App\Comic\Payments;

use App\Comic\Payments\Models\Order;
use App\Comic\Payments\Models\PartnershipGrant;
use App\Geography\Models\Region;
use Illuminate\Support\Facades\DB;

class RevenueReport
{
    /**
     * @param  list<int>|null  $churchIds
     * @return array{
     *     currency: string,
     *     total: int,
     *     by_offering: list<array{label: string, orders: int, amount: int}>,
     *     by_month: list<array{label: string, orders: int, amount: int}>,
     *     by_region: list<array{label: string, orders: int, amount: int}>,
     *     grants: list<array{partner: string, title: string, amount: int, currency: string, churches: int}>
     * }
     */
    public function build(?array $churchIds = null): array
    {
        $query = Order::query()
            ->where('status', 'paid')
            ->where('amount', '>', 0)
            ->where('driver', '!=', 'voucher');

        if ($churchIds !== null) {
            $query->whereIn('church_id', $churchIds === [] ? [0] : $churchIds);
        }

        $rows = $query->get(['id', 'offering_id', 'region_id', 'amount', 'currency', 'paid_at']);
        $currency = $rows->first()?->currency ?: Currency::current();

        $offerings = DB::table('comic_offerings')
            ->whereIn('id', $rows->pluck('offering_id')->filter()->unique())
            ->pluck('name', 'id');

        $byOffering = $rows->groupBy('offering_id')->map(function ($group, $id) use ($offerings) {
            return [
                'label' => (string) ($offerings[$id] ?? __('Service')),
                'orders' => $group->count(),
                'amount' => (int) $group->sum('amount'),
            ];
        })->values()->all();

        $byMonth = $rows->groupBy(fn (Order $order) => $order->paid_at?->format('Y-m') ?? __('Undated'))
            ->map(fn ($group, $label) => [
                'label' => (string) $label,
                'orders' => $group->count(),
                'amount' => (int) $group->sum('amount'),
            ])->values()->all();

        $regionNames = Region::query()->whereIn('id', $rows->pluck('region_id')->filter()->unique())->pluck('name', 'id');
        $byRegion = $rows->groupBy(fn (Order $order) => $order->region_id ?: 0)
            ->map(function ($group, $id) use ($regionNames) {
                return [
                    'label' => $id ? (string) ($regionNames[$id] ?? __('Region')) : __('Unplaced'),
                    'orders' => $group->count(),
                    'amount' => (int) $group->sum('amount'),
                ];
            })->values()->all();

        $grants = PartnershipGrant::query()->latest('id')->get()->map(fn (PartnershipGrant $grant) => [
            'partner' => $grant->partner_name,
            'title' => $grant->title,
            'amount' => (int) $grant->amount,
            'currency' => $grant->currency,
            'churches' => (int) $grant->churches_covered,
        ])->all();

        return [
            'currency' => $currency,
            'total' => (int) $rows->sum('amount'),
            'by_offering' => $byOffering,
            'by_month' => $byMonth,
            'by_region' => $byRegion,
            'grants' => $grants,
        ];
    }
}
