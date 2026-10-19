<x-communication.layout :title="$incident->title" :user="$user" :groups="$groups">
    <x-ui.page-header :title="$incident->title" :description="($incident->church?->name ?? 'Platform').' · '.$incident->occurred_at->toDayDateTimeString()">
        <div class="mt-4 flex flex-wrap gap-2">
            <x-ui.badge variant="primary">{{ $incident->status->label() }}</x-ui.badge>
            <x-ui.badge>{{ $incident->severity->label() }}</x-ui.badge>
        </div>
    </x-ui.page-header>

    <x-ui.card title="What is known">
        <p class="whitespace-pre-line text-sm">{{ $incident->description }}</p>
        @if ($incident->location)
            <p class="mt-3 text-sm text-muted-foreground">Location: {{ $incident->location }}</p>
        @endif
        @if ($incident->actions_taken)
            <h3 class="mt-4 font-medium">Actions taken</h3>
            <p class="mt-1 whitespace-pre-line text-sm">{{ $incident->actions_taken }}</p>
        @endif
        <p class="mt-3 text-sm text-muted-foreground">Logged by {{ $incident->logger?->name ?? 'Unknown' }}</p>
    </x-ui.card>

    <x-ui.card title="Incident log">
        <ol class="space-y-3 text-sm">
            @foreach ($incident->logs as $log)
                <li class="rounded-xl border border-border p-3">
                    <p class="whitespace-pre-line">{{ $log->entry }}</p>
                    <p class="mt-1 text-muted-foreground">{{ $log->user?->name }} · {{ $log->created_at?->toDayDateTimeString() }}</p>
                </li>
            @endforeach
        </ol>
        @if ($canLog)
            <form method="POST" action="{{ route('crisis.incidents.logs.store', $incident) }}" class="mt-4 grid gap-3">
                @csrf
                <x-ui.textarea name="entry" label="Log entry" rows="3" required>{{ old('entry') }}</x-ui.textarea>
                <x-ui.select name="status" label="Update status">
                    <option value="">Keep current status</option>
                    @foreach (App\Crisis\IncidentStatus::cases() as $status)
                        <option value="{{ $status->value }}">{{ $status->label() }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.textarea name="actions_taken" label="Actions taken" rows="2">{{ old('actions_taken', $incident->actions_taken) }}</x-ui.textarea>
                <x-ui.button type="submit">Add log entry</x-ui.button>
            </form>
        @endif
    </x-ui.card>

    <x-ui.card title="Post-crisis review">
        @if ($incident->review)
            <dl class="space-y-3 text-sm">
                <div><dt class="font-medium">Summary</dt><dd class="whitespace-pre-line">{{ $incident->review->summary }}</dd></div>
                <div><dt class="font-medium">What worked</dt><dd class="whitespace-pre-line">{{ $incident->review->what_worked }}</dd></div>
                <div><dt class="font-medium">What to improve</dt><dd class="whitespace-pre-line">{{ $incident->review->what_to_improve }}</dd></div>
                <div><dt class="font-medium">Follow-up</dt><dd class="whitespace-pre-line">{{ $incident->review->follow_up_actions }}</dd></div>
            </dl>
        @endif
        @if ($canReview)
            <form method="POST" action="{{ route('crisis.incidents.review.store', $incident) }}" class="mt-4 grid gap-3">
                @csrf
                <x-ui.textarea name="summary" label="Summary" rows="3" required>{{ old('summary', $incident->review->summary ?? '') }}</x-ui.textarea>
                <x-ui.textarea name="what_worked" label="What worked" rows="2">{{ old('what_worked', $incident->review->what_worked ?? '') }}</x-ui.textarea>
                <x-ui.textarea name="what_to_improve" label="What to improve" rows="2">{{ old('what_to_improve', $incident->review->what_to_improve ?? '') }}</x-ui.textarea>
                <x-ui.textarea name="follow_up_actions" label="Follow-up actions" rows="2">{{ old('follow_up_actions', $incident->review->follow_up_actions ?? '') }}</x-ui.textarea>
                <x-ui.button type="submit">Save review</x-ui.button>
            </form>
        @elseif (! $incident->review)
            <p class="text-sm text-muted-foreground">A post-crisis review has not been recorded.</p>
        @endif
    </x-ui.card>
</x-communication.layout>
