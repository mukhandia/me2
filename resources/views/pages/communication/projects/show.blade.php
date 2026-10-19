<x-communication.layout :title="$project->name" :user="$user" :groups="$groups">
    <x-ui.page-header :title="$project->name" :description="$project->church?->name ?? 'Platform project'">
        <div class="mt-4 flex flex-wrap gap-2">
            <x-ui.badge variant="primary">{{ $project->status->label() }}</x-ui.badge>
            @if ($project->hub_id)
                <x-ui.badge>Hub {{ $project->hub_id }}</x-ui.badge>
            @endif
        </div>
    </x-ui.page-header>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-ui.card title="Campaign">
            <dl class="space-y-4 text-sm">
                <div>
                    <dt class="font-medium">Objective</dt>
                    <dd class="mt-1 text-muted-foreground">{{ $project->campaign_objective }}</dd>
                </div>
                <div>
                    <dt class="font-medium">Target audience</dt>
                    <dd class="mt-1 text-muted-foreground">{{ $project->target_audience }}</dd>
                </div>
                <div>
                    <dt class="font-medium">Key message</dt>
                    <dd class="mt-1">{{ $project->key_message }}</dd>
                </div>
                <div>
                    <dt class="font-medium">Channels</dt>
                    <dd class="mt-2 flex flex-wrap gap-2">
                        @foreach ($project->communication_channels as $channel)
                            <x-ui.badge>{{ $channel }}</x-ui.badge>
                        @endforeach
                    </dd>
                </div>
            </dl>
        </x-ui.card>

        <x-ui.card title="Delivery">
            <dl class="space-y-4 text-sm">
                <div>
                    <dt class="font-medium">Content plan</dt>
                    <dd class="mt-1 whitespace-pre-line text-muted-foreground">{{ $project->content_plan }}</dd>
                </div>
                <div>
                    <dt class="font-medium">Responsible team</dt>
                    <dd class="mt-1 text-muted-foreground">{{ $project->responsible_team }}</dd>
                </div>
                <div>
                    <dt class="font-medium">Timeline</dt>
                    <dd class="mt-1 text-muted-foreground">
                        {{ $project->timeline_start?->toFormattedDateString() ?? 'Not set' }}
                        to
                        {{ $project->timeline_end?->toFormattedDateString() ?? 'Not set' }}
                    </dd>
                    @if ($project->timeline_notes)
                        <dd class="mt-1 whitespace-pre-line text-muted-foreground">{{ $project->timeline_notes }}</dd>
                    @endif
                </div>
                <div>
                    <dt class="font-medium">Budget</dt>
                    <dd class="mt-1 text-muted-foreground">
                        @if ($project->budget_amount !== null)
                            {{ $project->budget_currency }} {{ number_format((float) $project->budget_amount, 2) }}
                        @else
                            Not set
                        @endif
                    </dd>
                    @if ($project->budget_notes)
                        <dd class="mt-1 text-muted-foreground">{{ $project->budget_notes }}</dd>
                    @endif
                </div>
                <div>
                    <dt class="font-medium">Performance indicators</dt>
                    <dd class="mt-1 text-muted-foreground">{{ implode(', ', $project->performance_indicators) }}</dd>
                </div>
                <div>
                    <dt class="font-medium">Results</dt>
                    <dd class="mt-1 whitespace-pre-line text-muted-foreground">{{ $project->results ?: 'No results recorded yet.' }}</dd>
                </div>
            </dl>
        </x-ui.card>
    </div>

    @if ($project->contentItems->isNotEmpty())
        <x-ui.card title="Linked content">
            <ul class="space-y-2 text-sm">
                @foreach ($project->contentItems as $item)
                    <li><a class="hover:text-primary" href="{{ route('communication.content.show', $item) }}">{{ $item->title }}</a> · {{ $item->status->label() }}</li>
                @endforeach
            </ul>
        </x-ui.card>
    @endif

    <div class="flex flex-wrap gap-3">
        @can('update', $project)
            <x-ui.button href="{{ route('communication.projects.edit', $project) }}">Edit</x-ui.button>
        @endcan
        @can('delete', $project)
            <form method="POST" action="{{ route('communication.projects.destroy', $project) }}">
                @csrf
                @method('DELETE')
                <x-ui.button type="submit" variant="destructive">Delete</x-ui.button>
            </form>
        @endcan
    </div>
</x-communication.layout>
