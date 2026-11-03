<x-layouts.dashboard
    :title="__('Case studies').' | ME2 Foundation'"
    :description="__('Manage CoMiC case studies.')"
    :role="__('CoMiC')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Case studies')"
        :description="__('A story can be published only after consent is recorded.')"
    >
        <div class="pt-3">
            <x-ui.button :href="route('comic.case-studies.create')">{{ __('New case study') }}</x-ui.button>
        </div>
    </x-ui.page-header>

    @if (session('status'))
        <div class="mb-6"><x-ui.alert variant="success">{{ session('status') }}</x-ui.alert></div>
    @endif

    <ul class="space-y-3">
        @forelse ($studies as $study)
            <li class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-border bg-card px-4 py-3 text-sm">
                <div>
                    <p class="font-medium">{{ $study->title }}</p>
                    <p class="text-muted-foreground">
                        {{ $study->isPublic() ? __('Published') : __('Not public') }}
                        · {{ $study->consent_granted ? __('Consent recorded') : __('No consent') }}
                    </p>
                </div>
                <x-ui.button :href="route('comic.case-studies.edit', $study)" variant="outline" size="sm">{{ __('Edit') }}</x-ui.button>
            </li>
        @empty
            <li class="text-sm text-muted-foreground">{{ __('No case studies yet.') }}</li>
        @endforelse
    </ul>
</x-layouts.dashboard>
