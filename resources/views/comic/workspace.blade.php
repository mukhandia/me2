<x-layouts.dashboard
    :title="__('CoMiC workspace | ME2 Foundation')"
    :description="__('Private CoMiC workspace.')"
    :role="__('CoMiC')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('CoMiC workspace')"
        :description="__('Your assigned roles decide which churches, regions, and tools you can open.')"
    />

    <div class="grid gap-6 lg:grid-cols-2">
        <x-ui.card :title="__('Assigned roles')">
            @if ($roles->isEmpty())
                <p class="text-sm text-muted-foreground">{{ __('No CoMiC role is assigned. Platform administrators still have full access through the existing admin role.') }}</p>
            @else
                <ul class="space-y-3">
                    @foreach ($roles as $role)
                        <li>
                            <p class="font-medium">{{ $role->label() }}</p>
                            <p class="text-sm text-muted-foreground">{{ $role->summary() }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-ui.card>

        <x-ui.card :title="__('Scope')">
            @if ($unscoped)
                <p class="text-sm text-muted-foreground">{{ __('This account can see every church and region.') }}</p>
            @else
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted-foreground">{{ __('Churches') }}</dt>
                        <dd>{{ $churchIds === [] ? 'None' : implode(', ', $churchIds) }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted-foreground">{{ __('Regions') }}</dt>
                        <dd>{{ $regionIds === [] ? 'None' : implode(', ', $regionIds) }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted-foreground">{{ __('Hubs') }}</dt>
                        <dd>{{ $hubIds === [] ? 'None' : implode(', ', $hubIds) }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted-foreground">{{ __('Denominations') }}</dt>
                        <dd>{{ $denominationIds === [] ? 'None' : implode(', ', $denominationIds) }}</dd>
                    </div>
                </dl>
            @endif
        </x-ui.card>
    </div>

    <x-ui.card :title="__('Permissions you can use')">
        @if ($permissions->isEmpty())
            <p class="text-sm text-muted-foreground">{{ __('No CoMiC permissions are granted.') }}</p>
        @else
            <ul class="flex flex-wrap gap-2">
                @foreach ($permissions as $permission)
                    <li><x-ui.badge>{{ $permission }}</x-ui.badge></li>
                @endforeach
            </ul>
        @endif
    </x-ui.card>
</x-layouts.dashboard>
