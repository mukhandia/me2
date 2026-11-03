<x-communication.layout :title="__('Content calendar')" :user="$user" :groups="$groups">
    <x-ui.page-header :title="__('Content calendar')" :description="$month->format('F Y')">
        <div class="mt-4 flex flex-wrap gap-2">
            <x-ui.button href="{{ route('communication.content.calendar', ['month' => $month->copy()->subMonth()->format('Y-m')]) }}" variant="outline" size="sm">{{ __('Previous') }}</x-ui.button>
            <x-ui.button href="{{ route('communication.content.calendar', ['month' => $month->copy()->addMonth()->format('Y-m')]) }}" variant="outline" size="sm">{{ __('Next') }}</x-ui.button>
        </div>
    </x-ui.page-header>

    <x-ui.card :title="__('Scheduled and published')">
        @if ($items->isEmpty())
            <x-ui.alert>{{ __('Nothing is scheduled or published in this month.') }}</x-ui.alert>
        @else
            <ul class="divide-y divide-border">
                @foreach ($items as $item)
                    @php
                        $when = $item->scheduled_for ?? $item->published_at;
                    @endphp
                    <li class="py-3 text-sm">
                        <a href="{{ route('communication.content.show', $item) }}" class="font-medium hover:text-primary">{{ $item->title }}</a>
                        <p class="text-muted-foreground">{{ $when?->toDayDateTimeString() }} · {{ $item->status->label() }} · {{ $item->channel }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-ui.card>
</x-communication.layout>
