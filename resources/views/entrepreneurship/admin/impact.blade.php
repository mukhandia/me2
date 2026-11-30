<x-layouts.dashboard
    :title="__('Entrepreneurship impact indicators').' | ME2 Foundation'"
    :description="__('Edit public Entrepreneurship impact indicators.')"
    :role="__('Entrepreneurship')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Impact indicators')"
        :description="__('Add verified indicator values and choose which indicators are public. Values may be left empty.')"
    />

    @if (session('status'))
        <p class="rounded-xl border border-border bg-card px-4 py-3 text-sm">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('portal.admin.entrepreneurship.impact.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        @foreach ($impactGroups as $group)
            <x-ui.card :title="$group['name']">
                <div class="space-y-5">
                    @foreach ($group['indicators'] as $indicator)
                        <div class="grid gap-3 border-b border-border pb-5 last:border-b-0 last:pb-0 md:grid-cols-[minmax(0,1fr)_minmax(12rem,18rem)_auto] md:items-center">
                            <label class="text-sm font-medium" for="indicator-{{ $indicator['key'] }}">
                                {{ $indicator['label'] }}
                            </label>

                            <div>
                                <input
                                    id="indicator-{{ $indicator['key'] }}"
                                    type="text"
                                    name="indicators[{{ $indicator['key'] }}][value]"
                                    value="{{ old('indicators.'.$indicator['key'].'.value', $indicator['value']) }}"
                                    class="w-full rounded-xl border border-border bg-card px-3 py-2 text-sm"
                                    placeholder="{{ __('No value yet') }}"
                                >
                                @error('indicators.'.$indicator['key'].'.value')
                                    <p class="mt-2 text-sm text-destructive">{{ $message }}</p>
                                @enderror
                            </div>

                            <label class="flex min-h-11 items-center gap-2 text-sm">
                                <input type="hidden" name="indicators[{{ $indicator['key'] }}][is_public]" value="0">
                                <input
                                    type="checkbox"
                                    name="indicators[{{ $indicator['key'] }}][is_public]"
                                    value="1"
                                    @checked(old('indicators.'.$indicator['key'].'.is_public', $indicator['is_public']))
                                    class="size-4 rounded border-border"
                                >
                                {{ __('Public') }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </x-ui.card>
        @endforeach

        <x-ui.button type="submit">{{ __('Save indicators') }}</x-ui.button>
    </form>
</x-layouts.dashboard>
