@php
    /** @var \App\Models\Church $church */
    /** @var array<string, string> $channelLabels */
    /** @var array<string, bool> $channels */
@endphp

<x-layouts.dashboard
    title="Church CoMiC Profile | ME2 Foundation"
    description="Your Church CoMiC Profile generated from registration."
    role="Church"
    :user-name="$user->name"
    :groups="$groups"
>
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <p class="eyebrow text-primary">Church CoMiC Profile</p>
            <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">{{ $church->name }}</h1>
            <p class="mt-2 text-sm text-muted-foreground">
                Generated {{ $church->registered_at?->format('d M Y') ?? '—' }}
                · {{ $church->denomination }}
            </p>
        </div>
        <a
            href="{{ route('portal.church.profile.edit') }}"
            class="inline-flex min-h-11 items-center rounded-full bg-primary px-6 text-sm font-medium text-primary-foreground transition-transform hover:-translate-y-0.5"
        >
            Edit profile
        </a>
    </div>

    <x-dashboard.card title="Church information">
        <dl class="grid gap-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-muted-foreground">Church name</dt>
                <dd class="mt-1 font-medium">{{ $church->name }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Denomination / church family</dt>
                <dd class="mt-1 font-medium">{{ $church->denomination ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Country</dt>
                <dd class="mt-1 font-medium">{{ $church->country ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">County</dt>
                <dd class="mt-1 font-medium">{{ $church->county ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Region</dt>
                <dd class="mt-1 font-medium">{{ $church->region ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Town</dt>
                <dd class="mt-1 font-medium">{{ $church->town ?: '—' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-muted-foreground">Physical location</dt>
                <dd class="mt-1 font-medium">{{ $church->location ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Website</dt>
                <dd class="mt-1 font-medium">
                    @if ($church->website)
                        <a href="{{ $church->website }}" class="text-primary underline" target="_blank" rel="noopener noreferrer">{{ $church->website }}</a>
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Main email</dt>
                <dd class="mt-1 font-medium">{{ $church->email ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Telephone</dt>
                <dd class="mt-1 font-medium">{{ $church->phone ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Congregations</dt>
                <dd class="mt-1 font-medium">{{ $church->congregations_count ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Approximate membership</dt>
                <dd class="mt-1 font-medium">{{ $church->membership_approx !== null ? number_format($church->membership_approx) : '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Main contact person</dt>
                <dd class="mt-1 font-medium">{{ $church->contact_person ?: '—' }}</dd>
            </div>
        </dl>
    </x-dashboard.card>

    <x-dashboard.card title="Leadership information">
        <dl class="grid gap-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-muted-foreground">Senior / lead pastor</dt>
                <dd class="mt-1 font-medium">{{ $church->senior_pastor ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Pastor contact</dt>
                <dd class="mt-1 font-medium">{{ $church->senior_pastor_contact ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Communication lead</dt>
                <dd class="mt-1 font-medium">{{ $church->communication_lead ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Communication lead contact</dt>
                <dd class="mt-1 font-medium">{{ $church->communication_lead_contact ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Communication team size</dt>
                <dd class="mt-1 font-medium">{{ $church->communication_team_size ?? '—' }}</dd>
            </div>
        </dl>
    </x-dashboard.card>

    <x-dashboard.card title="Communication information">
        <p class="mb-4 text-sm text-muted-foreground">What this church currently has in place.</p>
        <ul class="grid gap-3 sm:grid-cols-2">
            @foreach ($channelLabels as $key => $label)
                <li class="flex min-h-11 items-center justify-between gap-3 rounded-xl border border-border bg-surface px-4 py-3 text-sm">
                    <span>{{ $label }}</span>
                    @if ($channels[$key] ?? false)
                        <x-dashboard.pill tone="good">Yes</x-dashboard.pill>
                    @else
                        <x-dashboard.pill tone="neutral">No</x-dashboard.pill>
                    @endif
                </li>
            @endforeach
        </ul>
    </x-dashboard.card>

    <x-comic.infrastructure-grid :church="$church" />
</x-layouts.dashboard>
