@php
    $expertise = old('expertise', is_array($mentor->expertise) ? implode(', ', $mentor->expertise) : '');
    $guidance = old('guidance_areas', is_array($mentor->guidance_areas) ? implode(', ', $mentor->guidance_areas) : '');
@endphp

<x-layouts.dashboard
    :title="($mentor->exists ? __('Edit mentor') : __('Add mentor')).' | ME2 Foundation'"
    :description="__('Mentor profile and availability.')"
    :role="__('Entrepreneurship')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header :title="$mentor->exists ? __('Edit mentor') : __('Add mentor')" />

    @if (session('status'))
        <p class="mb-4 rounded-xl border border-border bg-card px-4 py-3 text-sm">{{ session('status') }}</p>
    @endif

    <form
        method="POST"
        action="{{ $mentor->exists ? route('portal.admin.entrepreneurship.mentors.update', $mentor) : route('portal.admin.entrepreneurship.mentors.store') }}"
        class="space-y-5"
    >
        @csrf
        @if ($mentor->exists)
            @method('PUT')
        @endif

        <x-ui.input name="name" :label="__('Name')" :value="old('name', $mentor->name)" required />
        <x-ui.input name="user_id" :label="__('Linked user id (optional)')" :value="old('user_id', $mentor->user_id)" />
        <x-ui.textarea name="background" :label="__('Background')" :value="old('background', $mentor->background)" />
        <x-ui.input name="expertise" :label="__('Expertise (comma separated)')" :value="$expertise" />
        <x-ui.input name="guidance_areas" :label="__('Guidance areas (comma separated)')" :value="$guidance" />
        <x-ui.input name="session_format" :label="__('Session format')" :value="old('session_format', $mentor->session_format)" required />
        <x-ui.input type="number" name="duration_minutes" :label="__('Duration (minutes)')" :value="old('duration_minutes', $mentor->duration_minutes)" required />
        <x-ui.input type="number" step="0.01" name="fee" :label="__('Fee')" :value="old('fee', $mentor->fee)" required />
        <x-ui.input name="currency" maxlength="3" :label="__('Currency')" :value="old('currency', $mentor->currency)" required />
        <x-ui.input type="number" name="sort_order" :label="__('Sort order')" :value="old('sort_order', $mentor->sort_order ?? 0)" />
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $mentor->is_published))>
            <span>{{ __('Published') }}</span>
        </label>
        <x-ui.button type="submit">{{ __('Save mentor') }}</x-ui.button>
    </form>

    @if ($mentor->exists)
        <x-ui.card :title="__('Availability slots')" class="mt-10">
            <form method="POST" action="{{ route('portal.admin.entrepreneurship.mentors.slots.store', $mentor) }}" class="mb-6 grid gap-4 sm:grid-cols-2">
                @csrf
                <x-ui.input type="datetime-local" name="starts_at" :label="__('Starts at')" required />
                <x-ui.input type="datetime-local" name="ends_at" :label="__('Ends at')" required />
                <div class="sm:col-span-2">
                    <x-ui.button type="submit">{{ __('Add slot') }}</x-ui.button>
                </div>
            </form>
            @foreach ($mentor->slots as $slot)
                <p class="border-b border-border py-2 text-sm">
                    {{ $slot->starts_at }} → {{ $slot->ends_at }}
                    ({{ $slot->is_available ? __('available') : __('taken') }})
                </p>
            @endforeach
        </x-ui.card>
    @endif
</x-layouts.dashboard>
