<x-layouts.dashboard
    :title="__('Church assessments | ME2 Foundation')"
    :description="__('Completed and draft Communication Status Assessments.')"
    :role="__('Administrator')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header :title="__('Church assessments')" :description="__('Monitor assessment progress across churches. Open completed reports here — churches take the assessment from their own dashboard.')">
        <x-ui.button :href="route('portal.admin.comic.framework')" variant="outline">{{ __('Assessment settings') }}</x-ui.button>
    </x-ui.page-header>

    <x-ui.card :title="__('Assessments')">
        <ul class="space-y-3 text-sm">
            @forelse ($assessments as $assessment)
                <li class="flex flex-wrap items-center justify-between gap-3">
                    <span>{{ $assessment->church?->name ?? __('Church') }} · {{ $assessment->status->label() }} @if ($assessment->overall_score !== null) · {{ number_format((float) $assessment->overall_score, 2) }} @endif</span>
                    @if ($assessment->isCompleted())
                        <x-ui.button :href="route('portal.admin.comic.assessments.show', $assessment)" size="sm" variant="outline">{{ __('Open report') }}</x-ui.button>
                    @endif
                </li>
            @empty
                <li class="text-muted-foreground">{{ __('No assessments yet.') }}</li>
            @endforelse
        </ul>
        <div class="mt-4">{{ $assessments->links() }}</div>
    </x-ui.card>
</x-layouts.dashboard>
