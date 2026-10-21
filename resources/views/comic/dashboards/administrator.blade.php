<x-layouts.dashboard
    :title="__('CoMiC administrator dashboard | ME2 Foundation')"
    :description="__('Programme-wide CoMiC churches, assessments, and capacity.')"
    :role="__('CoMiC')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('CoMiC administrator dashboard')"
        :description="__('Churches, assessment completion, regional performance, and programme impact inside your scope.')"
    />

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($widgets as $widget)
            <x-dashboard.card :title="$widget->title">
                @if ($widget->state === 'unavailable')
                    <p class="text-sm text-muted-foreground">{{ $widget->detail }}</p>
                @elseif ($widget->state === 'empty')
                    <p class="text-sm text-muted-foreground">{{ $widget->detail }}</p>
                @else
                    <p class="font-display text-3xl">{{ $widget->value }}</p>
                    @if ($widget->detail)
                        <p class="mt-2 text-sm text-muted-foreground">{{ $widget->detail }}</p>
                    @endif
                    @if ($widget->progress !== null)
                        <div class="mt-4">
                            <x-dashboard.progress-row :label="$widget->title" :value="$widget->progress" />
                        </div>
                    @endif
                    @if ($widget->series !== [])
                        <div class="mt-4">
                            <x-dashboard.bar-chart :data="$widget->series" :caption="__('Scoped totals')" />
                        </div>
                    @endif
                @endif
            </x-dashboard.card>
        @endforeach
    </div>
</x-layouts.dashboard>
