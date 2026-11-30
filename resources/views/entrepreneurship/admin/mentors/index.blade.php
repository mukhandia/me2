<x-layouts.dashboard
    :title="__('Mentors').' | ME2 Foundation'"
    :description="__('Manage entrepreneurship mentors and bookings.')"
    :role="__('Entrepreneurship')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Mentors')"
        :description="__('Published profiles appear in the entrepreneurship mentor directory.')"
    >
        <div class="flex flex-wrap gap-3 pt-2">
            <x-ui.button :href="route('portal.admin.entrepreneurship.mentors.settings')" variant="secondary">{{ __('Settings') }}</x-ui.button>
            <x-ui.button :href="route('portal.admin.entrepreneurship.mentors.create')">{{ __('Add mentor') }}</x-ui.button>
        </div>
    </x-ui.page-header>

    @if (session('status'))
        <p class="mb-4 rounded-xl border border-border bg-card px-4 py-3 text-sm">{{ session('status') }}</p>
    @endif

    <x-ui.card :title="__('Mentor profiles')" class="mb-8">
        <div class="space-y-3">
            @forelse ($mentors as $mentor)
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border py-3">
                    <div>
                        <p class="font-medium">{{ $mentor->name }}</p>
                        <p class="text-sm text-muted-foreground">
                            {{ $mentor->is_published ? __('Published') : __('Draft') }} · {{ $mentor->fee }} {{ $mentor->currency }}
                        </p>
                    </div>
                    <a href="{{ route('portal.admin.entrepreneurship.mentors.edit', $mentor) }}" class="text-sm underline-offset-4 hover:underline">{{ __('Edit') }}</a>
                </div>
            @empty
                <p class="text-sm text-muted-foreground">{{ __('No mentors yet.') }}</p>
            @endforelse
        </div>
    </x-ui.card>

    <x-ui.card :title="__('Recent bookings')">
        <div class="space-y-3">
            @forelse ($bookings as $booking)
                <div class="border-b border-border py-3 text-sm">
                    <p class="font-medium">{{ $booking->reference }} · {{ $booking->mentor?->name }}</p>
                    <p class="text-muted-foreground">{{ $booking->entrepreneur_name }} · {{ $booking->booking_status->value }} / {{ $booking->payment_status->value }}</p>
                </div>
            @empty
                <p class="text-sm text-muted-foreground">{{ __('No bookings yet.') }}</p>
            @endforelse
        </div>
    </x-ui.card>
</x-layouts.dashboard>
