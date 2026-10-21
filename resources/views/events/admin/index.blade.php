<x-layouts.site :title="__('Manage events').' | CoMiC'" :description="__('Create and update the training calendar.')">
    <x-site.section>
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-3xl font-semibold">{{ __('Manage events') }}</h1>
            <a class="text-primary" href="{{ route('events.admin.create') }}">{{ __('New event') }}</a>
        </div>
        @if (session('status'))
            <p class="mt-4 rounded-xl bg-secondary/12 px-4 py-3 text-sm">{{ session('status') }}</p>
        @endif
        <ul class="mt-8 space-y-4">
            @foreach ($events as $event)
                <li class="rounded-2xl border border-border p-5">
                    <p class="text-sm text-primary">{{ $event->layer->label() }} · {{ $event->type->label() }} · {{ $event->status->label() }}</p>
                    <h2 class="text-xl font-semibold">{{ $event->title }}</h2>
                    <p class="mt-1 text-sm text-muted-foreground">{{ $event->starts_at?->format('d M Y H:i') }}</p>
                    <div class="mt-3 flex gap-4 text-sm">
                        <a class="text-primary" href="{{ route('events.admin.edit', $event) }}">{{ __('Edit') }}</a>
                        @if ($event->status->value !== 'cancelled')
                            <form method="POST" action="{{ route('events.admin.cancel', $event) }}">
                                @csrf
                                <button class="text-primary underline" type="submit">{{ __('Cancel event') }}</button>
                            </form>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    </x-site.section>
</x-layouts.site>
