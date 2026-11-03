<x-layouts.learning
    :title="__('Verify a certificate | CoMiC Learning Centre')"
    :description="__('Confirm a CoMiC Learning Centre certificate by number, verification code, or QR code.')"
>
    <x-site.section>
        @include('learning.partials.subnav')
        <p class="text-sm font-medium text-primary">{{ $brand }}</p>
        <h1 class="mt-2 text-4xl font-semibold">{{ __('Verify certificate') }}</h1>
        <p class="mt-4 max-w-2xl text-muted-foreground">{{ __('Enter the certificate number or verification code. Scanning the QR code on a certificate opens this page directly.') }}</p>

        <form method="POST" action="{{ route('learning.verify.store') }}" class="mt-8 max-w-xl">
            @csrf
            <label for="code" class="text-sm font-medium">{{ __('Certificate number or code') }}</label>
            <input id="code" name="code" value="{{ old('code', $code) }}" required maxlength="40" class="mt-2 min-h-12 w-full rounded-xl border border-border bg-surface px-4">
            <div class="mt-4">
                <x-site.action-button>{{ __('Check certificate') }}</x-site.action-button>
            </div>
        </form>

        @if ($searched)
            <div class="mt-10 max-w-xl">
                @if ($certificate)
                    <x-site.panel>
                        <p class="text-sm font-medium text-primary">{{ __('This certificate is valid.') }}</p>
                        <h2 class="mt-3 text-2xl font-semibold">{{ $certificate->participant_name }}</h2>
                        <p class="mt-2">{{ $certificate->course_title }}</p>
                        <p class="mt-2 text-sm text-muted-foreground">{{ $certificate->programme_name }}</p>
                        <dl class="mt-6 grid gap-3 text-sm">
                            <div><dt class="text-muted-foreground">{{ __('Certificate number') }}</dt><dd>{{ $certificate->certificate_number }}</dd></div>
                            <div><dt class="text-muted-foreground">{{ __('Verification code') }}</dt><dd>{{ $certificate->verification_code }}</dd></div>
                            <div><dt class="text-muted-foreground">{{ __('Issued') }}</dt><dd>{{ $certificate->issued_at->format('j F Y') }}</dd></div>
                        </dl>
                    </x-site.panel>
                @else
                    <x-ui.alert variant="danger">{{ __('That certificate could not be verified.') }}</x-ui.alert>
                @endif
            </div>
        @endif
    </x-site.section>
</x-layouts.learning>
