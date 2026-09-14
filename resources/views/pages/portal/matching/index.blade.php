<x-layouts.dashboard
    title="Matching | ME2 Foundation"
    description="Approved beneficiary pool and sponsorship agreements."
    role="{{ $user->role?->portalLabel() ?? 'Staff' }}"
    :user-name="$user->name"
    :groups="$groups"
>
    <div class="flex flex-col gap-4 sm:flex-row sm:flex-wrap sm:items-end sm:justify-between">
        <div class="min-w-0">
            <p class="eyebrow text-primary">Sponsorship acquisition</p>
            <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">Matching desk</h1>
            <p class="mt-2 max-w-2xl text-sm text-muted-foreground">
                Match approved learners to eligible sponsors. Applications move pending → active → completed / cancelled.
            </p>
        </div>
        <x-ui.button href="{{ route('portal.admin.intake') }}" variant="outline" class="w-full sm:w-auto">Open intake</x-ui.button>
    </div>

    @if (session('status'))
        <x-ui.alert class="mt-6">{{ session('status') }}</x-ui.alert>
    @endif

    <div class="mt-8 grid gap-6 xl:grid-cols-2">
        <x-ui.card>
            <x-slot:header>
                <h2 class="font-display text-xl">Approved matching pool</h2>
            </x-slot:header>
            <div class="space-y-5">
                @forelse ($pool as $child)
                    <div class="rounded-2xl border border-border p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="font-display text-xl">{{ $child->full_name }}</h3>
                                <p class="mt-1 text-sm text-muted-foreground">{{ $child->programme }} · {{ $child->location ?: 'Location TBD' }}</p>
                                @if ($child->public_slug)
                                    <a href="{{ route('sponsorship.children.show', $child->public_slug) }}" class="mt-2 inline-block text-sm text-primary">Public profile</a>
                                @endif
                            </div>
                            <x-ui.badge variant="secondary">{{ $child->is_featured ? 'Featured' : 'Approved' }}</x-ui.badge>
                        </div>

                        @if (! empty($suggestions[$child->id]))
                            <p class="mt-4 text-xs uppercase tracking-wide text-muted-foreground">Suggested sponsors</p>
                            <ul class="mt-2 space-y-1 text-sm">
                                @foreach ($suggestions[$child->id] as $suggestion)
                                    <li>{{ $suggestion['sponsor']->name }} · score {{ $suggestion['score'] }} · capacity {{ $suggestion['capacity_remaining'] }}</li>
                                @endforeach
                            </ul>
                        @endif

                        <form method="POST" action="{{ route('portal.admin.matching.match', $child) }}" class="mt-4 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                            @csrf
                            <select name="user_id" required class="min-h-11 w-full min-w-0 flex-1 rounded-full border border-border bg-background px-5 text-sm sm:min-w-[14rem]">
                                <option value="">Select sponsor</option>
                                @foreach ($sponsors as $sponsor)
                                    <option value="{{ $sponsor->id }}">{{ $sponsor->name }}</option>
                                @endforeach
                            </select>
                            <x-ui.button type="submit" class="w-full sm:w-auto">Match now</x-ui.button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-muted-foreground">No approved, unmatched learners in the pool.</p>
                @endforelse
            </div>
            <div class="mt-6">{{ $pool->links() }}</div>
        </x-ui.card>

        <x-ui.card>
            <x-slot:header>
                <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
                    <h2 class="font-display text-xl">Agreements</h2>
                    <x-ui.status-tabs
                        :active="$statusFilter"
                        label="Agreement status"
                        :tabs="collect($agreementStatuses)->map(fn (string $status) => [
                            'value' => $status,
                            'label' => ucfirst($status),
                            'href' => route('portal.admin.matching', ['status' => $status]),
                            'count' => (int) ($statusCounts[$status] ?? 0),
                        ])->all()"
                    />
                </div>
            </x-slot:header>
            <div class="space-y-5">
                @forelse ($applications as $sponsorship)
                    <div class="rounded-2xl border border-border p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="font-display text-lg">{{ $sponsorship->child?->full_name ?? 'Learner' }}</h3>
                                <p class="mt-1 text-sm text-muted-foreground">Sponsor: {{ $sponsorship->sponsor?->name ?? '—' }}</p>
                                @if ($sponsorship->application_message)
                                    <p class="mt-2 text-sm">{{ $sponsorship->application_message }}</p>
                                @endif
                            </div>
                            <x-ui.status-badge :status="$sponsorship->status" />
                        </div>
                        <div class="mt-4 flex flex-wrap gap-2">
                            @if ($sponsorship->status === 'pending')
                                <form method="POST" action="{{ route('portal.admin.matching.activate', $sponsorship) }}">
                                    @csrf
                                    <x-ui.button type="submit" size="sm">Activate</x-ui.button>
                                </form>
                            @endif
                            @if (in_array($sponsorship->status, ['pending', 'active'], true))
                                <form method="POST" action="{{ route('portal.admin.matching.cancel', $sponsorship) }}">
                                    @csrf
                                    <x-ui.button type="submit" size="sm" variant="outline">Cancel</x-ui.button>
                                </form>
                            @endif
                            @if ($sponsorship->status === 'active')
                                <form method="POST" action="{{ route('portal.admin.matching.complete', $sponsorship) }}">
                                    @csrf
                                    <x-ui.button type="submit" size="sm" variant="secondary">Complete</x-ui.button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-muted-foreground">No sponsorship agreements in this status.</p>
                @endforelse
            </div>
            <div class="mt-6">{{ $applications->links() }}</div>
        </x-ui.card>
    </div>
</x-layouts.dashboard>
