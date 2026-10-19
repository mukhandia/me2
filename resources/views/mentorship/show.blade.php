<x-geography.shell title="Support request" :user="$user" :groups="$groups">
    <x-ui.page-header
        :title="$supportRequest->areaLabel()"
        :description="$supportRequest->details"
    >
        <p class="text-sm text-muted-foreground">
            {{ $supportRequest->church?->name }}
            · {{ $supportRequest->region?->name ?? 'No region' }}
            · {{ ucfirst($supportRequest->status) }}
        </p>
    </x-ui.page-header>

    @if ($supportRequest->assignee)
        <x-ui.alert variant="success">
            Assigned to {{ $supportRequest->assignee->user?->name }} ({{ $supportRequest->assignee->capacityLabel() }}).
        </x-ui.alert>
    @endif

    <x-ui.card title="Suggested matches">
        <ol class="space-y-3 text-sm">
            @forelse ($supportRequest->suggestions as $suggestion)
                <li>
                    <span class="font-medium">{{ $suggestion->rank }}. {{ $suggestion->profile?->user?->name }}</span>
                    <span class="text-muted-foreground">· {{ $suggestion->profile?->capacityLabel() }} · {{ $suggestion->summary() }}</span>
                    @if ($canAssign && $supportRequest->status !== 'assigned')
                        <form method="POST" action="{{ route('mentorship.requests.assign', $supportRequest) }}" class="mt-2">
                            @csrf
                            <input type="hidden" name="expert_profile_id" value="{{ $suggestion->expert_profile_id }}">
                            <x-ui.button type="submit" size="sm">Assign</x-ui.button>
                        </form>
                    @endif
                </li>
            @empty
                <li class="text-muted-foreground">No approved expert matches this need yet.</li>
            @endforelse
        </ol>
    </x-ui.card>
</x-geography.shell>
