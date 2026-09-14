<x-layouts.dashboard
    title="Sponsors — ME2 Foundation"
    description="Active and registered sponsors."
    role="Administrator"
    :user-name="$user->name"
    :groups="$groups"
>
    <div>
        <p class="eyebrow text-primary">Programmes</p>
        <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">Sponsors</h1>
    </div>

    <x-dashboard.card title="Sponsor directory">
        <div class="-mx-4 overflow-x-auto overscroll-x-contain px-4 sm:-mx-6 sm:px-6">
            <table class="w-full min-w-[40rem] border-collapse text-sm">
                <thead>
                    <tr class="border-b border-border text-left">
                        @foreach (['Name', 'Email', 'Sponsorships', 'Donations', 'Total given'] as $column)
                            <th scope="col" class="pb-3 pr-4 font-medium text-muted-foreground">{{ $column }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sponsors as $sponsor)
                        <tr class="border-b border-border/60">
                            <td class="py-3.5 pr-4">{{ $sponsor->name }}</td>
                            <td class="py-3.5 pr-4">{{ $sponsor->email }}</td>
                            <td class="py-3.5 pr-4">{{ $sponsor->sponsorships_count }}</td>
                            <td class="py-3.5 pr-4">{{ $sponsor->donations_count }}</td>
                            <td class="py-3.5 pr-4">KES {{ number_format((float) $sponsor->donations_sum_amount, 0) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $sponsors->links() }}</div>
    </x-dashboard.card>
</x-layouts.dashboard>
