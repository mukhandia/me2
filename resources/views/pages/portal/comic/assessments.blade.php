<x-layouts.dashboard
    :title="__('CoMiC assessment | ME2 Foundation')"
    :description="__('Start or review a Communication Status Assessment.')"
    :role="$user->role->portalLabel()"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Communication Status Assessment')"
        :description="__(':name rates itself on the CoMiC levels. Completing an assessment generates the report.', ['name' => $church->name])"
    >
        <div class="flex flex-wrap gap-2 pt-3">
            <form method="POST" action="{{ route('portal.church.assessments.store') }}">
                @csrf
                <x-ui.button type="submit">{{ __('Start assessment') }}</x-ui.button>
            </form>
            <x-ui.button :href="route('portal.church.interventions.index')" variant="outline">{{ __('Intervention plan') }}</x-ui.button>
            <x-ui.button :href="route('portal.church.journey')" variant="outline">{{ __('Journey') }}</x-ui.button>
        </div>
    </x-ui.page-header>

    <x-ui.card :title="__('Assessments')">
        <ul class="space-y-3 text-sm">
            @forelse ($assessments as $assessment)
                <li class="flex flex-wrap items-center justify-between gap-3">
                    <span>
                        {{ $assessment->status->label() }}
                        · {{ $assessment->created_at->format('d M Y') }}
                        @if ($assessment->overall_score !== null)
                            {{ __('· overall') }} {{ number_format((float) $assessment->overall_score, 2) }}
                        @endif
                    </span>
                    @if ($assessment->isDraft())
                        <x-ui.button :href="route('portal.church.assessments.edit', $assessment)" variant="outline" size="sm">{{ __('Continue') }}</x-ui.button>
                    @else
                        <x-ui.button :href="route('portal.church.assessments.report', $assessment)" variant="outline" size="sm">{{ __('View report') }}</x-ui.button>
                    @endif
                </li>
            @empty
                <li class="text-muted-foreground">{{ __('No assessment yet.') }}</li>
            @endforelse
        </ul>
    </x-ui.card>
</x-layouts.dashboard>
