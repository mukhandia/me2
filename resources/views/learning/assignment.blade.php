<x-layouts.learning :title="($assignment->title).__(' | CoMiC Learning Centre')" :description="__('Assignment for :title.', ['title' => $enrollment->course->title])">
    <x-site.section>
        @include('learning.partials.subnav')
        @include('learning.partials.alerts')
        <p class="text-sm text-muted-foreground"><a href="{{ route('learning.learn', $enrollment) }}">{{ $enrollment->course->title }}</a></p>
        <h1 class="mt-2 text-3xl font-semibold">{{ $assignment->title }}</h1>
        @if ($assignment->instructions)
            <p class="mt-4 max-w-3xl whitespace-pre-line">{{ $assignment->instructions }}</p>
        @endif
        <p class="mt-2 text-sm text-muted-foreground">{{ __('Passing score') }} {{ $assignment->passingScore() }} of {{ $assignment->max_score }}.</p>

        @if ($submission)
            <p class="mt-4 text-sm">{{ __('Status:') }} {{ $submission->status->label() }} @if ($submission->score !== null) {{ __('· Score') }} {{ $submission->score }} @endif</p>
        @endif

        <form method="POST" action="{{ route('learning.assignments.store', [$enrollment, $assignment]) }}" class="mt-8 max-w-3xl">
            @csrf
            <label for="body" class="text-sm font-medium">{{ __('Your response') }}</label>
            <textarea id="body" name="body" rows="8" required class="mt-2 w-full rounded-xl border border-border bg-surface px-4 py-3">{{ old('body', $submission->body ?? '') }}</textarea>
            <div class="mt-4">
                <x-site.action-button>{{ __('Submit assignment') }}</x-site.action-button>
            </div>
        </form>
    </x-site.section>
</x-layouts.learning>
