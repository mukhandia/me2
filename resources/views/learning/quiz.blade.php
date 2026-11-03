<x-layouts.learning :title="($quiz->title).__(' | CoMiC Learning Centre')" :description="__('Quiz for :title.', ['title' => $enrollment->course->title])">
    <x-site.section>
        @include('learning.partials.subnav')
        @include('learning.partials.alerts')
        <p class="text-sm text-muted-foreground"><a href="{{ route('learning.learn', $enrollment) }}">{{ $enrollment->course->title }}</a></p>
        <h1 class="mt-2 text-3xl font-semibold">{{ $quiz->title }}</h1>
        <p class="mt-2 text-sm text-muted-foreground">{{ __('Pass mark') }} {{ $quiz->pass_score }}%.</p>

        @if ($attempts->isNotEmpty())
            <p class="mt-4 text-sm">{{ __('Latest score:') }} {{ $attempts->first()->score }}% {{ $attempts->first()->passed ? __('(passed)') : __('(not passed)') }}</p>
        @endif

        <form method="POST" action="{{ route('learning.quizzes.store', [$enrollment, $quiz]) }}" class="mt-8 grid max-w-3xl gap-8">
            @csrf
            @foreach ($quiz->questions as $question)
                <fieldset>
                    <legend class="font-medium">{{ $question->prompt }}</legend>
                    <div class="mt-3 grid gap-2">
                        @foreach ($question->options as $index => $option)
                            <label class="flex items-center gap-3 rounded-xl border border-border px-4 py-3">
                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $index }}" required>
                                <span>{{ $option }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
            <div>
                <x-site.action-button>{{ __('Submit quiz') }}</x-site.action-button>
            </div>
        </form>
    </x-site.section>
</x-layouts.learning>
