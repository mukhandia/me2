<x-communication.layout :title="$item->title" :user="$user" :groups="$groups">
    <x-ui.page-header :title="$item->title" :description="($item->church?->name ?? __('Platform')).' · '.$item->channel">
        <div class="mt-4 flex flex-wrap gap-2">
            <x-ui.badge variant="primary">{{ $item->status->label() }}</x-ui.badge>
            @if ($item->ai_generated)
                <x-ui.badge>{{ __('AI-generated') }}</x-ui.badge>
            @endif
            @if ($item->archived_at)
                <x-ui.badge>{{ __('Archived') }}</x-ui.badge>
            @endif
            @if ($item->scheduled_for)
                <x-ui.badge>{{ __('Scheduled') }} {{ $item->scheduled_for->toDayDateTimeString() }}</x-ui.badge>
            @endif
            @if ($item->published_at)
                <x-ui.badge>{{ __('Published') }} {{ $item->published_at->toDayDateTimeString() }}</x-ui.badge>
            @endif
        </div>
    </x-ui.page-header>

    <x-ui.card :title="__('Content')">
        @if ($item->summary)
            <p class="text-sm text-muted-foreground">{{ $item->summary }}</p>
        @endif
        <div class="mt-4 whitespace-pre-line text-sm">{{ $item->body }}</div>
        @if ($item->project)
            <p class="mt-4 text-sm">{{ __('Project:') }} <a class="text-primary" href="{{ route('communication.projects.show', $item->project) }}">{{ $item->project->name }}</a></p>
        @endif
        @if ($item->analytics_notes)
            <div class="mt-4">
                <h3 class="font-medium">{{ __('Analytics notes') }}</h3>
                <p class="mt-1 whitespace-pre-line text-sm text-muted-foreground">{{ $item->analytics_notes }}</p>
            </div>
        @endif
        @if ($item->metrics->isNotEmpty())
            <div class="mt-4">
                <h3 class="font-medium">{{ __('Performance') }}</h3>
                <ul class="mt-2 space-y-1 text-sm text-muted-foreground">
                    @foreach ($item->metrics as $metric)
                        <li>{{ $metric->channel }} · {{ __('Reach') }} {{ number_format($metric->reach) }} · {{ __('Engagement') }} {{ number_format($metric->engagement) }} · {{ __('Clicks') }} {{ number_format($metric->clicks) }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </x-ui.card>

    @if ($canRecordMetrics)
        <x-ui.card :title="__('Record performance')">
            <form method="POST" action="{{ route('communication.content.metrics.store', $item) }}" class="grid gap-4 md:grid-cols-2">
                @csrf
                <x-ui.input name="channel" :label="__('Channel')" :value="old('channel', $item->channel)" required />
                <x-ui.input name="recorded_on" type="date" :label="__('Date')" :value="old('recorded_on', now()->toDateString())" required />
                <x-ui.input name="reach" type="number" min="0" :label="__('Reach')" :value="old('reach', 0)" required />
                <x-ui.input name="engagement" type="number" min="0" :label="__('Engagement')" :value="old('engagement', 0)" required />
                <x-ui.input name="clicks" type="number" min="0" :label="__('Clicks')" :value="old('clicks', 0)" required />
                <div class="md:col-span-2">
                    <x-ui.button type="submit">{{ __('Save performance') }}</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    @endif

    @if ($item->archived_at === null && $transitions->isNotEmpty())
        <x-ui.card :title="__('Workflow')">
            <form method="POST" action="{{ route('communication.content.transition', $item) }}" class="grid gap-4">
                @csrf
                <x-ui.select name="to_status" :label="__('Move to')">
                    @foreach ($transitions as $status)
                        <option value="{{ $status->value }}">{{ $status->label() }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input type="datetime-local" name="scheduled_for" :label="__('Publish time')" :value="old('scheduled_for', $item->scheduled_for?->format('Y-m-d\TH:i'))" />
                <x-ui.textarea name="notes" :label="__('Note')" rows="3">{{ old('notes') }}</x-ui.textarea>
                @error('to_status')
                    <p class="text-xs text-destructive" role="alert">{{ $message }}</p>
                @enderror
                @error('scheduled_for')
                    <p class="text-xs text-destructive" role="alert">{{ $message }}</p>
                @enderror
                @error('body')
                    <p class="text-xs text-destructive" role="alert">{{ $message }}</p>
                @enderror
                <x-ui.button type="submit">{{ __('Update status') }}</x-ui.button>
            </form>
        </x-ui.card>
    @endif

    <div class="flex flex-wrap gap-3">
        @can('update', $item)
            <x-ui.button href="{{ route('communication.content.edit', $item) }}" variant="outline">{{ __('Edit') }}</x-ui.button>
        @endcan
        @if ($canArchive && $item->archived_at === null)
            <form method="POST" action="{{ route('communication.content.archive.store', $item) }}">
                @csrf
                <x-ui.button type="submit" variant="outline">{{ __('Archive') }}</x-ui.button>
            </form>
        @endif
        @if ($canArchive && $item->archived_at !== null)
            <form method="POST" action="{{ route('communication.content.restore', $item) }}">
                @csrf
                <x-ui.button type="submit">{{ __('Restore') }}</x-ui.button>
            </form>
        @endif
    </div>

    <x-ui.card :title="__('Approval and workflow log')">
        @if ($item->transitions->isEmpty())
            <p class="text-sm text-muted-foreground">{{ __('No workflow actions yet.') }}</p>
        @else
            <ol class="space-y-3 text-sm">
                @foreach ($item->transitions as $transition)
                    <li class="rounded-xl border border-border p-3">
                        <p class="font-medium">{{ str_replace('_', ' ', $transition->action) }}</p>
                        <p class="text-muted-foreground">
                            {{ $transition->from_status->label() }} to {{ $transition->to_status->label() }}
                            · {{ $transition->user?->name ?? __('Unknown') }}
                            · {{ $transition->created_at?->toDayDateTimeString() }}
                        </p>
                        @if ($transition->notes)
                            <p class="mt-1">{{ $transition->notes }}</p>
                        @endif
                    </li>
                @endforeach
            </ol>
        @endif
    </x-ui.card>
</x-communication.layout>
