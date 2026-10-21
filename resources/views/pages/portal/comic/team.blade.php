<x-layouts.dashboard
    :title="(__('Communication team')).__(' | ME2 Foundation')"
    description="{{ __('Communication team register for this church.') }}"
    :role="$user->role->portalLabel()"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header title="{{ __('Communication team') }}" :description="$church->name" />
    <p class="text-sm text-muted-foreground">{{ __('Team capacity is a church score. Individual goals and activity reviews are not part of this register.') }}</p>

    @if ($canManage)
        <x-ui.card title="{{ __('Add a team member') }}">
            <form method="POST" action="{{ route('portal.church.team.store') }}" class="grid gap-3 md:grid-cols-2">
                @csrf
                <x-ui.input name="name" label="{{ __('Name') }}" required />
                <x-ui.input name="email" type="email" label="{{ __('Email') }}" />
                <x-ui.select name="comic_team_role_id" label="{{ __('Job role') }}">
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input name="notes" label="{{ __('Notes') }}" />
                <x-ui.button type="submit">{{ __('Add member') }}</x-ui.button>
            </form>
        </x-ui.card>
    @endif

    <x-ui.card title="{{ __('Team register') }}">
        <ul class="space-y-3 text-sm">
            @forelse ($members as $member)
                <li class="flex flex-wrap items-center justify-between gap-3">
                    <span>{{ $member->name }} · {{ $member->role->name ?? __('Role') }}</span>
                    <x-ui.button :href="route('portal.church.team.show', $member)" size="sm" variant="outline">{{ __('Open') }}</x-ui.button>
                </li>
            @empty
                <li class="text-muted-foreground">{{ __('No communication team members are registered for this church.') }}</li>
            @endforelse
        </ul>
    </x-ui.card>
</x-layouts.dashboard>
