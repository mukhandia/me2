<x-communication.layout title="Communication projects" :user="$user" :groups="$groups">
    <x-ui.page-header title="Communication projects" description="Plan campaigns with an objective, audience, message, channels, content, team, timeline, budget, indicators, and results.">
        <div class="mt-4 flex flex-wrap gap-3">
            @can('create', App\Models\Communication\CommunicationProject::class)
                <x-ui.button href="{{ route('communication.projects.create') }}" variant="primary">New project</x-ui.button>
            @endcan
        </div>
    </x-ui.page-header>

    @if ($templates->isNotEmpty())
        <x-ui.card title="Start from a template">
            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($templates as $template)
                    <form method="POST" action="{{ route('communication.projects.store-from-template', $template) }}" class="rounded-xl border border-border p-4">
                        @csrf
                        <h3 class="font-display text-lg">{{ $template->name }}</h3>
                        <p class="mt-2 text-sm text-muted-foreground">{{ $template->description }}</p>
                        @can('create', App\Models\Communication\CommunicationProject::class)
                            <x-ui.button type="submit" variant="outline" size="sm" class="mt-4">Use template</x-ui.button>
                        @endcan
                    </form>
                @endforeach
            </div>
        </x-ui.card>
    @endif

    <x-ui.card title="Projects">
        @if ($projects->isEmpty())
            <x-ui.alert>No communication projects yet.</x-ui.alert>
        @else
            <ul class="divide-y divide-border">
                @foreach ($projects as $project)
                    <li class="flex flex-col gap-2 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <a href="{{ route('communication.projects.show', $project) }}" class="font-medium hover:text-primary">{{ $project->name }}</a>
                            <p class="text-sm text-muted-foreground">{{ $project->church?->name ?? 'Platform' }} · {{ $project->status->label() }}</p>
                        </div>
                        <x-ui.badge>{{ $project->key_message }}</x-ui.badge>
                    </li>
                @endforeach
            </ul>
            <div class="mt-4">{{ $projects->links() }}</div>
        @endif
    </x-ui.card>
</x-communication.layout>
