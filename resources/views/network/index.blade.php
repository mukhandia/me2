<x-layouts.dashboard
    :title="__('Network applications').' | ME2 Foundation'"
    :description="__('Review CoMiC network applications.')"
    :role="__('CoMiC')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Network applications')"
        :description="__('Approve an applicant to create or activate their mentorship expert profile. Reject leaves the profile inactive.')"
    />

    @if (session('status'))
        <div class="mb-6"><x-ui.alert variant="success">{{ session('status') }}</x-ui.alert></div>
    @endif

    <div class="space-y-4">
        @forelse ($applications as $application)
            <x-ui.card>
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-medium">{{ $application->name }}</h2>
                        <p class="text-sm text-muted-foreground">{{ $application->email }}</p>
                    </div>
                    <p class="text-sm font-medium">{{ ucfirst($application->status) }}</p>
                </div>
                <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-muted-foreground">{{ __('Profession') }}</dt><dd>{{ $application->profession?->label() ?? __('Not recorded') }}</dd></div>
                    <div><dt class="text-muted-foreground">{{ __('Availability') }}</dt><dd>{{ $application->availability ? __(config('mentorship.availability.'.$application->availability, $application->availability)) : '—' }}</dd></div>
                    <div><dt class="text-muted-foreground">{{ __('Location') }}</dt><dd>{{ collect([$application->county, $application->region, $application->country])->filter()->implode(', ') ?: '—' }}</dd></div>
                    <div><dt class="text-muted-foreground">{{ __('Support areas') }}</dt><dd>{{ collect($application->support_areas ?? [])->map(fn ($area) => __(config('mentorship.areas.'.$area, $area)))->implode(', ') ?: '—' }}</dd></div>
                </dl>
                @if ($application->expertise)
                    <p class="mt-3 text-sm"><span class="text-muted-foreground">{{ __('Expertise') }}:</span> {{ $application->expertise }}</p>
                @endif
                @if ($application->experience)
                    <p class="mt-2 text-sm"><span class="text-muted-foreground">{{ __('Experience') }}:</span> {{ $application->experience }}</p>
                @endif
                @if ($application->status === 'pending')
                    <div class="mt-4 flex flex-wrap gap-3">
                        <form method="POST" action="{{ route('comic.network.approve', $application) }}">
                            @csrf
                            <x-ui.button type="submit">{{ __('Approve') }}</x-ui.button>
                        </form>
                        <form method="POST" action="{{ route('comic.network.reject', $application) }}">
                            @csrf
                            <x-ui.button type="submit" variant="outline">{{ __('Reject') }}</x-ui.button>
                        </form>
                    </div>
                @endif
            </x-ui.card>
        @empty
            <p class="text-sm text-muted-foreground">{{ __('No network applications yet.') }}</p>
        @endforelse
    </div>
</x-layouts.dashboard>
