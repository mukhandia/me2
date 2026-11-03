<x-communication.layout :title="__('Content calendar')" :user="$user" :groups="$groups" :description="__('Plan, draft, review, approve, schedule, publish, and review content.')">
    <x-ui.page-header :title="__('Content')" :description="__('Ideas move through draft, review, approval, scheduling, publishing, and analytics.')">
        <div class="mt-4">
            @can('create', App\Models\Communication\ContentItem::class)
                <x-ui.button href="{{ route('communication.content.create') }}">{{ __('New idea') }}</x-ui.button>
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

    <x-ui.status-tabs :tabs="$tabs" :active="$status" :label="__('Content workflow')" />

    <x-ui.card :title="__('Content plans')">
        @if ($items->isEmpty())
            <x-ui.alert>{{ __('No content in this view.') }}</x-ui.alert>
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
                            · {{ $item->church?->name ?? __('Platform') }}
                        </p>
                    </li>
                @endforeach
            </ul>
            <div class="mt-4">{{ $items->links() }}</div>
        @endif
    </x-ui.card>
</x-communication.layout>
