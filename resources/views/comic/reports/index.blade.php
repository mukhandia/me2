<x-layouts.dashboard
    :title="__('CoMiC reports | ME2 Foundation')"
    :description="__('Church, regional, denominational, programme, and national CoMiC reports.')"
    :role="__('CoMiC')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Reports')"
        :description="__('Exports leave out individual names, emails, phone numbers, and contact people. National, denominational, and programme reports are aggregated.')"
    />

    <x-ui.card :title="__('Available levels')">
        @if ($levels === [])
            <p class="text-sm text-muted-foreground">{{ __('No report levels are assigned to this role.') }}</p>
        @else
            <ul class="space-y-3">
                @foreach ($levels as $level)
                    <li class="flex flex-wrap items-center justify-between gap-3">
                        <span class="font-medium">{{ $level->label() }}</span>
                        <x-ui.button href="{{ route('comic.reports.show', $level->value) }}" size="sm" variant="outline">{{ __('Open') }}</x-ui.button>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-ui.card>
</x-layouts.dashboard>
