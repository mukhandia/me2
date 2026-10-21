<x-layouts.dashboard
    :title="__('CoMiC roles | ME2 Foundation')"
    :description="__('Assign CoMiC roles and scope.')"
    :role="__('CoMiC')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Roles and permissions')"
        :description="__('Assign a CoMiC role to an existing user. Region, hub, and denomination ids are nullable scope hooks.')"
    />

    <x-ui.card :title="__('Assign a role')">
        <form method="POST" action="{{ route('comic.roles.store') }}" class="grid gap-4 md:grid-cols-2">
            @csrf
            <x-ui.select :label="__('User')" name="user_id" required>
                <option value="">{{ __('Select a user') }}</option>
                @foreach ($users as $account)
                    <option value="{{ $account->id }}" @selected(old('user_id') == $account->id)>
                        {{ $account->name }} ({{ $account->email }})
                    </option>
                @endforeach
            </x-ui.select>

            <x-ui.select :label="__('Role')" name="role" required>
                <option value="">{{ __('Select a role') }}</option>
                @foreach ($roles as $role)
                    @continue ($role === \App\Comic\Access\ComicRole::SuperAdministrator && ! $actorIsSuper)
                    <option value="{{ $role->value }}" @selected(old('role') === $role->value)>
                        {{ $role->label() }}
                    </option>
                @endforeach
                @foreach ($customRoles as $custom)
                    <option value="{{ $custom->role_key }}" @selected(old('role') === $custom->role_key)>
                        {{ $custom->label }}
                    </option>
                @endforeach
            </x-ui.select>

            <x-ui.input :label="__('Church id')" name="church_id" type="number" min="1" :value="old('church_id')" :hint="__('Limits a church administrator to this church.')" />
            <x-ui.input :label="__('Region id')" name="region_id" type="number" min="1" :value="old('region_id')" :hint="__('Limits a regional coordinator. Not a foreign key yet.')" />
            <x-ui.input :label="__('Hub id')" name="hub_id" type="number" min="1" :value="old('hub_id')" :hint="__('Nullable hook for a regional hub.')" />
            <x-ui.input :label="__('Denomination id')" name="denomination_id" type="number" min="1" :value="old('denomination_id')" :hint="__('Nullable hook for denominational reporting.')" />

            <div class="md:col-span-2">
                <x-ui.button type="submit">{{ __('Assign role') }}</x-ui.button>
            </div>
        </form>
    </x-ui.card>

    <x-ui.card :title="__('Current assignments')">
        @if ($assignments->isEmpty())
            <p class="text-sm text-muted-foreground">{{ __('No CoMiC roles have been assigned.') }}</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[40rem] text-left text-sm">
                    <thead class="text-muted-foreground">
                        <tr>
                            <th class="py-2 pr-3 font-medium">{{ __('Person') }}</th>
                            <th class="py-2 pr-3 font-medium">{{ __('Role') }}</th>
                            <th class="py-2 pr-3 font-medium">{{ __('Scope') }}</th>
                            <th class="py-2 font-medium"><span class="sr-only">{{ __('Remove') }}</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($assignments as $assignment)
                            <tr class="border-t border-border">
                                <td class="py-3 pr-3">
                                    <span class="block font-medium">{{ $assignment->user?->name ?? __('Unknown user') }}</span>
                                    <span class="text-muted-foreground">{{ $assignment->user?->email }}</span>
                                </td>
                                <td class="py-3 pr-3">{{ $assignment->role->label() }}</td>
                                <td class="py-3 pr-3 text-muted-foreground">
                                    {{ __('Church') }} {{ $assignment->church_id ?? '—' }},
                                    {{ __('region') }} {{ $assignment->region_id ?? '—' }},
                                    {{ __('hub') }} {{ $assignment->hub_id ?? '—' }}
                                </td>
                                <td class="py-3 text-right">
                                    <form method="POST" action="{{ route('comic.roles.destroy', $assignment) }}">
                                        @csrf
                                        @method('DELETE')
                                        <x-ui.button type="submit" variant="outline" size="sm">{{ __('Remove') }}</x-ui.button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-ui.card>
</x-layouts.dashboard>
