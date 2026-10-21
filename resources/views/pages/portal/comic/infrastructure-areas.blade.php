<x-layouts.dashboard
    :title="(__('Infrastructure areas')).__(' | ME2 Foundation')"
    description="{{ __('Configure the infrastructure status grid.') }}"
    :role="__('Administrator')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header title="{{ __('Infrastructure areas') }}" description="{{ __('Churches rate each active area.') }}">
        <x-ui.button :href="route('portal.admin.comic.programme.index')" variant="outline">{{ __('Programme settings') }}</x-ui.button>
    </x-ui.page-header>

    <x-ui.card title="{{ __('Add an area') }}">
        <form method="POST" action="{{ route('portal.admin.comic.programme.infrastructure.store') }}" class="grid gap-3 md:grid-cols-2">
            @csrf
            <input type="hidden" name="is_active" value="0">
            <x-ui.input name="name" label="{{ __('Name') }}" required />
            <x-ui.input name="sort_order" type="number" label="{{ __('Sort order') }}" value="0" />
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" checked> {{ __('Active') }}</label>
            <x-ui.button type="submit">{{ __('Add area') }}</x-ui.button>
        </form>
    </x-ui.card>

    <x-ui.card title="{{ __('Configured areas') }}">
        <ul class="space-y-4 text-sm">
            @foreach ($areas as $area)
                <li>
                    <form method="POST" action="{{ route('portal.admin.comic.programme.infrastructure.update', $area) }}" class="grid gap-3 md:grid-cols-2">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="is_active" value="0">
                        <x-ui.input name="name" label="{{ __('Name') }}" :value="$area->name" />
                        <x-ui.input name="sort_order" type="number" label="{{ __('Sort order') }}" :value="$area->sort_order" />
                        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($area->is_active)> {{ __('Active') }}</label>
                        <x-ui.button type="submit" size="sm">{{ __('Save') }}</x-ui.button>
                    </form>
                </li>
            @endforeach
        </ul>
    </x-ui.card>
</x-layouts.dashboard>
