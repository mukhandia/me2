<x-layouts.learning :title="__('Attendance | ').($course->title)" :description="__('Mark attendance for ').($course->title).'.'">
    <x-site.section>
        @include('learning.partials.subnav')
        @include('learning.partials.alerts')
        <h1 class="text-3xl font-semibold">{{ __('Attendance ·') }} {{ $course->title }}</h1>

        <form method="POST" action="{{ route('learning.attendance.store', $course) }}" class="mt-8 grid max-w-xl gap-3">
            @csrf
            <input name="title" required placeholder="{{ __('Session title') }}" class="mt-2 min-h-12 rounded-xl border border-border bg-surface px-4">
            <input name="held_on" type="date" required value="{{ now()->toDateString() }}" class="mt-2 min-h-12 rounded-xl border border-border bg-surface px-4">
            <select name="trainer_id" class="mt-2 min-h-12 rounded-xl border border-border bg-surface px-4">
                <option value="">{{ __('Trainer') }}</option>
                @foreach ($course->trainers as $trainer)
                    <option value="{{ $trainer->id }}">{{ $trainer->name }}</option>
                @endforeach
            </select>
            <x-site.action-button>{{ __('Add session') }}</x-site.action-button>
        </form>

        @foreach ($course->attendanceSessions as $session)
            <x-site.panel class="mt-8">
                <h2 class="text-xl font-semibold">{{ $session->title }}</h2>
                <p class="text-sm text-muted-foreground">{{ $session->held_on->format('j F Y') }}</p>
                <form method="POST" action="{{ route('learning.attendance.mark', $session) }}" class="mt-4 grid gap-3">
                    @csrf
                    @forelse ($course->enrollments as $enrollment)
                        @php($current = $session->records->firstWhere('enrollment_id', $enrollment->id)?->status?->value)
                        <fieldset class="rounded-xl border border-border p-3">
                            <legend class="px-1 text-sm">{{ $enrollment->user->name }}</legend>
                            @foreach ($statuses as $status)
                                <label class="mr-4 text-sm">
                                    <input type="radio" name="records[{{ $enrollment->id }}]" value="{{ $status->value }}" @checked($current === $status->value) required>
                                    {{ $status->label() }}
                                </label>
                            @endforeach
                        </fieldset>
                    @empty
                        <p class="text-sm">{{ __('Nobody is registered yet.') }}</p>
                    @endforelse
                    @if ($course->enrollments->isNotEmpty())
                        <x-site.action-button variant="secondary">{{ __('Save attendance') }}</x-site.action-button>
                    @endif
                </form>
            </x-site.panel>
        @endforeach
    </x-site.section>
</x-layouts.learning>
