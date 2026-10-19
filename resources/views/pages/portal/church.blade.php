@php
    $firstName = strtok($user->name, ' ') ?: $user->name;
@endphp

<x-layouts.dashboard
    title="Church CoMiC Home | ME2 Foundation"
    description="Church CoMiC portal home for your congregation profile and communication journey."
    role="Church"
    :user-name="$user->name"
    :groups="$groups"
>
    <section class="overflow-hidden rounded-2xl bg-ink text-ink-foreground">
        <div class="grid gap-6 p-5 sm:gap-8 sm:p-8 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-center">
            <div class="min-w-0">
                <p class="eyebrow text-accent">Church CoMiC</p>
                <h1 class="mt-3 font-display text-2xl leading-tight sm:mt-4 sm:text-3xl lg:text-4xl">Karibu, {{ $firstName }}</h1>
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-ink-foreground/80 sm:mt-4 sm:text-[0.95rem]">
                    @if ($church)
                        {{ $church->name }} is registered on CoMiC. Open your Church CoMiC Profile to review church details, leadership, and communication readiness.
                    @else
                        Your church profile is being prepared. Complete registration if you have not already.
                    @endif
                </p>
            </div>
            @if ($church)
                <a
                    href="{{ route('portal.church.profile') }}"
                    class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-full bg-accent px-6 text-sm font-medium text-accent-foreground transition-transform hover:-translate-y-0.5"
                >
                    View CoMiC Profile
                </a>
            @endif
        </div>
    </section>

    @if ($church)
        <div class="grid gap-4 sm:grid-cols-2 sm:gap-6 xl:grid-cols-4">
            <x-dashboard.kpi-card label="Membership (approx.)" :value="number_format($church->membership_approx ?? 0)" delta="Registered congregation size" icon="users" />
            <x-dashboard.kpi-card label="Congregations" :value="(string) ($church->congregations_count ?? 0)" delta="Sites / campuses" icon="building-2" />
            <x-dashboard.kpi-card label="Comms team" :value="(string) ($church->communication_team_size ?? 0)" delta="People on the team" icon="users-round" />
            <x-dashboard.kpi-card label="Tools in place" :value="$activeChannels.' / '.$channelTotal" delta="Communication checklist" icon="clipboard-list" />
        </div>

        <x-dashboard.card title="Profile snapshot">
            <dl class="grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <dt class="text-muted-foreground">Denomination</dt>
                    <dd class="mt-1 font-medium">{{ $church->denomination ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-muted-foreground">Location</dt>
                    <dd class="mt-1 font-medium">{{ collect([$church->town, $church->county, $church->country])->filter()->implode(', ') ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-muted-foreground">Registered</dt>
                    <dd class="mt-1 font-medium">{{ $church->registered_at?->format('d M Y') ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-muted-foreground">Communication lead</dt>
                    <dd class="mt-1 font-medium">{{ $church->communication_lead ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-muted-foreground">Main contact</dt>
                    <dd class="mt-1 font-medium">{{ $church->contact_person ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-muted-foreground">Status</dt>
                    <dd class="mt-1">
                        <x-dashboard.pill tone="good">{{ ucfirst($church->status) }}</x-dashboard.pill>
                    </dd>
                </div>
            </dl>
        </x-dashboard.card>
    @else
        <x-ui.card title="No CoMiC profile yet">
            <x-ui.alert variant="info">
                Register your church to generate a Church CoMiC Profile.
            </x-ui.alert>
            <div class="mt-6">
                <a href="{{ route('register.church') }}" class="inline-flex min-h-11 items-center rounded-full bg-primary px-6 text-sm font-medium text-primary-foreground">
                    Register Your Church
                </a>
            </div>
        </x-ui.card>
    @endif
</x-layouts.dashboard>
