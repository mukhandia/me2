@php
    $statusTone = [
        'awaiting_match' => 'warn',
        'matched' => 'good',
        'under_review' => 'neutral',
    ];
@endphp

<x-layouts.dashboard
    title="Administrative Dashboard — ME2 Foundation"
    description="ME2 Foundation administrative dashboard: analytics, sponsors, children, donations, volunteers, monitoring & evaluation and reports."
    role="Administrator"
    :user-name="$user->name"
    :groups="$groups"
>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0">
            <p class="eyebrow text-primary">Administrative Dashboard</p>
            <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">Foundation overview</h1>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:justify-end">
            <a href="{{ route('portal.admin.tables.show', 'messages') }}" class="inline-flex min-h-11 items-center justify-center rounded-full border border-border bg-card px-5 text-center text-sm">
                Messages{{ isset($unreadMessages) && $unreadMessages > 0 ? ' ('.$unreadMessages.')' : '' }}
            </a>
            <a href="{{ route('portal.admin.tables.show', 'children') }}" class="inline-flex min-h-11 items-center justify-center rounded-full border border-border bg-card px-5 text-center text-sm">Manage children</a>
            <a href="{{ route('portal.admin.tables.show', 'donations') }}" class="inline-flex min-h-11 items-center justify-center rounded-full bg-primary px-5 text-center text-sm text-primary-foreground">Record donation</a>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 sm:gap-6 xl:grid-cols-4">
        <x-dashboard.kpi-card label="Children supported" :value="(string) $childrenCount" delta="All programmes" icon="users-round" />
        <x-dashboard.kpi-card label="Active sponsors" :value="(string) $activeSponsors" delta="With active matches" icon="users" />
        <x-dashboard.kpi-card label="Donations (YTD)" :value="'KES '.number_format($donationsYtd, 0)" delta="Year to date" icon="coins" />
        <x-dashboard.kpi-card label="Volunteers engaged" :value="(string) $volunteersEngaged" delta="Active status" icon="clipboard-list" />
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <x-dashboard.card title="Giving trend" class="xl:col-span-2">
            <x-dashboard.bar-chart caption="Monthly giving (KES thousands)" :data="$givingTrend" />
        </x-dashboard.card>

        <x-dashboard.card title="Programme progress">
            <div class="space-y-5">
                @foreach ($programmes as $programme)
                    <x-dashboard.progress-row :label="$programme->name" :value="$programme->progress_percent" />
                @endforeach
            </div>
        </x-dashboard.card>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <x-dashboard.card title="Sponsorship matching" class="xl:col-span-2">
            <div class="-mx-4 overflow-x-auto overscroll-x-contain px-4 sm:-mx-6 sm:px-6">
                <table class="w-full min-w-[36rem] border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-border text-left">
                            @foreach (['Child', 'Programme', 'Sponsor', 'Status'] as $column)
                                <th scope="col" class="pb-3 pr-4 font-medium text-muted-foreground">{{ $column }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($matchingQueue as $child)
                            <tr class="border-b border-border/60">
                                <td class="py-3.5 pr-4">{{ $child->full_name }}</td>
                                <td class="py-3.5 pr-4">{{ $child->programme }}</td>
                                <td class="py-3.5 pr-4">{{ $child->sponsorship?->sponsor?->name ?? '—' }}</td>
                                <td class="py-3.5 pr-4">
                                    <x-dashboard.pill :tone="$statusTone[$child->status] ?? 'neutral'">
                                        {{ str_replace('_', ' ', ucfirst($child->status)) }}
                                    </x-dashboard.pill>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                <a href="{{ route('portal.admin.tables.show', 'children') }}" class="text-sm font-medium text-primary">Open matching queue</a>
            </div>
        </x-dashboard.card>

        <x-dashboard.card title="Activity feed">
            <ul class="space-y-5 text-sm">
                @forelse ($activity as $item)
                    <li class="flex gap-3">
                        <span class="mt-2 size-1.5 shrink-0 rotate-45 bg-accent" aria-hidden="true"></span>
                        <span class="min-w-0 text-muted-foreground">{{ $item->actor_name }} — {{ $item->action }}</span>
                    </li>
                @empty
                    <li class="text-muted-foreground">No recent activity.</li>
                @endforelse
            </ul>
        </x-dashboard.card>
    </div>

    <x-dashboard.card title="Audit logs">
        <div class="-mx-4 overflow-x-auto overscroll-x-contain px-4 sm:-mx-6 sm:px-6">
            <table class="w-full min-w-[36rem] border-collapse text-sm">
                <thead>
                    <tr class="border-b border-border text-left">
                        @foreach (['Timestamp', 'Actor', 'Action', 'Result'] as $column)
                            <th scope="col" class="pb-3 pr-4 font-medium text-muted-foreground">{{ $column }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($auditLogs as $log)
                        <tr class="border-b border-border/60">
                            <td class="py-3.5 pr-4">{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td class="py-3.5 pr-4">{{ $log->actor_name }}</td>
                            <td class="py-3.5 pr-4">{{ $log->action }}</td>
                            <td class="py-3.5 pr-4">
                                <x-dashboard.pill :tone="$log->result === 'success' ? 'good' : 'warn'">
                                    {{ ucfirst($log->result) }}
                                </x-dashboard.pill>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            <a href="{{ route('portal.admin.tables.show', 'audit-logs') }}" class="text-sm font-medium text-primary">View all</a>
        </div>
    </x-dashboard.card>
</x-layouts.dashboard>
