<x-layouts.learning active="certification" :title="__('Certificates | CoMiC Learning Centre')" :description="__('Certificates earned at the CoMiC Learning Centre.')">
    <x-site.section>
        @include('learning.partials.subnav')
        <h1 class="text-3xl font-semibold">{{ __('Certificates') }}</h1>
        <div class="mt-8 grid gap-4">
            @forelse ($certificates as $certificate)
                <x-site.panel>
                    <h2 class="text-xl font-semibold">{{ $certificate->course_title }}</h2>
                    <p class="mt-2 text-sm text-muted-foreground">{{ $certificate->certificate_number }} · {{ $certificate->issued_at->format('j F Y') }}</p>
                    <p class="mt-3"><a class="text-primary" href="{{ route('learning.certificates.show', $certificate) }}">{{ __('View certificate') }}</a></p>
                </x-site.panel>
            @empty
                <p>{{ __('You do not have a certificate yet.') }}</p>
            @endforelse
        </div>
    </x-site.section>
</x-layouts.learning>
