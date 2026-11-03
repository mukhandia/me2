<x-communication.layout :title="__('Audience analysis')" :user="$user" :groups="$nav">
    <x-ui.page-header
        :title="__('Audience analysis')"
        :description="__('Record broad audience groups and aggregated results. CoMiC does not track individual people.')"
    />

    @if ($churches->count() > 1)
        <x-ui.card :title="__('Church')">
            <ul class="flex flex-wrap gap-2">
                @foreach ($churches as $option)
                    <li>
                        <x-ui.button href="{{ route('communication.audience.index', ['church' => $option->id]) }}" variant="{{ $church?->id === $option->id ? 'primary' : 'outline' }}" size="sm">{{ $option->name }}</x-ui.button>
                    </li>
                @endforeach
            </ul>
        </x-ui.card>
    @endif

    @if ($church)
        <p class="text-sm text-muted-foreground">{{ $church->name }}</p>

        @if ($canRecord)
            <x-ui.card :title="__('Add audience group')">
                <form method="POST" action="{{ route('communication.audience.groups.store') }}" class="grid gap-4">
                    @csrf
                    <input type="hidden" name="church_id" value="{{ $church->id }}">
                    <x-ui.input name="name" :label="__('Group name')" :hint="__('Examples: youth, young adults, parents, seniors.')" :value="old('name')" required />
                    <x-ui.button type="submit">{{ __('Add audience group') }}</x-ui.button>
                </form>
            </x-ui.card>

            <x-ui.card :title="__('Aggregated result')">
                <form method="POST" action="{{ route('communication.audience.observations.store') }}" class="grid gap-4 md:grid-cols-2">
                    @csrf
                    <input type="hidden" name="church_id" value="{{ $church->id }}">
                    <x-ui.select name="audience_group_id" :label="__('Audience group')">
                        <option value="">{{ __('Unspecified') }}</option>
                        @foreach ($groups as $group)
                            <option value="{{ $group->id }}" @selected((string) old('audience_group_id') === (string) $group->id)>{{ $group->name }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.input name="channel" :label="__('Channel')" :value="old('channel')" required />
                    <x-ui.input name="content_type" :label="__('Content type')" :value="old('content_type')" required />
                    <x-ui.input name="campaign" :label="__('Campaign')" :value="old('campaign')" />
                    <x-ui.input name="recorded_on" type="date" :label="__('Date')" :value="old('recorded_on', now()->toDateString())" required />
                    <x-ui.input name="reach" type="number" min="0" :label="__('Reach')" :value="old('reach', 0)" required />
                    <x-ui.input name="engagement" type="number" min="0" :label="__('Engagement')" :value="old('engagement', 0)" required />
                    <x-ui.input name="clicks" type="number" min="0" :label="__('Clicks')" :value="old('clicks', 0)" required />
                    <div class="md:col-span-2">
                        <x-ui.button type="submit">{{ __('Save aggregated result') }}</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        @endif

        <x-ui.card :title="__('Suggestions')">
            <ul class="space-y-2 text-sm">
                @foreach ($suggestions as $suggestion)
                    <li>{{ $suggestion }}</li>
                @endforeach
            </ul>
            @if ($canAskAi)
                <form method="POST" action="{{ route('communication.audience.suggest') }}" class="mt-4 grid gap-3">
                    @csrf
                    <input type="hidden" name="church_id" value="{{ $church->id }}">
                    <p class="text-sm text-muted-foreground">{{ __('AI suggestion uses only these aggregated totals.') }}</p>
                    <x-ui.button type="submit">{{ __('Ask AI for a draft suggestion') }}</x-ui.button>
                </form>
            @endif
        </x-ui.card>
    @endif
</x-communication.layout>
