<x-layouts.site :title="__('Church event').' | CoMiC'" :description="__('Add an event for your church.')">
    <x-site.section>
        <h1 class="text-3xl font-semibold">{{ $event->exists ? __('Edit church event') : __('New church event') }}</h1>
        <p class="mt-2 max-w-2xl text-sm text-muted-foreground">{{ __('Members of your church can see this event. Mark it public when guests should see it too.') }}</p>
        <form method="POST" action="{{ $event->exists ? route('events.church.update', $event) : route('events.church.store') }}" class="mt-8 grid max-w-2xl gap-4">
            @csrf
            @if ($event->exists)
                @method('PUT')
            @endif
            <label class="text-sm font-medium">{{ __('Title') }}
                <input name="title" value="{{ old('title', $event->title) }}" required class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
            </label>
            @if ($churches->count() > 1)
                <label class="text-sm font-medium">{{ __('Church') }}
                    <select name="church_id" class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
                        @foreach ($churches as $church)
                            <option value="{{ $church->id }}" @selected((string) old('church_id', $event->church_id) === (string) $church->id)>{{ $church->name }}</option>
                        @endforeach
                    </select>
                </label>
            @else
                <input type="hidden" name="church_id" value="{{ $churches->first()?->id }}">
            @endif
            <label class="text-sm font-medium">{{ __('Type') }}
                <select name="type" class="mt-2 min-h-11 w-full rounded-xl border border-border px-4">
                    @foreach ($types as $type)
                        <option value="{{ $type->value }}" @selected(old('type', $event->type?->value) === $type->value)>{{ $type->label() }}</option>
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
            <input type="hidden" name="is_public" value="0">
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_public" value="1" @checked((string) old('is_public', $event->is_public ? '1' : '0') === '1')>
                {{ __('Visible to the public') }}
            </label>
            <button class="min-h-11 rounded-full bg-primary px-5 text-sm text-primary-foreground" type="submit">{{ __('Save church event') }}</button>
        </form>
    </x-site.section>
</x-layouts.site>
