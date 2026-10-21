<x-layouts.dashboard
    :title="(__('Maturity index')).__(' | ME2 Foundation')"
    description="{{ __('Configure CoMiC maturity weights and stage thresholds.') }}"
    :role="__('Administrator')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header title="{{ __('CoMiC Maturity Index') }}" description="{{ __('The index combines Foundation, Systems, Capacity, Infrastructure, Technology, and Implementation. The highest stage whose minimum score is at or below the index is used.') }}">
        <x-ui.button :href="route('portal.admin.comic.programme.index')" variant="outline">{{ __('Programme settings') }}</x-ui.button>
    </x-ui.page-header>

    <form method="POST" action="{{ route('portal.admin.comic.programme.maturity.update') }}" class="space-y-6">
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
        <x-ui.card title="{{ __('Stages') }}">
            <div class="space-y-4">
                @foreach ($stages as $stage)
                    <div class="grid gap-3 md:grid-cols-3">
                        <x-ui.input name="stages[{{ $stage->id }}][name]" label="{{ __('Stage') }}" :value="$stage->name" />
                        <x-ui.input name="stages[{{ $stage->id }}][min_score]" type="number" label="{{ __('Minimum score') }}" :value="$stage->min_score" />
                        <x-ui.input name="stages[{{ $stage->id }}][description]" label="{{ __('Description') }}" :value="$stage->description" />
                    </div>
                @endforeach
            </div>
        </x-ui.card>
        <x-ui.button type="submit">{{ __('Save maturity settings') }}</x-ui.button>
    </form>
</x-layouts.dashboard>
