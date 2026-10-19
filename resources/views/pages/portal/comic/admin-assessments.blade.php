<x-layouts.dashboard
    title="Church assessments | ME2 Foundation"
    description="Completed and draft Communication Status Assessments."
    role="Administrator"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header title="Church assessments" description="Scores are stored for each completed assessment so dashboards can read them without rebuilding the report.">
        <x-ui.button :href="route('portal.admin.comic.framework')" variant="outline">Framework settings</x-ui.button>
    </x-ui.page-header>

    <x-ui.card title="Assessments">
        <ul class="space-y-3 text-sm">
            @forelse ($assessments as $assessment)
                <li class="flex flex-wrap items-center justify-between gap-3">
                    <span>{{ $assessment->church?->name ?? 'Church' }} · {{ $assessment->status->label() }} @if ($assessment->overall_score !== null) · {{ number_format((float) $assessment->overall_score, 2) }} @endif</span>
                    @if ($assessment->isCompleted())
                        <x-ui.button :href="route('portal.admin.comic.assessments.show', $assessment)" size="sm" variant="outline">Open report</x-ui.button>
                    @endif
                </li>
            @empty
                <li class="text-muted-foreground">No assessments yet.</li>
            @endforelse
        </ul>
        <div class="mt-4">{{ $assessments->links() }}</div>
    </x-ui.card>
</x-layouts.dashboard>
