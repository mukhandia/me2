<x-layouts.dashboard
    title="Intake | ME2 Foundation"
    description="Community scouting through intake approval."
    role="{{ $user->role?->portalLabel() ?? 'Staff' }}"
    :user-name="$user->name"
    :groups="$groups"
>
    <div class="flex flex-col gap-4 sm:flex-row sm:flex-wrap sm:items-end sm:justify-between">
        <div class="min-w-0">
            <p class="eyebrow text-primary">Child Identification</p>
            <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">Intake pipeline</h1>
            <p class="mt-2 max-w-2xl text-sm text-muted-foreground">
                Scouted → Needs assessment → Profiled → In review → Approved / Rejected. Only approved learners enter the matching pool.
            </p>
        </div>
        <x-ui.button href="{{ route('portal.admin.matching') }}" variant="outline" class="w-full sm:w-auto">Open matching</x-ui.button>
    </div>

    @if (session('status'))
        <x-ui.alert class="mt-6">{{ session('status') }}</x-ui.alert>
    @endif

    <div class="mt-8 grid gap-6 xl:grid-cols-3">
        <x-ui.card class="xl:col-span-1">
            <x-slot:header>
                <h2 class="font-display text-xl">Community scout record</h2>
            </x-slot:header>
            <form method="POST" action="{{ route('portal.admin.intake.store') }}" class="space-y-4">
                @csrf
                <x-ui.input name="first_name" label="First name" :value="old('first_name')" required />
                <x-ui.input name="last_name" label="Last name" :value="old('last_name')" required />
                <x-ui.input name="community_name" label="Community" :value="old('community_name')" />
                <x-ui.input name="location" label="Location" :value="old('location')" />
                <x-ui.input name="guardian_name" label="Guardian" :value="old('guardian_name')" />
                <x-ui.input name="school" label="School" :value="old('school')" />
                <x-ui.input name="grade" label="Grade" :value="old('grade')" />
                <x-ui.textarea name="scout_notes" label="Scout notes" :value="old('scout_notes')" rows="3" />
                <x-ui.button type="submit" class="w-full">Create scout record</x-ui.button>
            </form>
        </x-ui.card>

        <x-ui.card class="xl:col-span-2">
            <x-slot:header>
                <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
                    <h2 class="font-display text-xl">Pipeline</h2>
                    <x-ui.status-tabs
                        :active="$statusFilter"
                        label="Intake status"
                        :tabs="array_merge(
                            [[
                                'value' => 'pipeline',
                                'label' => 'Pipeline',
                                'href' => route('portal.admin.intake'),
                                'count' => (int) $pipelineCount,
                            ]],
                            collect($statuses)->map(fn (string $status) => [
                                'value' => $status,
                                'label' => ucwords(str_replace('_', ' ', $status)),
                                'href' => route('portal.admin.intake', ['status' => $status]),
                                'count' => (int) ($statusCounts[$status] ?? 0),
                            ])->all(),
                        )"
                    />
                </div>
            </x-slot:header>

            <div class="space-y-4">
                @forelse ($children as $child)
                    <a href="{{ route('portal.admin.intake.show', $child) }}" class="block rounded-2xl border border-border p-5 transition hover:border-primary/40 hover:shadow-soft">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="font-display text-xl">{{ $child->full_name }}</h3>
                                <p class="mt-1 text-sm text-muted-foreground">
                                    {{ $child->community_name ?: 'Community TBD' }}
                                    · {{ $child->location ?: 'Location TBD' }}
                                    · {{ $child->school ?: 'School TBD' }}
                                </p>
                            </div>
                            <x-ui.status-badge :status="$child->status" />
                        </div>
                    </a>
                @empty
                    <p class="text-sm text-muted-foreground">No intake records in this view yet.</p>
                @endforelse
            </div>
            <div class="mt-6">{{ $children->links() }}</div>
        </x-ui.card>
    </div>
</x-layouts.dashboard>
