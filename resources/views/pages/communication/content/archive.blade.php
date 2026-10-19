<x-communication.layout title="Content archive" :user="$user" :groups="$groups">
    <x-ui.page-header title="Content archive" description="Archived content stays available here with its workflow history." />

    <x-ui.card title="Archived content">
        @if ($items->isEmpty())
            <x-ui.alert>The archive is empty.</x-ui.alert>
        @else
            <ul class="divide-y divide-border">
                @foreach ($items as $item)
                    <li class="py-3">
                        <a href="{{ route('communication.content.show', $item) }}" class="font-medium hover:text-primary">{{ $item->title }}</a>
                        <p class="text-sm text-muted-foreground">{{ $item->status->label() }} · archived {{ $item->archived_at?->toDayDateTimeString() }}</p>
                    </li>
                @endforeach
            </ul>
            <div class="mt-4">{{ $items->links() }}</div>
        @endif
    </x-ui.card>
</x-communication.layout>
