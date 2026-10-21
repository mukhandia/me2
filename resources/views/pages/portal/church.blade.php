@php
    $firstName = strtok($user->name, ' ') ?: $user->name;
@endphp

<x-layouts.dashboard
    :title="__('Church CoMiC Home | ME2 Foundation')"
    :description="__('Church CoMiC portal home for your congregation profile and communication journey.')"
    :role="__('Church')"
    :user-name="$user->name"
    :groups="$groups"
>
    <section class="overflow-hidden rounded-2xl bg-ink text-ink-foreground">
        <div class="grid gap-6 p-5 sm:gap-8 sm:p-8 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-center">
            <div class="min-w-0">
                <p class="eyebrow text-accent">{{ __('Church CoMiC') }}</p>
                <h1 class="mt-3 font-display text-2xl leading-tight sm:mt-4 sm:text-3xl lg:text-4xl">{{ __('Karibu,') }} {{ $firstName }}</h1>
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-ink-foreground/80 sm:mt-4 sm:text-[0.95rem]">
                    @if ($church)
                        {{ $church->name }} {{ __('is registered on CoMiC. Open your Church CoMiC Profile to review church details, leadership, and communication readiness.') }}
                    @else
                        {{ __('Your church profile is being prepared. Complete registration if you have not already.') }}
                    @endif
                </p>
            </div>
            @if ($church)
                <a
                    href="{{ route('portal.church.profile') }}"
                    class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-full bg-accent px-6 text-sm font-medium text-accent-foreground transition-transform hover:-translate-y-0.5"
                >
                    {{ __('View CoMiC Profile') }}
                </a>
            @endif
        </div>
    </section>

    @if ($church)
        <div class="grid gap-4 sm:grid-cols-2 sm:gap-6 xl:grid-cols-4">
            <x-dashboard.kpi-card :label="__('Membership (approx.)')" :value="number_format($church->membership_approx ?? 0)" :delta="__('Registered congregation size')" icon="users" />
            <x-dashboard.kpi-card :label="__('Congregations')" :value="(string) ($church->congregations_count ?? 0)" :delta="__('Sites / campuses')" icon="building-2" />
            <x-dashboard.kpi-card :label="__('Comms team')" :value="(string) ($church->communication_team_size ?? 0)" :delta="__('People on the team')" icon="users-round" />
            <x-dashboard.kpi-card :label="__('Tools in place')" :value="$activeChannels.' / '.$channelTotal" :delta="__('Communication checklist')" icon="clipboard-list" />
        </div>

        <x-dashboard.card :title="__('Profile snapshot')">
            <dl class="grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <dt class="text-muted-foreground">{{ __('Denomination') }}</dt>
                    <dd class="mt-1 font-medium">{{ $church->denomination ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-muted-foreground">{{ __('Location') }}</dt>
                    <dd class="mt-1 font-medium">{{ collect([$church->town, $church->county, $church->country])->filter()->implode(', ') ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-muted-foreground">{{ __('Registered') }}</dt>
                    <dd class="mt-1 font-medium">{{ $church->registered_at?->format('d M Y') ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-muted-foreground">{{ __('Communication lead') }}</dt>
                    <dd class="mt-1 font-medium">{{ $church->communication_lead ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-muted-foreground">{{ __('Main contact') }}</dt>
                    <dd class="mt-1 font-medium">{{ $church->contact_person ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-muted-foreground">{{ __('Status') }}</dt>
                    <dd class="mt-1">
                        <x-dashboard.pill tone="good">{{ ucfirst($church->status) }}</x-dashboard.pill>
                    </dd>
                </div>
            </dl>
        </x-dashboard.card>

        <x-dashboard.card :title="__('Church Dashboard')">
            <p class="text-sm text-muted-foreground">{{ __('Everything for your church in one place.') }}</p>
            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['label' => __('CoMiC Profile'), 'href' => route('portal.church.profile')],
                    ['label' => __('Assessment'), 'href' => route('portal.church.assessments.index')],
                    ['label' => __('Intervention plan'), 'href' => route('portal.church.interventions.index')],
                    ['label' => __('Journey'), 'href' => route('portal.church.journey')],
                    ['label' => __('Infrastructure'), 'href' => route('portal.church.infrastructure')],
                    ['label' => __('Team'), 'href' => route('portal.church.team.index')],
                    ['label' => __('Technology readiness'), 'href' => route('portal.church.technology')],
                    ['label' => __('Communication Passport'), 'href' => route('portal.church.passport')],
                ] as $section)
                    <a href="{{ $section['href'] }}" class="inline-flex min-h-11 items-center rounded-xl border border-border px-4 text-sm font-medium transition-colors hover:border-accent hover:text-accent">{{ $section['label'] }}</a>
                @endforeach
            </div>
        </x-dashboard.card>
    @else
        <x-ui.card :title="__('No CoMiC profile yet')">
            <x-ui.alert variant="info">
                {{ __('Register your church to generate a Church CoMiC Profile.') }}
            </x-ui.alert>
            <div class="mt-6">
                <a href="{{ route('register.church') }}" class="inline-flex min-h-11 items-center rounded-full bg-primary px-6 text-sm font-medium text-primary-foreground">
                    {{ __('Register Your Church') }}
                </a>
            </div>
        </x-ui.card>
    @endif
</x-layouts.dashboard>
