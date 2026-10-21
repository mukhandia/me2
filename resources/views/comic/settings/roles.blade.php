<x-layouts.dashboard
    :title="(__('CoMiC role permissions')).__(' | ME2 Foundation')"
    description="{{ __('Toggle CoMiC role permissions.') }}"
    :role="__('CoMiC')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Role permissions')"
        :description="__('The super administrator keeps full access. Other roles use these saved permissions.')"
    />

    @if (session('status'))
        <p class="rounded-xl border border-border bg-card px-4 py-3 text-sm">{{ session('status') }}</p>
    @endif

    <x-ui.card :title="__('Add a custom role')">
        <form method="POST" action="{{ route('comic.settings.roles.store') }}" class="grid gap-4">
            @csrf
            <x-ui.input :label="__('Role name')" name="label" :value="old('label')" required />
            <x-ui.input :label="__('Summary')" name="summary" :value="old('summary')" />
            <fieldset class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                <legend class="mb-2 text-sm font-medium">{{ __('Permissions') }}</legend>
                @foreach ($permissions as $permission)
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="permissions[]" value="{{ $permission }}" class="size-4" @checked(in_array($permission, old('permissions', []), true))>
                        <span>{{ $permission }}</span>
                    </label>
                @endforeach
            </fieldset>
            <x-ui.button type="submit">{{ __('Add role') }}</x-ui.button>
        </form>
    </x-ui.card>

    <form method="POST" action="{{ route('comic.settings.roles.update') }}" class="space-y-4">
        @csrf
        @method('PUT')
        @foreach ($roles as $role)
            <x-ui.card :title="$role['label']">
                <input type="hidden" name="roles[{{ $role['key'] }}][present]" value="1">
                <p class="text-sm text-muted-foreground">{{ $role['summary'] }}</p>
                <fieldset class="mt-4 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($permissions as $permission)
                        <label class="flex items-center gap-2 text-sm">
                            <input
                                type="checkbox"
                                name="roles[{{ $role['key'] }}][permissions][]"
                                value="{{ $permission }}"
                                class="size-4"
                                @checked(in_array($permission, $role['granted'], true) || in_array('*', $role['granted'], true))
                            >
                            <span>{{ $permission }}</span>
                        </label>
                    @endforeach
                </fieldset>
                @if ($role['custom'])
                    <button
                        type="submit"
                        form="delete-role-{{ $role['key'] }}"
                        class="mt-4 text-sm font-medium text-destructive"
                    >{{ __('Delete custom role') }}</button>
                @endif
            </x-ui.card>
        @endforeach
        <x-ui.button type="submit">{{ __('Save permissions') }}</x-ui.button>
    </form>

    @foreach ($roles as $role)
        @if ($role['custom'])
            <form id="delete-role-{{ $role['key'] }}" method="POST" action="{{ route('comic.settings.roles.destroy', $role['key']) }}">
                @csrf
                @method('DELETE')
            </form>
        @endif
    @endforeach
</x-layouts.dashboard>
