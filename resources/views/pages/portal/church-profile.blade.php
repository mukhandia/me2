@php
    /** @var \App\Models\Church $church */
    /** @var array<string, string> $channelLabels */
    /** @var array<string, bool> $channels */
@endphp

<x-layouts.dashboard
    :title="__('Church CoMiC Profile | ME2 Foundation')"
    :description="__('Your Church CoMiC Profile generated from registration.')"
    :role="__('Church')"
    :user-name="$user->name"
    :groups="$groups"
>
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <p class="eyebrow text-primary">{{ __('Church CoMiC Profile') }}</p>
            <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">{{ $church->name }}</h1>
            <p class="mt-2 text-sm text-muted-foreground">
                {{ __('Generated') }} {{ $church->registered_at?->format('d M Y') ?? '—' }}
                · {{ $church->denomination }}
            </p>
        </div>
        <a
            href="{{ route('portal.church.profile.edit') }}"
            class="inline-flex min-h-11 items-center rounded-full bg-primary px-6 text-sm font-medium text-primary-foreground transition-transform hover:-translate-y-0.5"
        >
            {{ __('Edit profile') }}
        </a>
    </div>

    <x-dashboard.card :title="__('Church information')">
        <dl class="grid gap-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-muted-foreground">{{ __('Church name') }}</dt>
                <dd class="mt-1 font-medium">{{ $church->name }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">{{ __('Denomination / church family') }}</dt>
                <dd class="mt-1 font-medium">{{ $church->denomination ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">{{ __('Country') }}</dt>
                <dd class="mt-1 font-medium">{{ $church->country ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">{{ __('County') }}</dt>
                <dd class="mt-1 font-medium">{{ $church->county ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">{{ __('Region') }}</dt>
                <dd class="mt-1 font-medium">{{ $church->region ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">{{ __('Town') }}</dt>
                <dd class="mt-1 font-medium">{{ $church->town ?: '—' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-muted-foreground">{{ __('Physical location') }}</dt>
                <dd class="mt-1 font-medium">{{ $church->location ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">{{ __('Website') }}</dt>
                <dd class="mt-1 font-medium">
                    @if ($church->website)
                        <a href="{{ $church->website }}" class="text-primary underline" target="_blank" rel="noopener noreferrer">{{ $church->website }}</a>
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-muted-foreground">{{ __('Main email') }}</dt>
                <dd class="mt-1 font-medium">{{ $church->email ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">{{ __('Telephone') }}</dt>
                <dd class="mt-1 font-medium">{{ $church->phone ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">{{ __('Congregations') }}</dt>
                <dd class="mt-1 font-medium">{{ $church->congregations_count ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">{{ __('Approximate membership') }}</dt>
                <dd class="mt-1 font-medium">{{ $church->membership_approx !== null ? number_format($church->membership_approx) : '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">{{ __('Main contact person') }}</dt>
                <dd class="mt-1 font-medium">{{ $church->contact_person ?: '—' }}</dd>
            </div>
        </dl>
    </x-dashboard.card>

    <x-dashboard.card :title="__('Leadership information')">
        <dl class="grid gap-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-muted-foreground">{{ __('Senior / lead pastor') }}</dt>
                <dd class="mt-1 font-medium">{{ $church->senior_pastor ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">{{ __('Pastor contact') }}</dt>
                <dd class="mt-1 font-medium">{{ $church->senior_pastor_contact ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">{{ __('Communication lead') }}</dt>
                <dd class="mt-1 font-medium">{{ $church->communication_lead ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">{{ __('Communication lead contact') }}</dt>
                <dd class="mt-1 font-medium">{{ $church->communication_lead_contact ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">{{ __('Communication team size') }}</dt>
                <dd class="mt-1 font-medium">{{ $church->communication_team_size ?? '—' }}</dd>
            </div>
        </dl>
    </x-dashboard.card>

    <x-dashboard.card :title="__('Communication information')">
        <p class="mb-4 text-sm text-muted-foreground">{{ __('What this church currently has in place.') }}</p>
        <ul class="grid gap-3 sm:grid-cols-2">
            @foreach ($channelLabels as $key => $label)
                <li class="flex min-h-11 items-center justify-between gap-3 rounded-xl border border-border bg-surface px-4 py-3 text-sm">
                    <span>{{ $label }}</span>
                    @if ($channels[$key] ?? false)
                        <x-dashboard.pill tone="good">{{ __('Yes') }}</x-dashboard.pill>
                    @else
                        <x-dashboard.pill tone="neutral">{{ __('No') }}</x-dashboard.pill>
                    @endif
                </li>
            @endforeach
        </ul>
    </x-dashboard.card>

    <x-comic.infrastructure-grid :church="$church" />
</x-layouts.dashboard>
