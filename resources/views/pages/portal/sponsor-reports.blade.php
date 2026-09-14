<x-layouts.dashboard
    title="Sponsorship Reports | ME2 Foundation"
    description="Download sponsorship progress reports for your matched children."
    role="Sponsor"
    :user-name="$user->name"
    :groups="$groups"
>
    <div>
        <p class="eyebrow text-primary">Account</p>
        <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">Sponsorship reports</h1>
        <p class="mt-3 max-w-2xl text-muted-foreground">Download a PDF progress report for each active or completed sponsorship.</p>
    </div>

    <x-dashboard.card title="Available reports">
        <ul class="space-y-4 text-sm">
            @forelse ($sponsorships as $sponsorship)
                <li class="flex flex-col gap-3 border-b border-border/60 pb-4 last:border-0 last:pb-0 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <p class="font-medium">{{ $sponsorship->child->full_name }}</p>
                        <p class="mt-1 text-muted-foreground">
                            {{ ucfirst($sponsorship->status) }}
                            · started {{ optional($sponsorship->started_at)->format('d M Y') ?? '—' }}
                        </p>
                    </div>
                    <a
                        href="{{ route('portal.sponsor.sponsorships.report', $sponsorship) }}"
                        class="inline-flex min-h-11 items-center justify-center rounded-full border border-border px-5 text-sm font-medium text-primary shrink-0 sm:border-0 sm:px-0"
                    >
                        Download report
                    </a>
                </li>
            @empty
                <li class="text-muted-foreground">
                    No downloadable sponsorship reports yet. Reports appear once a sponsorship is active.
                </li>
            @endforelse
        </ul>
    </x-dashboard.card>
</x-layouts.dashboard>
