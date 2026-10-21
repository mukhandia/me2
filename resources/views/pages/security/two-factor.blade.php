<x-layouts.site title="{{ __('security.account_security') }} | ME2 Foundation" description="Two-factor authentication for your ME2 and CoMiC account." robots="noindex">
    <x-site.section>
        <div class="mx-auto max-w-xl">
            <h1 class="font-display text-3xl sm:text-4xl">{{ __('security.account_security') }}</h1>
            <p class="mt-4 text-sm leading-relaxed text-muted-foreground">{{ __('security.two_factor_intro') }}</p>

            @if ($required)
                <p class="mt-4 rounded-2xl bg-secondary/12 px-4 py-3 text-sm">{{ __('security.two_factor_required') }}</p>
            @endif

            @if ($requiredRoles !== [])
                <p class="mt-3 text-sm text-muted-foreground">{{ __('security.two_factor_required_roles', ['roles' => implode(', ', $requiredRoles)]) }}</p>
            @endif

            @if (session('status'))
                <p class="mt-4 rounded-2xl bg-secondary/12 px-4 py-3 text-sm">{{ session('status') }}</p>
            @endif

            @if ($recoveryCodes !== [])
                <div class="mt-6 rounded-2xl border border-border p-4">
                    <h2 class="text-sm font-medium">{{ __('security.two_factor_recovery') }}</h2>
                    <ul class="mt-3 grid gap-2 font-mono text-sm sm:grid-cols-2">
                        @foreach ($recoveryCodes as $code)
                            <li>{{ $code }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($user->hasConfirmedTwoFactor())
                <p class="mt-6 text-sm">{{ __('security.two_factor_active') }}</p>
                <form method="POST" action="{{ route('account.two-factor.disable') }}" class="mt-4 space-y-4">
                    @csrf
                    @method('DELETE')
                    <label class="block text-sm" for="password">{{ __('security.password') }}</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" class="min-h-11 w-full rounded-full border border-border px-4">
                    @error('password') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    <button type="submit" class="min-h-11 rounded-full border border-border px-5 text-sm">{{ __('security.two_factor_disable') }}</button>
                </form>
            @elseif ($secret)
                <div class="mt-6 space-y-4">
                    @if ($qrDataUri)
                        <img src="{{ $qrDataUri }}" alt="{{ __('security.two_factor_scan') }}" class="h-44 w-44" data-essential="true">
                    @endif
                    <p class="text-sm text-muted-foreground">{{ __('security.two_factor_manual') }}</p>
                    <p class="break-all font-mono text-sm">{{ $secret }}</p>
                    <form method="POST" action="{{ route('account.two-factor.confirm') }}" class="space-y-3">
                        @csrf
                        <label class="block text-sm" for="code">{{ __('security.two_factor_code') }}</label>
                        <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" required class="min-h-11 w-full rounded-full border border-border px-4">
                        @error('code') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                        <button type="submit" class="min-h-11 rounded-full bg-primary px-5 text-sm text-primary-foreground">{{ __('security.two_factor_confirm') }}</button>
                    </form>
                </div>
            @else
                <form method="POST" action="{{ route('account.two-factor.enable') }}" class="mt-6">
                    @csrf
                    <button type="submit" class="min-h-11 rounded-full bg-primary px-5 text-sm text-primary-foreground">{{ __('security.two_factor_start') }}</button>
                </form>
            @endif

            <p class="mt-8 text-sm"><a class="text-primary underline" href="{{ route('account.privacy') }}">{{ __('security.privacy_link') }}</a></p>
        </div>
    </x-site.section>
</x-layouts.site>
