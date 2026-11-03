<x-layouts.dashboard
    :title="__('CoMiC churches | ME2 Foundation')"
    :description="__('Churches visible within your CoMiC scope.')"
    :role="__('CoMiC')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Churches')"
        :description="$scoped ? __('Showing churches inside your church or region scope.') : __('Showing every registered church.')"
    />

    <x-ui.card :title="__('Directory')">
        @if ($churches->isEmpty())
            <p class="text-sm text-muted-foreground">{{ __('No churches are available in your scope.') }}</p>
        @else
            <ul class="divide-y divide-border">
                @foreach ($churches as $church)
                    <li class="flex flex-wrap items-baseline justify-between gap-2 py-3">
                        <span class="font-medium">{{ $church->name }}</span>
                        <span class="text-sm text-muted-foreground">{{ $church->location ?: __('Location not recorded') }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-ui.card>
</x-layouts.dashboard>
