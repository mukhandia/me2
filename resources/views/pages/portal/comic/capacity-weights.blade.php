<x-layouts.dashboard
    title="{{ __('Team capacity weights') }} | ME2 Foundation"
    description="{{ __('Configure the church communication team capacity score.') }}"
    :role="__('Administrator')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header title="{{ __('Team capacity weights') }}" description="{{ __('The church score is a weighted average of the dimensions that have data. It never ranks individual people.') }}">
        <x-ui.button :href="route('portal.admin.comic.programme.index')" variant="outline">{{ __('Programme settings') }}</x-ui.button>
    </x-ui.page-header>

    <form method="POST" action="{{ route('portal.admin.comic.programme.capacity.update') }}" class="space-y-6">
        @csrf
        @method('PUT')
        <x-ui.card title="{{ __('Weights') }}">
            <div class="space-y-4">
                @foreach ($weights as $weight)
                    <div class="grid gap-3 md:grid-cols-3">
                        <input type="hidden" name="weights[{{ $weight->id }}][is_active]" value="0">
                        <x-ui.input name="weights[{{ $weight->id }}][label]" label="{{ __('Dimension') }}" :value="$weight->label" />
                        <x-ui.input name="weights[{{ $weight->id }}][weight]" type="number" label="{{ __('Weight') }}" :value="$weight->weight" />
                        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="weights[{{ $weight->id }}][is_active]" value="1" @checked($weight->is_active)> {{ __('Include') }}</label>
                    </div>
                @endforeach
            </div>
        </x-ui.card>
        <x-ui.button type="submit">{{ __('Save team capacity weights') }}</x-ui.button>
    </form>
</x-layouts.dashboard>
