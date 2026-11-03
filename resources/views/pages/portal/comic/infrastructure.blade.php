<x-layouts.dashboard
    :title="(__('Infrastructure status')).__(' | ME2 Foundation')"
    description="{{ __('Rate each church infrastructure area.') }}"
    :role="$user->role->portalLabel()"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        title="{{ __('Infrastructure status') }}"
        description="{{ $church->name }} · {{ __('Existing, Partially Developed, Not Available, or Requires Improvement.') }}"
    />

    <x-ui.card title="{{ __('Infrastructure grid') }}">
        @if ($canEdit)
            <form method="POST" action="{{ $updateRoute }}" class="space-y-4">
                @csrf
                @method('PUT')
                @foreach ($areas as $area)
                    @php $rating = $ratings->get($area->id); @endphp
                    <div class="grid gap-3 border-b border-border pb-4 md:grid-cols-2">
                        <div>
                            <p class="text-sm font-medium">{{ $area->name }}</p>
                            @if ($area->description)
                                <p class="mt-1 text-xs text-muted-foreground">{{ $area->description }}</p>
                            @endif
                        </div>
                        <div class="space-y-2">
                            <x-ui.select name="ratings[{{ $area->id }}]" label="{{ __('Status') }}">
                                <option value="">{{ __('Not rated') }}</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected($rating?->status === $status)>{{ __($status->label()) }}</option>
                                @endforeach
                            </x-ui.select>
                            <x-ui.input name="notes[{{ $area->id }}]" label="{{ __('Notes') }}" :value="$rating?->notes" />
                            @if ($rating && $rating->status !== \App\Enums\ComicInfrastructureStatus::Existing && $area->guidance?->is_active)
                                <x-infrastructure.guidance :entries="[app(\App\Infrastructure\InfraGuidanceLibrary::class)->present($area->guidance)]" />
                            @endif
                        </div>
                    </div>
                @endforeach
                <x-ui.button type="submit">{{ __('Save infrastructure status') }}</x-ui.button>
            </form>
        @else
            <x-comic.infrastructure-grid :church="$church" />
        @endif
    </x-ui.card>
</x-layouts.dashboard>
