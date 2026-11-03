<x-layouts.site :title="$title.' | '.__('Events')" :description="$summary ?? $title">
    <x-site.section>
        <p class="text-sm text-primary">{{ $type }}</p>
        <h1 class="mt-2 text-4xl font-semibold">{{ $title }}</h1>
        <p class="mt-3 text-sm text-muted-foreground">{{ $startsAt?->format('d M Y H:i') }}@if ($endsAt) – {{ $endsAt->format('d M Y H:i') }}@endif</p>
        @if ($location)
            <p class="mt-1 text-sm text-muted-foreground">{{ $location }}</p>
        @endif
        @if ($summary)
            <p class="mt-6 max-w-3xl">{{ $summary }}</p>
        @endif
        @if ($description)
            <div class="mt-4 max-w-3xl whitespace-pre-line">{{ $description }}</div>
        @endif
        <div class="mt-6 flex flex-wrap gap-4 text-sm">
            @if ($hubName)
                <a class="text-primary" href="{{ $hubUrl }}">{{ __('Hub') }}: {{ $hubName }}</a>
            @endif
            @if ($courseTitle)
                <a class="text-primary" href="{{ $courseUrl }}">{{ __('Course') }}: {{ $courseTitle }}</a>
            @endif
        </div>
        @if (session('status'))
            <p class="mt-4 rounded-xl bg-secondary/12 px-4 py-3 text-sm">{{ session('status') }}</p>
        @endif
        @auth
            <form class="mt-6" method="POST" action="{{ $registerUrl }}">
                @csrf
                <button class="min-h-11 rounded-full bg-primary px-5 text-sm text-primary-foreground" type="submit">{{ __('Register') }}</button>
            </form>
        @else
            <p class="mt-6"><a class="text-primary" href="{{ route('login') }}">{{ __('Sign in to register') }}</a></p>
        @endauth
    </x-site.section>
</x-layouts.site>
