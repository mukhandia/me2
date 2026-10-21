<x-layouts.site :title="__('Feedback').' | CoMiC'" :description="__('Feedback after training, an intervention, or mentorship.')">
    <x-site.section>
        <p class="text-sm text-primary">{{ $subject->label() }}</p>
        <h1 class="mt-2 text-3xl font-semibold">{{ $title }}</h1>
        <p class="mt-2 max-w-2xl text-sm text-muted-foreground">{{ __('Tell CoMiC what worked and what should improve.') }}</p>
        @if (session('status'))
            <p class="mt-4 rounded-xl bg-secondary/12 px-4 py-3 text-sm">{{ session('status') }}</p>
        @endif
        <form method="POST" action="{{ $action }}" class="mt-8 grid max-w-xl gap-4">
            @csrf
            <label class="text-sm font-medium">{{ __('You are responding as') }}
                <select name="role" class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
                    @foreach ($roles as $role)
                        <option value="{{ $role->value }}">{{ $role->label() }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-sm font-medium">{{ __('Rating (1–5)') }}
                <input type="number" name="rating" min="1" max="5" value="{{ old('rating', 5) }}" required class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
            </label>
            <label class="text-sm font-medium">{{ __('Programme effectiveness (1–5)') }}
                <input type="number" name="effectiveness" min="1" max="5" value="{{ old('effectiveness', 4) }}" required class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
            </label>
            <label class="text-sm font-medium">{{ __('Areas needing improvement') }}
                <textarea name="improvement_areas" rows="4" class="mt-2 w-full rounded-xl border border-border px-4 py-3">{{ old('improvement_areas') }}</textarea>
            </label>
            <label class="text-sm font-medium">{{ __('Comments') }}
                <textarea name="comments" rows="4" class="mt-2 w-full rounded-xl border border-border px-4 py-3">{{ old('comments') }}</textarea>
            </label>
            <button class="min-h-11 rounded-full bg-primary px-5 text-sm text-primary-foreground" type="submit">{{ __('Submit feedback') }}</button>
        </form>
    </x-site.section>
</x-layouts.site>
