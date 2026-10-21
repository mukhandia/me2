<x-layouts.dashboard
    :title="__('Church dashboard | CoMiC')"
    :description="__('Church CoMiC assessment, capacity, and recommended actions.')"
    :role="__('CoMiC')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Church dashboard')"
        :description="__('Assessment score, development level, team capacity, and the modules that are ready for this church.')"
    />

    @if ($user->isChurch())
        <p class="text-sm"><a class="text-primary underline" href="{{ route('portal.church') }}">{{ __('Open the Church Dashboard hub') }}</a></p>
    @endif

    @if ($churches->count() > 1)
        <x-ui.card :title="__('Choose a church')">
            <ul class="flex flex-wrap gap-2">
                @foreach ($churches as $church)
                    <li>
                        <x-ui.button href="{{ route('comic.church.dashboard', ['church' => $church->id]) }}" variant="{{ $selected?->id === $church->id ? 'primary' : 'outline' }}" size="sm">
                            {{ $church->name }}
                        </x-ui.button>
                    </li>
                @endforeach
            </ul>
        </x-ui.card>
    @endif

    @if (! $selected)
        <x-ui.card :title="__('No church in scope')">
            <p class="text-sm text-muted-foreground">{{ __('Choose a church, or ask an administrator to assign this account to one.') }}</p>
        </x-ui.card>
    @else
        <p class="text-sm text-muted-foreground">{{ __('Showing :name.', ['name' => $selected->name]) }}</p>
        <div class="mt-3">
            <x-ui.button :href="route('portal.church.passport', ['church' => $selected->id])" variant="outline" size="sm">{{ __('Communication Passport') }}</x-ui.button>
        </div>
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
                                <x-dashboard.bar-chart :data="$widget->series" :caption="$widget->caption ?? __('Category scores on the 1 to 5 scale')" />
                            </div>
                        @endif
                        @if ($widget->items !== [])
                            <x-infrastructure.guidance :entries="$widget->items" />
                        @endif
                    @endif
                </x-dashboard.card>
            @endforeach
        </div>
        <x-comic.infrastructure-grid :church="$selected" />
    @endif
</x-layouts.dashboard>
