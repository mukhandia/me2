<x-layouts.dashboard
    :title="(__('CoMiC programme')).__(' | ME2 Foundation')"
    description="{{ __('Configure infrastructure, team roles, technology readiness, and the maturity index.') }}"
    :role="__('Administrator')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header title="{{ __('CoMiC programme') }}" description="{{ __('Administrators configure the catalogues. Churches rate infrastructure, register teams, and complete technology readiness.') }}" />
    <x-ui.card title="{{ __('Settings') }}">
        <ul class="space-y-3 text-sm">
            <li><a class="text-primary underline" href="{{ route('portal.admin.comic.programme.infrastructure.index') }}">{{ __('Infrastructure areas') }}</a></li>
            <li><a class="text-primary underline" href="{{ route('portal.admin.comic.programme.guidance.index') }}">{{ __('Infrastructure guidance') }}</a></li>
            <li><a class="text-primary underline" href="{{ route('portal.admin.comic.programme.team.index') }}">{{ __('Team roles and skills') }}</a></li>
            <li><a class="text-primary underline" href="{{ route('portal.admin.comic.journey.stages.index') }}">{{ __('Programme stages') }}</a></li>
            <li><a class="text-primary underline" href="{{ route('portal.admin.comic.programme.technology.index') }}">{{ __('Technology readiness') }}</a></li>
            <li><a class="text-primary underline" href="{{ route('portal.admin.comic.programme.maturity.edit') }}">{{ __('Maturity index') }}</a></li>
            <li><a class="text-primary underline" href="{{ route('portal.admin.comic.programme.capacity.edit') }}">{{ __('Team capacity weights') }}</a></li>
        </ul>
    </x-ui.card>
</x-layouts.dashboard>
