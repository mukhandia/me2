@php
    $chartData = collect($data['by_fund'] ?? [])
        ->map(fn (array $row) => [
            'label' => $row['fund'],
            'value' => (float) $row['total'],
        ])
        ->values()
        ->all();
    $currency = $data['currency'] ?? 'KES';
    $hasDonations = ($data['donation_count'] ?? 0) > 0;
@endphp

<div class="grid gap-4 sm:grid-cols-2 sm:gap-6 xl:grid-cols-3">
    <x-dashboard.kpi-card
        label="Year"
        :value="(string) ($data['year'] ?? now()->year)"
        :delta="$data['scoped'] ?? false ? 'Your gifts only' : 'All completed gifts'"
        icon="calendar-check"
    />
    <x-dashboard.kpi-card
        label="Total raised"
        :value="$currency.' '.number_format((float) ($data['grand_total'] ?? 0), 0)"
        delta="Year to date"
        icon="coins"
    />
    <x-dashboard.kpi-card
        label="Completed gifts"
        :value="(string) ($data['donation_count'] ?? 0)"
        delta="Paid donations only"
        icon="gift"
    />
</div>

@if (! $hasDonations)
    <x-ui.alert class="mt-6">No donations yet for {{ $data['year'] ?? now()->year }}.</x-ui.alert>
@else
    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <x-ui.card title="By fund" class="xl:col-span-2">
            @if (count($chartData) > 0)
                <x-dashboard.bar-chart
                    caption="Completed {{ $currency }} totals by fund (YTD)"
                    :data="$chartData"
                />
            @endif

            <div class="mt-6 overflow-x-auto overscroll-x-contain [-webkit-overflow-scrolling:touch]">
                <table class="w-full min-w-[28rem] text-left text-sm">
                    <thead>
                        <tr class="border-b border-border text-muted-foreground">
                            <th class="pb-3 pr-4 font-medium">Fund</th>
                            <th class="pb-3 pr-4 font-medium">Gifts</th>
                            <th class="pb-3 font-medium">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['by_fund'] as $row)
                            <tr class="border-b border-border/70">
                                <td class="py-3 pr-4">{{ $row['fund'] }}</td>
                                <td class="py-3 pr-4">{{ $row['donation_count'] }}</td>
                                <td class="py-3">{{ $row['currency'] }} {{ number_format((float) $row['total'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        <x-ui.card title="By frequency">
            <div class="overflow-x-auto overscroll-x-contain [-webkit-overflow-scrolling:touch]">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-border text-muted-foreground">
                            <th class="pb-3 pr-4 font-medium">Type</th>
                            <th class="pb-3 pr-4 font-medium">Gifts</th>
                            <th class="pb-3 font-medium">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data['by_frequency'] as $row)
                            <tr class="border-b border-border/70">
                                <td class="py-3 pr-4 capitalize">{{ str_replace('-', ' ', $row['frequency']) }}</td>
                                <td class="py-3 pr-4">{{ $row['donation_count'] }}</td>
                                <td class="py-3">{{ $row['currency'] }} {{ number_format((float) $row['total'], 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-3 text-muted-foreground">No frequency breakdown.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    </div>

    <x-ui.card title="Recent donations" class="mt-6">
        <div class="overflow-x-auto overscroll-x-contain [-webkit-overflow-scrolling:touch]">
            <table class="w-full min-w-[40rem] text-left text-sm">
                <thead>
                    <tr class="border-b border-border text-muted-foreground">
                        <th class="pb-3 pr-4 font-medium">Date</th>
                        <th class="pb-3 pr-4 font-medium">Donor</th>
                        <th class="pb-3 pr-4 font-medium">Fund</th>
                        <th class="pb-3 pr-4 font-medium">Type</th>
                        <th class="pb-3 font-medium">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data['recent'] as $donation)
                        <tr class="border-b border-border/70">
                            <td class="py-3 pr-4">
                                {{ $donation['donated_at'] ? \Illuminate\Support\Carbon::parse($donation['donated_at'])->format('d M Y') : '—' }}
                            </td>
                            <td class="py-3 pr-4">{{ $donation['donor_name'] }}</td>
                            <td class="py-3 pr-4">{{ $donation['fund'] }}</td>
                            <td class="py-3 pr-4 capitalize">{{ str_replace('-', ' ', $donation['frequency']) }}</td>
                            <td class="py-3">{{ $donation['currency'] }} {{ number_format((float) $donation['amount'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-ui.card>
@endif
