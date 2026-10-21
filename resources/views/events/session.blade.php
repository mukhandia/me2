<x-layouts.site :title="$session->displayTitle().' | '.__('Mentorship')" :description="__('A mentorship session for the people involved.')">
    <x-site.section>
        <p class="text-sm text-primary">{{ __('Mentorship') }}</p>
        <h1 class="mt-2 text-4xl font-semibold">{{ $session->displayTitle() }}</h1>
        <p class="mt-3 text-sm text-muted-foreground">
            {{ $session->starts_at?->format('d M Y H:i') }}
            @if ($session->ends_at) – {{ $session->ends_at->format('d M Y H:i') }} @endif
        </p>
        @if ($session->location)
            <p class="mt-1 text-sm text-muted-foreground">{{ $session->location }}</p>
        @endif
        @if ($requestModel?->church)
            <p class="mt-4 text-sm">{{ $requestModel->church->name }}</p>
        @endif
        @if ($session->notes)
            <div class="mt-6 max-w-3xl whitespace-pre-line">{{ $session->notes }}</div>
        @endif
        <p class="mt-6 text-sm text-muted-foreground">{{ __('Only the people involved in this mentorship can see it on the calendar.') }}</p>
        @if ($requestModel)
            <p class="mt-4"><a class="text-primary" href="{{ route('mentorship.requests.show', $requestModel) }}">{{ __('Support request') }}</a></p>
        @endif
    </x-site.section>
</x-layouts.site>
