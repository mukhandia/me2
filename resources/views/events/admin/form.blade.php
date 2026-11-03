<x-layouts.site :title="__('Event').' | CoMiC'" :description="__('Event details for the training calendar.')">
    <x-site.section>
        <h1 class="text-3xl font-semibold">{{ $event->exists ? __('Edit event') : __('New event') }}</h1>
        <form method="POST" action="{{ $event->exists ? route('events.admin.update', $event) : route('events.admin.store') }}" class="mt-8 grid max-w-2xl gap-4">
            @csrf
            @if ($event->exists)
                @method('PUT')
            @endif
            <label class="text-sm font-medium">{{ __('Title') }}
                <input name="title" value="{{ old('title', $event->title) }}" required class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
            </label>
            <label class="text-sm font-medium">{{ __('Type') }}
                <select name="type" class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
                    @foreach ($types as $type)
                        <option value="{{ $type->value }}" @selected(old('type', $event->type?->value) === $type->value)>{{ $type->label() }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-sm font-medium">{{ __('Layer') }}
                <select name="layer" class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
                    @foreach ($layers as $layer)
                        <option value="{{ $layer->value }}" @selected(old('layer', $event->layer?->value) === $layer->value)>{{ $layer->label() }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-sm font-medium">{{ __('Church') }}
                <select name="church_id" class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
                    <option value="">{{ __('None') }}</option>
                    @foreach ($churches as $church)
                        <option value="{{ $church->id }}" @selected((string) old('church_id', $event->church_id) === (string) $church->id)>{{ $church->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-sm font-medium">{{ __('Status') }}
                <select name="status" class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(old('status', $event->status?->value) === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-sm font-medium">{{ __('Summary') }}
                <input name="summary" value="{{ old('summary', $event->summary) }}" class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
            </label>
            <label class="text-sm font-medium">{{ __('Description') }}
                <textarea name="description" rows="4" class="mt-2 w-full rounded-xl border border-border px-4 py-3">{{ old('description', $event->description) }}</textarea>
            </label>
            <label class="text-sm font-medium">{{ __('Starts') }}
                <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}" required class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
            </label>
            <label class="text-sm font-medium">{{ __('Ends') }}
                <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $event->ends_at?->format('Y-m-d\TH:i')) }}" class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
            </label>
            <label class="text-sm font-medium">{{ __('Location') }}
                <input name="location" value="{{ old('location', $event->location) }}" class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
            </label>
            <label class="text-sm font-medium">{{ __('Regional hub') }}
                <select name="hub_id" class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
                    <option value="">{{ __('None') }}</option>
                    @foreach ($hubs as $hub)
                        <option value="{{ $hub->id }}" @selected((string) old('hub_id', $event->hub_id) === (string) $hub->id)>{{ $hub->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-sm font-medium">{{ __('Course') }}
                <select name="course_id" class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
                    <option value="">{{ __('None') }}</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected((string) old('course_id', $event->course_id) === (string) $course->id)>{{ $course->title }}</option>
                    @endforeach
                </select>
            </label>
            <button class="min-h-11 rounded-full bg-primary px-5 text-sm text-primary-foreground" type="submit">{{ __('Save event') }}</button>
        </form>
    </x-site.section>
</x-layouts.site>
