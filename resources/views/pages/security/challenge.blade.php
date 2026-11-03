<x-layouts.site title="{{ __('security.two_factor_code') }} | ME2 Foundation" description="Confirm your sign-in with an authenticator code." robots="noindex">
    <x-site.section>
        <div class="mx-auto max-w-md">
            <h1 class="font-display text-3xl">{{ __('security.account_security') }}</h1>
            <p class="mt-4 text-sm leading-relaxed text-muted-foreground">{{ __('security.two_factor_challenge') }}</p>
            <form method="POST" action="{{ route('two-factor.verify') }}" class="mt-6 space-y-4">
                @csrf
                <label class="block text-sm" for="code">{{ __('security.two_factor_code') }}</label>
                <input id="code" name="code" required autocomplete="one-time-code" class="min-h-11 w-full rounded-full border border-border px-4">
                @error('code') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                <button type="submit" class="min-h-11 w-full rounded-full bg-primary px-5 text-sm text-primary-foreground sm:w-auto">{{ __('security.two_factor_confirm') }}</button>
            </form>
        </div>
    </x-site.section>
</x-layouts.site>
