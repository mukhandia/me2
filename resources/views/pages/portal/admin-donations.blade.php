<x-layouts.dashboard
    title="Donations — ME2 Foundation"
    description="Record and review donations."
    role="Administrator"
    :user-name="$user->name"
    :groups="$groups"
>
    <div>
        <p class="eyebrow text-primary">Programmes</p>
        <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">Donations</h1>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <x-dashboard.card title="Record donation">
            <form method="POST" action="{{ route('portal.admin.donations.store') }}" class="space-y-4">
                @csrf
                <x-ui.select id="donation-user_id" name="user_id" label="Sponsor" required>
                    <option value="">Select sponsor</option>
                    @foreach ($sponsors as $sponsor)
                        <option value="{{ $sponsor->id }}">{{ $sponsor->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input id="donation-amount" name="amount" type="number" label="Amount" step="0.01" min="1" placeholder="0.00" required />
                <x-ui.select id="donation-fund" name="fund" label="Fund" required>
                    <option>Monthly sponsorship</option>
                    <option>Education fund</option>
                    <option>General Foundation Fund</option>
                </x-ui.select>
                <x-ui.input id="donation-notes" name="notes" label="Notes" placeholder="Optional notes" />
                <button type="submit" class="min-h-11 w-full rounded-full bg-primary px-5 text-sm text-primary-foreground">Save donation</button>
            </form>
        </x-dashboard.card>

        <x-dashboard.card title="Recent donations" class="xl:col-span-2">
            <div class="-mx-4 overflow-x-auto overscroll-x-contain px-4 sm:-mx-6 sm:px-6">
                <table class="w-full min-w-[36rem] border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-border text-left">
                            @foreach (['Date', 'Sponsor', 'Fund', 'Amount'] as $column)
                                <th scope="col" class="pb-3 pr-4 font-medium text-muted-foreground">{{ $column }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($donations as $donation)
                            <tr class="border-b border-border/60">
                                <td class="py-3.5 pr-4">{{ $donation->donated_at->format('d M Y') }}</td>
                                <td class="py-3.5 pr-4">{{ $donation->donor?->name }}</td>
                                <td class="py-3.5 pr-4">{{ $donation->fund }}</td>
                                <td class="py-3.5 pr-4">{{ $donation->currency }} {{ number_format($donation->amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $donations->links() }}</div>
        </x-dashboard.card>
    </div>
</x-layouts.dashboard>
