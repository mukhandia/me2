<x-layouts.dashboard
    :title="__('Intervention plan | ME2 Foundation')"
    :description="__('The CoMiC intervention plan generated from the Communication Status Assessment.')"
    :role="$user->role->portalLabel()"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Intervention plan')"
        :description="$church ? __(':name tracks the actions CoMiC and the church agreed from the assessment.', ['name' => $church->name]) : __('Intervention plans in your scope.')"
    />

    <x-ui.card :title="__('Actions')">
        <ul class="space-y-3 text-sm">
            @forelse ($interventions as $intervention)
                <li class="flex flex-wrap items-center justify-between gap-3">
                    <span>
                        {{ $intervention->name }}
                        @if ($intervention->church && ! $church)
                            · {{ $intervention->church->name }}
                        @endif
                        · {{ $intervention->status->label() }}
                        · {{ $intervention->priority_level }}
                    </span>
                    <x-ui.button :href="route($editRoute, $intervention)" size="sm" variant="outline">{{ __('Open') }}</x-ui.button>
                </li>
            @empty
                <li class="text-muted-foreground">{{ __('No interventions yet. They appear when an assessment records gaps or priorities that match an active rule.') }}</li>
            @endforelse
        </ul>
        @if (is_object($interventions) && method_exists($interventions, 'links'))
            <div class="mt-4">{{ $interventions->links() }}</div>
        @endif
    </x-ui.card>
</x-layouts.dashboard>
