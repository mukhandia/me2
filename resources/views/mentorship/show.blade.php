<x-geography.shell :title="__('Support request')" :user="$user" :groups="$groups">
    <x-ui.page-header
        :title="$supportRequest->areaLabel()"
        :description="$supportRequest->details"
    >
        <p class="text-sm text-muted-foreground">
            {{ $supportRequest->church?->name }}
            · {{ $supportRequest->region?->name ?? __('No region') }}
            · {{ ucfirst($supportRequest->status) }}
        </p>
    </x-ui.page-header>

    @if ($canSchedule)
        <x-ui.card :title="__('Schedule a mentorship session')">
            <p class="text-sm text-muted-foreground">{{ __('Only the people involved in this mentorship can see it on the calendar.') }}</p>
            <form method="POST" action="{{ route('mentorship.requests.sessions.store', $supportRequest) }}" class="mt-4 grid gap-3">
                @csrf
                <label class="text-sm font-medium">{{ __('Title') }}
                    <input name="title" value="{{ old('title') }}" class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
                </label>
                <label class="text-sm font-medium">{{ __('Starts') }}
                    <input type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" required class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
                </label>
                <label class="text-sm font-medium">{{ __('Ends') }}
                    <input type="datetime-local" name="ends_at" value="{{ old('ends_at') }}" class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
                </label>
                <label class="text-sm font-medium">{{ __('Location') }}
                    <input name="location" value="{{ old('location', $supportRequest->location) }}" class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
                </label>
                <label class="text-sm font-medium">{{ __('Session notes') }}
                    <textarea name="notes" rows="3" class="mt-2 w-full rounded-xl border border-border px-4 py-3">{{ old('notes') }}</textarea>
                </label>
                <x-ui.button type="submit">{{ __('Schedule a mentorship session') }}</x-ui.button>
            </form>
            @if ($sessions->isNotEmpty())
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach ($sessions as $session)
                        <li><a class="text-primary" href="{{ route('events.mentorship', $session) }}">{{ $session->displayTitle() }} · {{ $session->starts_at?->format('d M Y H:i') }}</a></li>
                    @endforeach
                </ul>
            @endif
        </x-ui.card>
    @endif

    @if ($supportRequest->assignee)
        <x-ui.alert variant="success">
            {{ __('Assigned to') }} {{ $supportRequest->assignee->user?->name }} ({{ $supportRequest->assignee->capacityLabel() }}).
        </x-ui.alert>
    @endif

    <x-ui.card :title="__('Suggested matches')">
        <ol class="space-y-3 text-sm">
            @forelse ($supportRequest->suggestions as $suggestion)
                <li>
                    <span class="font-medium">{{ $suggestion->rank }}. {{ $suggestion->profile?->user?->name }}</span>
                    <span class="text-muted-foreground">· {{ $suggestion->profile?->capacityLabel() }} · {{ $suggestion->summary() }}</span>
                    @if ($canAssign && $supportRequest->status !== 'assigned')
                        <form method="POST" action="{{ route('mentorship.requests.assign', $supportRequest) }}" class="mt-2">
                            @csrf
                            <input type="hidden" name="expert_profile_id" value="{{ $suggestion->expert_profile_id }}">
                            <x-ui.button type="submit" size="sm">{{ __('Assign') }}</x-ui.button>
                        </form>
                    @endif
                </li>
            @empty
                <li class="text-muted-foreground">{{ __('No approved expert matches this need yet.') }}</li>
            @endforelse
        </ol>
    </x-ui.card>
</x-geography.shell>
