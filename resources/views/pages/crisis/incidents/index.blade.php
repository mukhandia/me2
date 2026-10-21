<x-communication.layout :title="__('Crisis incidents')" :user="$user" :groups="$groups">
    <x-ui.page-header :title="__('Incident log')" :description="__('Record what happened, who was told, and what was done.')">
        <div class="mt-4 flex flex-wrap gap-2">
            <x-ui.button href="{{ route('crisis.index') }}" variant="outline">{{ __('Crisis workspace') }}</x-ui.button>
            @can('create', App\Models\Crisis\CrisisIncident::class)
                <x-ui.button href="{{ route('crisis.incidents.create') }}">{{ __('Log an incident') }}</x-ui.button>
            @endcan
        </div>
    </x-ui.page-header>

    <x-ui.card :title="__('Incidents')">
        @if ($incidents->isEmpty())
            <x-ui.alert>{{ __('No incidents have been logged.') }}</x-ui.alert>
        @else
            <ul class="divide-y divide-border">
                @foreach ($incidents as $incident)
                    <li class="py-3">
                        <a href="{{ route('crisis.incidents.show', $incident) }}" class="font-medium hover:text-primary">{{ $incident->title }}</a>
                        <p class="text-sm text-muted-foreground">
                            {{ $incident->severity->label() }} · {{ $incident->status->label() }} · {{ $incident->occurred_at->toDayDateTimeString() }}
                            · {{ $incident->church?->name ?? __('Platform') }}
                        </p>
                    </li>
                @endforeach
            </ul>
            <div class="mt-4">{{ $incidents->links() }}</div>
        @endif
    </x-ui.card>
</x-communication.layout>
