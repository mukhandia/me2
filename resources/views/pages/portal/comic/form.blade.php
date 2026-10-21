<x-layouts.dashboard
    :title="__('CoMiC assessment | ME2 Foundation')"
    :description="__('Rate the church across the CoMiC framework.')"
    :role="$user->role->portalLabel()"
    :user-name="$user->name"
    :groups="$groups"
>
    @php
        $total = $levels->sum(fn ($level) => $level->categories->sum(fn ($category) => $category->questions->count()));
        $answered = $answers->filter(fn ($score) => $score !== null && $score !== '')->count();
    @endphp

    <x-ui.page-header
        :title="__('Rate your church')"
        :description="__('Scores use the scale CoMiC has configured. Save a draft at any time. The report is generated when every question has an answer.')"
    />

    <x-dashboard.progress-row :label="__('Questions answered')" :value="$total > 0 ? (int) round(($answered / $total) * 100) : 0" />

    @if ($errors->any())
        <x-ui.alert variant="danger">{{ $errors->first() }}</x-ui.alert>
    @endif

    <form method="POST" action="{{ route('portal.church.assessments.update', $assessment) }}" class="space-y-8">
        @csrf
        @method('PUT')

        <x-ui.card :title="__('Scale')">
            <ul class="grid gap-2 text-sm sm:grid-cols-2">
                @foreach ($scale as $option)
                    <li><span class="font-medium">{{ number_format((float) $option->value, 0) }} · {{ $option->label }}.</span> {{ $option->description }}</li>
                @endforeach
            </ul>
        </x-ui.card>

        @foreach ($levels as $level)
            <section class="space-y-4">
                <h2 class="font-display text-2xl">{{ $level->name }}</h2>
                @foreach ($level->categories as $category)
                    <x-ui.card :title="$category->name">
                        @if ($category->description)
                            <p class="mb-4 text-sm text-muted-foreground">{{ $category->description }}</p>
                        @endif
                        <div class="space-y-6">
                            @foreach ($category->questions as $question)
                                <fieldset>
                                    <legend class="text-sm font-medium">{{ $question->prompt }}</legend>
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        @foreach ($scale as $option)
                                            <label class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-3 text-sm">
                                                <input
                                                    type="radio"
                                                    name="answers[{{ $question->id }}]"
                                                    value="{{ $option->value }}"
                                                    @checked((float) ($answers[$question->id] ?? -1) === (float) $option->value)
                                                >
                                                <span>{{ $option->label }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </fieldset>
                            @endforeach
                        </div>
                    </x-ui.card>
                @endforeach
            </section>
        @endforeach

        <div class="flex flex-wrap gap-3">
            <x-ui.button type="submit" name="intent" value="draft" variant="outline">{{ __('Save draft') }}</x-ui.button>
            <x-ui.button type="submit" name="intent" value="complete">{{ __('Complete and generate report') }}</x-ui.button>
        </div>
    </form>
</x-layouts.dashboard>
