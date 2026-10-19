<x-layouts.dashboard
    title="Implementation journeys | ME2 Foundation"
    description="CoMiC implementation journey for churches in scope."
    :role="$user->role->portalLabel()"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header title="Implementation journeys" description="Each church has one current phase. Progress follows completed work unless an administrator sets the phase." />

    <x-ui.card title="Churches">
        <ul class="space-y-3 text-sm">
            @forelse ($journeys as $journey)
                <li class="flex flex-wrap items-center justify-between gap-3">
                    <span>{{ $journey->church->name ?? 'Church' }} · {{ $journey->phase }} · {{ $journey->progress_percent }}%</span>
                    @if ($journey->church)
                        <x-ui.button :href="route('portal.admin.comic.journey.show', $journey->church)" size="sm" variant="outline">Open</x-ui.button>
                    @endif
                </li>
            @empty
                <li class="text-muted-foreground">No journeys yet. A journey starts when a church opens it or completes an assessment.</li>
            @endforelse
        </ul>
        <div class="mt-4">{{ $journeys->links() }}</div>
    </x-ui.card>
</x-layouts.dashboard>
