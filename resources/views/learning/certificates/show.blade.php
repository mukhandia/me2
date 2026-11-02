<x-layouts.learning active="certification" :title="__('Certificate ').($certificate->certificate_number)" :description="__('Digital certificate from the CoMiC Learning Centre.')">
    <x-site.section>
        @include('learning.partials.subnav')
        <article class="mx-auto max-w-4xl rounded-3xl border border-border bg-card px-8 py-12 text-center shadow-soft sm:px-16">
            <img src="{{ asset('images/me2-logo.png') }}" alt="{{ __('ME2 Foundation') }}" class="mx-auto h-14 w-auto">
            <p class="mt-6 text-sm font-medium uppercase tracking-[0.2em] text-primary">{{ $brand }}</p>
            <h1 class="mt-4 text-4xl font-semibold">{{ __('Certificate of completion') }}</h1>
            <p class="mt-8 text-muted-foreground">{{ __('This certifies that') }}</p>
            <p class="mt-2 text-3xl font-semibold">{{ $certificate->participant_name }}</p>
            <p class="mt-6 text-muted-foreground">{{ __('has completed') }}</p>
            <p class="mt-2 text-2xl font-semibold">{{ $certificate->course_title }}</p>
            <p class="mt-2 text-muted-foreground">{{ $certificate->programme_name }}</p>
            <p class="mt-6">{{ __('Issued') }} {{ $certificate->issued_at->format('j F Y') }}</p>
            <dl class="mx-auto mt-8 grid max-w-lg gap-2 text-sm sm:grid-cols-2">
                <div><dt class="text-muted-foreground">{{ __('Certificate number') }}</dt><dd>{{ $certificate->certificate_number }}</dd></div>
                <div><dt class="text-muted-foreground">{{ __('Verification code') }}</dt><dd>{{ $certificate->verification_code }}</dd></div>
            </dl>
            <img src="{{ $qrDataUri }}" alt="{{ __('QR code linking to certificate verification') }}" class="mx-auto mt-8 h-36 w-36">
            <p class="mt-3 text-sm text-muted-foreground">{{ __('Scan to verify this certificate.') }}</p>
            <p class="mt-8">
                <a class="text-primary" href="{{ route('learning.certificates.pdf', $certificate) }}">{{ __('Download PDF') }}</a>
            </p>
        </article>
    </x-site.section>
</x-layouts.learning>
