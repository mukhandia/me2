@php
    $firstName = strtok($user->name, ' ') ?: $user->name;
    $photo = $child?->photo_path ? asset($child->photo_path) : asset('images/sponsorship.jpg');
@endphp

<x-layouts.dashboard
    title="Sponsor Dashboard — ME2 Foundation"
    description="ME2 Foundation sponsor dashboard: sponsored child, academic performance, attendance, health updates, messages and giving history."
    role="Sponsor"
    :user-name="$user->name"
    :groups="$groups"
>
    <section class="overflow-hidden rounded-2xl bg-ink text-ink-foreground">
        <div class="grid gap-6 p-5 sm:gap-8 sm:p-8 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-center">
            <div class="min-w-0">
                <p class="eyebrow text-accent">Welcome back</p>
                <h1 class="mt-3 font-display text-2xl leading-tight sm:mt-4 sm:text-3xl lg:text-4xl">Karibu, {{ $firstName }}</h1>
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-ink-foreground/80 sm:mt-4 sm:text-[0.95rem]">
                    @if ($child)
                        Latest updates for {{ $child->full_name }} are ready below — academic progress, wellbeing, and messages from the programme team.
                    @else
                        You are not matched to a sponsored child yet. An administrator will complete matching soon.
                    @endif
                </p>
            </div>
            <img
                src="{{ $photo }}"
                alt="{{ $child ? $child->full_name.' portrait' : 'Sponsored learner portrait' }}"
                width="1600"
                height="1200"
                loading="lazy"
                class="size-20 shrink-0 rounded-2xl object-cover sm:size-24"
            >
        </div>
    </section>

    <div class="grid gap-4 sm:grid-cols-2 sm:gap-6 xl:grid-cols-4">
        <x-dashboard.kpi-card label="Sponsorship months" :value="(string) $sponsorshipMonths" delta="Active relationship" icon="calendar-check" />
        <x-dashboard.kpi-card label="Total given" :value="'KES '.number_format($totalGiven, 0)" delta="All recorded gifts" icon="credit-card" />
        <x-dashboard.kpi-card label="Reports received" :value="(string) $reportsReceived" delta="Academic & programme" icon="file-text" />
        <x-dashboard.kpi-card label="Unread messages" :value="(string) $unreadMessages" delta="Inbox" icon="message-square" />
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <x-dashboard.card title="Academic performance" class="xl:col-span-2">
            @if (count($academicChart))
                <x-dashboard.bar-chart caption="Term scores" :data="$academicChart" />
            @else
                <p class="text-sm text-muted-foreground">No academic scores recorded yet.</p>
            @endif
        </x-dashboard.card>

        <x-dashboard.card title="Wellbeing">
            <div class="space-y-5">
                <x-dashboard.progress-row label="Attendance" :value="$child?->attendance_percent ?? 0" />
                <x-dashboard.progress-row label="Health check-ups" :value="$child?->health_percent ?? 0" />
                <x-dashboard.progress-row label="Mentorship sessions" :value="$child?->mentorship_percent ?? 0" />
            </div>
        </x-dashboard.card>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <x-dashboard.card title="Communication timeline" class="xl:col-span-2">
            <div class="-mx-4 overflow-x-auto overscroll-x-contain px-4 sm:-mx-6 sm:px-6">
                <table class="w-full min-w-[36rem] border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-border text-left">
                            @foreach (['Date', 'Type', 'Summary', 'Status'] as $column)
                                <th scope="col" class="pb-3 pr-4 font-medium text-muted-foreground">{{ $column }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($communications as $item)
                            <tr class="border-b border-border/60">
                                <td class="py-3.5 pr-4">{{ $item->occurred_at->format('d M Y') }}</td>
                                <td class="py-3.5 pr-4 capitalize">{{ $item->type }}</td>
                                <td class="py-3.5 pr-4">{{ $item->summary }}</td>
                                <td class="py-3.5 pr-4">
                                    <x-dashboard.pill :tone="$item->is_read ? 'good' : 'warn'">
                                        {{ $item->is_read ? ucfirst($item->status) : 'New' }}
                                    </x-dashboard.pill>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-3.5 text-muted-foreground">No communications yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                <a href="{{ route('portal.sponsor.messages') }}" class="text-sm font-medium text-primary">Open messages</a>
            </div>
        </x-dashboard.card>

        <x-dashboard.card title="Giving history">
            <ul class="space-y-4 text-sm">
                @forelse ($givingByFund as $fund => $amount)
                    <li class="flex items-center justify-between gap-4">
                        <span class="min-w-0 truncate text-muted-foreground">{{ $fund }}</span>
                        <span class="shrink-0 font-medium">KES {{ number_format($amount, 0) }}</span>
                    </li>
                @empty
                    <li class="text-muted-foreground">No donations recorded yet.</li>
                @endforelse
            </ul>
            <div class="mt-6 flex flex-col gap-3">
                <a href="{{ route('portal.sponsor.report') }}" class="text-sm font-medium text-primary">View sponsorship reports</a>
                <div class="flex items-center gap-2 rounded-xl bg-surface px-4 py-3 text-xs text-muted-foreground">
                    <x-icon name="activity" class="size-4 shrink-0" />
                    Payments process via {{ strtoupper((string) config('payments.driver')) }} (M-Pesa STK when enabled).
                </div>
            </div>
        </x-dashboard.card>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <x-dashboard.card title="Progress updates" class="xl:col-span-2">
            <ul class="space-y-4 text-sm">
                @forelse ($latestUpdates as $update)
                    <li class="rounded-xl border border-border p-4">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <p class="font-medium">{{ $update->title }}</p>
                            <time class="text-xs text-muted-foreground">{{ $update->published_at?->format('d M Y') }}</time>
                        </div>
                        <p class="mt-1 text-muted-foreground">{{ $update->child?->full_name }} — {{ \Illuminate\Support\Str::limit($update->body, 120) }}</p>
                    </li>
                @empty
                    <li class="text-muted-foreground">No progress updates yet.</li>
                @endforelse
            </ul>
            <div class="mt-4">
                <a href="{{ route('portal.sponsor.updates') }}" class="text-sm font-medium text-primary">Open updates stream</a>
            </div>
        </x-dashboard.card>

        <x-dashboard.card title="Photo gallery">
            @if ($child?->photo_consent && ($gallery ?? collect())->isNotEmpty())
                <div class="grid grid-cols-2 gap-2">
                    @foreach ($gallery->take(4) as $photo)
                        <a href="{{ route('portal.child-photos.show', $photo) }}" class="overflow-hidden rounded-lg border border-border">
                            <img
                                src="{{ route('portal.child-photos.show', $photo) }}"
                                alt="{{ $photo->caption ?: 'Progress photo' }}"
                                class="aspect-square w-full object-cover"
                                loading="lazy"
                            >
                        </a>
                    @endforeach
                </div>
                <div class="mt-4">
                    <a href="{{ route('portal.sponsor.child') }}" class="text-sm font-medium text-primary">View full gallery</a>
                </div>
            @elseif ($child && ! $child->photo_consent)
                <p class="text-sm text-muted-foreground">Gallery unlocks when photo consent is recorded.</p>
            @else
                <p class="text-sm text-muted-foreground">No shared photos yet.</p>
            @endif
        </x-dashboard.card>
    </div>

    @if (($educationSupports ?? collect())->isNotEmpty() || ($evaluations ?? collect())->isNotEmpty())
        <x-dashboard.card title="Education & termly progress">
            <div class="grid gap-6 lg:grid-cols-2 text-sm">
                <div>
                    <h3 class="font-medium">Support records</h3>
                    <ul class="mt-3 space-y-2">
                        @forelse ($educationSupports as $support)
                            <li>{{ $support->school_name }} · fees {{ $support->school_fees_status }}</li>
                        @empty
                            <li class="text-muted-foreground">None yet.</li>
                        @endforelse
                    </ul>
                    <div class="mt-3">
                        <a href="{{ route('portal.sponsor.child') }}" class="text-sm font-medium text-primary">View welfare & education depth</a>
                    </div>
                </div>
                <div>
                    <h3 class="font-medium">Evaluations</h3>
                    <ul class="mt-3 space-y-2">
                        @forelse ($evaluations as $evaluation)
                            <li>
                                <a class="text-primary underline" href="{{ route('portal.sponsor.evaluations.show', $evaluation) }}">{{ $evaluation->term_label }}</a>
                            </li>
                        @empty
                            <li class="text-muted-foreground">None yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </x-dashboard.card>
    @endif

    @if (($history ?? collect())->count() > 1)
        <x-dashboard.card title="Sponsorship history">
            <ul class="space-y-2 text-sm">
                @foreach ($history as $item)
                    <li class="flex justify-between gap-4">
                        <span>{{ $item->child?->full_name }}</span>
                        <span class="capitalize text-muted-foreground">{{ $item->status }}</span>
                    </li>
                @endforeach
            </ul>
        </x-dashboard.card>
    @endif
</x-layouts.dashboard>
