<x-layouts.dashboard
    :title="(__('Technology readiness settings')).__(' | ME2 Foundation')"
    description="{{ __('Configure technology areas and recommendation rules.') }}"
    :role="__('Administrator')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header title="{{ __('Technology readiness') }}" description="{{ __('Rules use {area} and {score}. A completed assessment stores the recommendations it generated.') }}">
        <x-ui.button :href="route('portal.admin.comic.programme.index')" variant="outline">{{ __('Programme settings') }}</x-ui.button>
    </x-ui.page-header>

    <x-ui.card title="{{ __('Areas') }}">
        <form method="POST" action="{{ route('portal.admin.comic.programme.technology.areas.store') }}" class="mb-6 grid gap-3 md:grid-cols-2">
            @csrf
            <input type="hidden" name="is_active" value="0">
            <x-ui.input name="name" label="{{ __('New area') }}" required />
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" checked> {{ __('Active') }}</label>
            <x-ui.button type="submit">{{ __('Add area') }}</x-ui.button>
        </form>
        <ul class="space-y-3 text-sm">
            @foreach ($areas as $area)
                <li>
                    <form method="POST" action="{{ route('portal.admin.comic.programme.technology.areas.update', $area) }}" class="grid gap-3 md:grid-cols-2">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="is_active" value="0">
                        <x-ui.input name="name" label="{{ __('Name') }}" :value="$area->name" />
                        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($area->is_active)> {{ __('Active') }}</label>
                        <x-ui.button type="submit" size="sm">{{ __('Save') }}</x-ui.button>
                    </form>
                </li>
            @endforeach
        </ul>
    </x-ui.card>

    <x-ui.card title="{{ __('Recommendation rules') }}">
        <form method="POST" action="{{ route('portal.admin.comic.programme.technology.rules.store') }}" class="mb-6 grid gap-3 md:grid-cols-2">
            @csrf
            <input type="hidden" name="is_active" value="1">
            <x-ui.input name="code" label="{{ __('Code') }}" required />
            <x-ui.select name="comic_tech_area_id" label="{{ __('Area') }}">
                <option value="">{{ __('Any area') }}</option>
                @foreach ($areas as $area)
                    <option value="{{ $area->id }}">{{ $area->name }}</option>
                @endforeach
            </x-ui.select>
            <x-ui.input name="min_score" type="number" label="{{ __('Minimum score') }}" />
            <x-ui.input name="max_score" type="number" label="{{ __('Maximum score') }}" />
            <x-ui.input name="title" label="{{ __('Title') }}" required />
            <x-ui.textarea name="body" label="{{ __('Recommendation') }}" />
            <x-ui.button type="submit">{{ __('Add rule') }}</x-ui.button>
        </form>
        <ul class="space-y-2 text-sm">
            @foreach ($rules as $rule)
                <li class="flex flex-wrap items-center justify-between gap-3">
                    <span>{{ $rule->area->name ?? __('Any area') }} · {{ $rule->min_score }}–{{ $rule->max_score }} · {{ $rule->title }}</span>
                    <form method="POST" action="{{ route('portal.admin.comic.programme.technology.rules.destroy', $rule) }}">
                        @csrf
                        @method('DELETE')
                        <x-ui.button type="submit" size="sm" variant="outline">{{ __('Remove') }}</x-ui.button>
                    </form>
                </li>
            @endforeach
        </ul>
    </x-ui.card>
</x-layouts.dashboard>
