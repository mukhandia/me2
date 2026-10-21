<x-layouts.dashboard
    :title="(__('Team catalogue')).__(' | ME2 Foundation')"
    description="{{ __('Configure communication team roles and skill areas.') }}"
    :role="__('Administrator')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header title="{{ __('Team roles and skills') }}" description="{{ __('Roles and skill areas are shared data. Churches assign them to people.') }}">
        <x-ui.button :href="route('portal.admin.comic.programme.index')" variant="outline">{{ __('Programme settings') }}</x-ui.button>
    </x-ui.page-header>

    <x-ui.card title="{{ __('Job roles') }}">
        <form method="POST" action="{{ route('portal.admin.comic.programme.roles.store') }}" class="mb-6 grid gap-3 md:grid-cols-2">
            @csrf
            <input type="hidden" name="is_active" value="0">
            <x-ui.input name="name" label="{{ __('New role') }}" required />
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" checked> {{ __('Active') }}</label>
            <x-ui.button type="submit">{{ __('Add role') }}</x-ui.button>
        </form>
        <ul class="space-y-4 text-sm">
            @foreach ($roles as $role)
                <li>
                    <form method="POST" action="{{ route('portal.admin.comic.programme.roles.update', $role) }}" class="grid gap-3 md:grid-cols-2">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="is_active" value="0">
                        <x-ui.input name="name" label="{{ __('Name') }}" :value="$role->name" />
                        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($role->is_active)> {{ __('Active') }}</label>
                        <x-ui.button type="submit" size="sm">{{ __('Save') }}</x-ui.button>
                    </form>
                </li>
            @endforeach
        </ul>
    </x-ui.card>

    <x-ui.card title="{{ __('Skill areas') }}">
        <form method="POST" action="{{ route('portal.admin.comic.programme.skills.store') }}" class="mb-6 grid gap-3 md:grid-cols-2">
            @csrf
            <input type="hidden" name="is_active" value="0">
            <x-ui.input name="name" label="{{ __('New skill') }}" required />
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" checked> {{ __('Active') }}</label>
            <x-ui.button type="submit">{{ __('Add skill') }}</x-ui.button>
        </form>
        <ul class="space-y-4 text-sm">
            @foreach ($skills as $skill)
                <li>
                    <form method="POST" action="{{ route('portal.admin.comic.programme.skills.update', $skill) }}" class="grid gap-3 md:grid-cols-2">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="is_active" value="0">
                        <x-ui.input name="name" label="{{ __('Name') }}" :value="$skill->name" />
                        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($skill->is_active)> {{ __('Active') }}</label>
                        <x-ui.button type="submit" size="sm">{{ __('Save') }}</x-ui.button>
                    </form>
                </li>
            @endforeach
        </ul>
    </x-ui.card>
</x-layouts.dashboard>
