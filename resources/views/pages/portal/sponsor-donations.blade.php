<x-layouts.dashboard
    title="Donation History | ME2 Foundation"
    description="Your recorded donations to ME2 Foundation."
    role="Sponsor"
    :user-name="$user->name"
    :groups="$groups"
>
    <div>
        <p class="eyebrow text-primary">Account</p>
        <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">Donation history</h1>
    </div>

    <x-dashboard.card title="Giving records">
        <div class="-mx-4 overflow-x-auto overscroll-x-contain px-4 sm:-mx-6 sm:px-6">
            <table class="w-full min-w-[36rem] border-collapse text-sm">
                <thead>
                    <tr class="border-b border-border text-left">
                        @foreach (['Date', 'Fund', 'Amount', 'Notes'] as $column)
                            <th scope="col" class="pb-3 pr-4 font-medium text-muted-foreground">{{ $column }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse ($donations as $donation)
                        <tr class="border-b border-border/60">
                            <td class="py-3.5 pr-4">{{ $donation->donated_at->format('d M Y') }}</td>
                            <td class="py-3.5 pr-4">{{ $donation->fund }}</td>
                            <td class="py-3.5 pr-4">{{ $donation->currency }} {{ number_format($donation->amount, 2) }}</td>
                            <td class="py-3.5 pr-4 text-muted-foreground">{{ $donation->notes ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-3.5 text-muted-foreground">No donations recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $donations->links() }}</div>
    </x-dashboard.card>
</x-layouts.dashboard>
