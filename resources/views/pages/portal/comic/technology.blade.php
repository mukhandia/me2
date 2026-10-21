<x-layouts.dashboard
    :title="(__('Technology readiness')).__(' | ME2 Foundation')"
    description="{{ __('Technology readiness assessment for a church.') }}"
    :role="$user->role->portalLabel()"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        title="{{ __('Technology readiness') }}"
        description="{{ $church->name }}"
    />

    @if ($completed)
        <x-ui.card title="{{ __('Latest result') }}">
            <p class="font-display text-3xl">{{ $completed->overall_score === null ? '—' : number_format((float) $completed->overall_score, 2) }} / 5</p>
            <ul class="mt-4 space-y-3 text-sm">
                @forelse ($completed->recommendations ?? [] as $item)
                    <li>
                        <p class="font-medium">{{ $item['title'] }}</p>
                        <p class="text-muted-foreground">{{ $item['body'] }}</p>
                        @if (! empty($guidanceBySlug[$item['slug'] ?? '']))
                            <x-infrastructure.guidance :entries="$guidanceBySlug[$item['slug']]" />
                        @endif
                    </li>
                @empty
                    <li class="text-muted-foreground">{{ __('No technology recommendations for this score.') }}</li>
                @endforelse
            </ul>
        </x-ui.card>
    @endif

    @if ($canEdit)
        <x-ui.card title="{{ $draft ? __('Continue the draft') : __('Rate each area') }}">
            <form method="POST" action="{{ $updateRoute }}" class="space-y-4">
                @csrf
                @method('PUT')
                @foreach ($areas as $area)
                    @php $response = $responses->get($area->id); @endphp
                    <x-ui.select name="scores[{{ $area->id }}]" :label="$area->name">
                        <option value="">{{ __('Not rated') }}</option>
                        @foreach ($scale as $option)
                            <option value="{{ $option['value'] }}" @selected((int) ($response->score ?? 0) === (int) $option['value'])>{{ $option['value'] }} · {{ __($option['label']) }}</option>
                        @endforeach
                    </x-ui.select>
                @endforeach
                <div class="flex flex-wrap gap-2">
                    <x-ui.button type="submit">{{ __('Save draft') }}</x-ui.button>
                    <x-ui.button type="submit" name="complete" value="1" variant="outline">{{ __('Complete and generate recommendations') }}</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    @endif
</x-layouts.dashboard>
