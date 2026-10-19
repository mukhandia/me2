<x-communication.layout title="Content calendar" :user="$user" :groups="$groups" description="Plan, draft, review, approve, schedule, publish, and review content.">
    <x-ui.page-header title="Content" description="Ideas move through draft, review, approval, scheduling, publishing, and analytics.">
        <div class="mt-4">
            @can('create', App\Models\Communication\ContentItem::class)
                <x-ui.button href="{{ route('communication.content.create') }}">New idea</x-ui.button>
            @endcan
        </div>
    </x-ui.page-header>

    @php
        $tabs = [[
            'value' => '',
            'label' => 'All',
            'href' => route('communication.content.index'),
            'count' => $counts->sum(),
        ]];
        foreach (App\Communication\ContentStatus::cases() as $case) {
            $tabs[] = [
                'value' => $case->value,
                'label' => $case->label(),
                'href' => route('communication.content.index', ['status' => $case->value]),
                'count' => (int) ($counts[$case->value] ?? $counts[$case->name] ?? 0),
            ];
        }
    @endphp

    <x-ui.status-tabs :tabs="$tabs" :active="$status" label="Content workflow" />

    <x-ui.card title="Content plans">
        @if ($items->isEmpty())
            <x-ui.alert>No content in this view.</x-ui.alert>
        @else
            <ul class="divide-y divide-border">
                @foreach ($items as $item)
                    <li class="flex flex-col gap-1 py-4">
                        <a href="{{ route('communication.content.show', $item) }}" class="font-medium hover:text-primary">{{ $item->title }}</a>
                        <p class="text-sm text-muted-foreground">
                            {{ $item->status->label() }} · {{ $item->channel }}
                            @if ($item->project)
                                · {{ $item->project->name }}
                            @endif
                            · {{ $item->church?->name ?? 'Platform' }}
                        </p>
                    </li>
                @endforeach
            </ul>
            <div class="mt-4">{{ $items->links() }}</div>
        @endif
    </x-ui.card>
</x-communication.layout>
