<x-layouts.dashboard
    title="{{ __('Paid service') }} | ME2 Foundation"
    description="{{ __('Edit a CoMiC service price.') }}"
    role="CoMiC"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header :title="$offering->exists ? __('Edit service') : __('Add a service')" :description="__('Leave the price at 0 while it is still a placeholder.')" />
    <form method="POST" action="{{ $offering->exists ? route('comic.payments.offerings.update', $offering) : route('comic.payments.offerings.store') }}" class="grid max-w-xl gap-4">
        @csrf
        @if ($offering->exists)
            @method('PUT')
        @endif
        <label class="text-sm">{{ __('Kind') }}
            <select name="kind" class="mt-2 block min-h-12 w-full rounded-xl border border-border px-4">
                @foreach ($kinds as $kind)
                    <option value="{{ $kind->value }}" @selected(old('kind', $offering->kind?->value) === $kind->value)>{{ $kind->label() }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-sm">{{ __('Name') }}
            <input name="name" value="{{ old('name', $offering->name) }}" required class="mt-2 block min-h-12 w-full rounded-xl border border-border px-4">
        </label>
        <label class="text-sm">{{ __('Summary') }}
            <textarea name="summary" rows="3" class="mt-2 block w-full rounded-xl border border-border px-4 py-3">{{ old('summary', $offering->summary) }}</textarea>
        </label>
        <label class="text-sm">{{ __('Currency') }}
            <input name="currency" value="{{ old('currency', $offering->currency ?: 'KES') }}" maxlength="3" required class="mt-2 block min-h-12 w-full rounded-xl border border-border px-4 uppercase">
        </label>
        <label class="text-sm">{{ __('Price') }}
            <input name="price_amount" type="number" min="0" value="{{ old('price_amount', $offering->price_amount ?? 0) }}" class="mt-2 block min-h-12 w-full rounded-xl border border-border px-4">
        </label>
        <label class="text-sm">{{ __('Seats') }}
            <input name="seats" type="number" min="1" value="{{ old('seats', $offering->seats) }}" class="mt-2 block min-h-12 w-full rounded-xl border border-border px-4">
        </label>
        <label class="text-sm">{{ __('Course') }}
            <select name="course_id" class="mt-2 block min-h-12 w-full rounded-xl border border-border px-4">
                <option value="">{{ __('No course') }}</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected((string) old('course_id', $offering->course_id) === (string) $course->id)>{{ $course->title }}</option>
                @endforeach
            </select>
        </label>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $offering->is_active ?? true))>
            {{ __('Active') }}
        </label>
        <button class="rounded-full bg-primary px-5 py-3 text-sm text-primary-foreground" type="submit">{{ __('Save service') }}</button>
    </form>
</x-layouts.dashboard>
