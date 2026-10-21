<x-layouts.dashboard
    :title="(__('CoMiC Settings')).__(' | ME2 Foundation')"
    description="{{ __('Configure CoMiC roles, website content, and reports.') }}"
    :role="__('CoMiC')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('CoMiC Settings')"
        :description="__('Change roles, public page copy, and report definitions without a developer.')"
    />

    <div class="grid gap-4 md:grid-cols-3">
        <x-ui.card :title="__('Role permissions')">
            <p class="text-sm text-muted-foreground">{{ __('Keep the nine CoMiC roles and toggle what each one can do. Add a custom role when a team needs a narrower set.') }}</p>
            <x-ui.button class="mt-4" href="{{ route('comic.settings.roles') }}" size="sm">{{ __('Edit roles') }}</x-ui.button>
        </x-ui.card>
        <x-ui.card :title="__('Website content')">
            <p class="text-sm text-muted-foreground">{{ __('Edit the public CoMiC page copy. Empty fields return to the published wording.') }}</p>
            <x-ui.button class="mt-4" href="{{ route('comic.settings.content') }}" size="sm">{{ __('Edit content') }}</x-ui.button>
        </x-ui.card>
        <x-ui.card :title="__('Report definitions')">
            <p class="text-sm text-muted-foreground">{{ __('Turn report levels on or off and set the title shown on each anonymized report.') }}</p>
            <x-ui.button class="mt-4" href="{{ route('comic.settings.reports') }}" size="sm">{{ __('Edit reports') }}</x-ui.button>
        </x-ui.card>
    </div>

    <x-ui.card :title="__('Related modules')">
        <ul class="space-y-4">
            @foreach ($links as $link)
                <li class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="font-medium">{{ $link['label'] }}</p>
                        <p class="text-sm text-muted-foreground">{{ $link['detail'] }}</p>
                    </div>
                    @if ($link['href'])
                        <x-ui.button href="{{ $link['href'] }}" size="sm" variant="outline">{{ __('Open') }}</x-ui.button>
                    @else
                        <span class="text-sm text-muted-foreground">{{ __('Not available yet') }}</span>
                    @endif
                </li>
            @endforeach
        </ul>
    </x-ui.card>
</x-layouts.dashboard>
