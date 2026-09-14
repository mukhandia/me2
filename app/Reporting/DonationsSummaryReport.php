<?php

namespace App\Reporting;

use App\Enums\DonationStatus;
use App\Enums\UserRole;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class DonationsSummaryReport extends AbstractReport
{
    public function key(): string
    {
        return 'donations-summary';
    }

    public function name(): string
    {
        return 'Donations summary';
    }

    public function description(): string
    {
        return 'Year-to-date donation totals by fund and frequency for completed gifts.';
    }

    public function allowedRoles(): array
    {
        return [UserRole::Admin->value, UserRole::Donor->value, UserRole::Sponsor->value];
    }

    public function generate(array $filters = []): array
    {
        $year = (int) ($filters['year'] ?? Carbon::now()->year);
        $user = $filters['user'] ?? null;

        $base = $this->baseQuery($year, $user instanceof User ? $user : null);

        $byFund = (clone $base)
            ->selectRaw('fund, currency, COUNT(*) as donation_count, SUM(amount) as total')
            ->groupBy('fund', 'currency')
            ->orderBy('fund')
            ->get()
            ->map(fn ($row) => [
                'fund' => $row->fund,
                'currency' => $row->currency,
                'donation_count' => (int) $row->donation_count,
                'total' => (float) $row->total,
            ])
            ->all();

        $byFrequency = (clone $base)
            ->selectRaw('frequency, currency, COUNT(*) as donation_count, SUM(amount) as total')
            ->groupBy('frequency', 'currency')
            ->orderBy('frequency')
            ->get()
            ->map(fn ($row) => [
                'frequency' => $row->frequency,
                'currency' => $row->currency,
                'donation_count' => (int) $row->donation_count,
                'total' => (float) $row->total,
            ])
            ->all();

        $totals = (clone $base)
            ->selectRaw('COUNT(*) as donation_count, COALESCE(SUM(amount), 0) as total')
            ->first();

        $currencies = (clone $base)
            ->distinct()
            ->orderBy('currency')
            ->pluck('currency')
            ->filter()
            ->values()
            ->all();

        $recent = (clone $base)
            ->with(['donor:id,name'])
            ->orderByDesc('donated_at')
            ->limit(10)
            ->get(['id', 'user_id', 'amount', 'currency', 'fund', 'frequency', 'donated_at', 'receipt_number'])
            ->map(fn (Donation $donation) => [
                'id' => $donation->id,
                'donor_name' => $donation->donor?->name ?? 'Guest',
                'amount' => (float) $donation->amount,
                'currency' => $donation->currency,
                'fund' => $donation->fund,
                'frequency' => $donation->frequency,
                'donated_at' => optional($donation->donated_at)?->toIso8601String(),
                'receipt_number' => $donation->receipt_number,
            ])
            ->all();

        $currency = count($currencies) === 1 ? $currencies[0] : ($currencies[0] ?? 'KES');

        return [
            'year' => $year,
            'currency' => $currency,
            'currencies' => $currencies,
            'donation_count' => (int) ($totals->donation_count ?? 0),
            'grand_total' => (float) ($totals->total ?? 0),
            'by_fund' => $byFund,
            'by_frequency' => $byFrequency,
            'recent' => $recent,
            'scoped' => $user instanceof User && ! $user->isAdmin(),
        ];
    }

    /**
     * @return Builder<Donation>
     */
    private function baseQuery(int $year, ?User $user): Builder
    {
        return Donation::query()
            ->where('status', DonationStatus::Completed->value)
            ->whereYear('donated_at', $year)
            ->when(
                $user && ! $user->isAdmin(),
                fn (Builder $query) => $query->where('user_id', $user->id),
            );
    }
}
