<x-layouts.dashboard
    title="Donor home — ME2 Foundation"
    description="Your giving history and receipts."
    role="Donor"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header title="Donor home" description="Track completed gifts and download receipts." />

    <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">
        <x-dashboard.kpi-card label="Total given" :value="'KES '.number_format($totalGiven, 0)" delta="Completed gifts" icon="gift" />
        <x-dashboard.kpi-card label="Gifts recorded" :value="(string) $donations->total()" delta="All statuses" icon="credit-card" />
    </div>

    <x-dashboard.card title="Giving history">
        <div class="overflow-x-auto overscroll-x-contain [-webkit-overflow-scrolling:touch]">
            <table class="w-full min-w-[36rem] text-sm">
                <thead>
                    <tr class="border-b border-border text-left text-muted-foreground">
                        <th class="pb-3 pr-4">Date</th>
                        <th class="pb-3 pr-4">Fund</th>
                        <th class="pb-3 pr-4">Amount</th>
                        <th class="pb-3 pr-4">Status</th>
                        <th class="pb-3">Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($donations as $donation)
                        <tr class="border-b border-border/60">
                            <td class="py-3 pr-4">{{ optional($donation->donated_at)->format('d M Y') }}</td>
                            <td class="py-3 pr-4">{{ $donation->fund }}</td>
                            <td class="py-3 pr-4">KES {{ number_format((float) $donation->amount, 0) }}</td>
                            <td class="py-3 pr-4 capitalize">{{ $donation->status }}</td>
                            <td class="py-3">
                                @if ($donation->isPaid())
                                    <a class="text-primary underline" href="{{ route('give.receipt', $donation) }}">{{ $donation->receipt_number }}</a>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-muted-foreground">No gifts yet. <a href="{{ route('give') }}" class="text-primary underline">Give now</a>.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $donations->links() }}</div>
    </x-dashboard.card>
</x-layouts.dashboard>
