<x-layouts.site
    title="{{ __('Optional CoMiC services') }} | ME2 Foundation"
    description="{{ __('Paid training, certification, and consultancy. The assessment and core resources stay free.') }}"
>
    <x-site.section>
        <h1 class="text-4xl font-semibold">{{ __('Optional paid services') }}</h1>
        <p class="mt-4 max-w-3xl text-lg text-muted-foreground">
            {{ __('The assessment, church registration, dashboard, and core resources stay free. ME2 consultancy is optional and never required.') }}
        </p>
        <div class="mt-8 grid gap-4 md:grid-cols-2">
            @foreach ($offerings as $offering)
                <article class="rounded-2xl border border-border bg-card p-5">
                    <p class="text-sm text-primary">{{ $offering->kind->label() }}</p>
                    <h2 class="mt-2 text-2xl font-semibold">{{ $offering->name }}</h2>
                    @if ($offering->summary)
                        <p class="mt-3 text-sm text-muted-foreground">{{ $offering->summary }}</p>
                    @endif
                    <p class="mt-4 font-medium">{{ $offering->priceLabel() }}</p>
                    @if ($offering->seats)
                        <p class="text-sm text-muted-foreground">{{ __(':count seats', ['count' => $offering->seats]) }}</p>
                    @endif
                    @auth
                        @if ($offering->purchasable())
                            <a class="mt-4 inline-flex text-sm font-medium text-primary" href="{{ route('comic.checkout.show', $offering) }}">{{ __('Continue to checkout') }}</a>
                        @elseif ($offering->kind->transactional())
                            <p class="mt-4 text-sm text-muted-foreground">{{ __('An administrator must set the price before this can be bought.') }}</p>
                        @endif
                    @else
                        <a class="mt-4 inline-flex text-sm font-medium text-primary" href="{{ route('login') }}">{{ __('Sign in to continue') }}</a>
                    @endauth
                </article>
            @endforeach
        </div>
        @auth
            <form method="POST" action="{{ route('comic.vouchers.redeem') }}" class="mt-10 max-w-md">
                @csrf
                <label for="code" class="text-sm font-medium">{{ __('Sponsor code') }}</label>
                <input id="code" name="code" value="{{ old('code') }}" class="mt-2 min-h-12 w-full rounded-xl border border-border px-4">
                @error('code')<p class="mt-2 text-sm text-destructive">{{ $message }}</p>@enderror
                <button class="mt-4 rounded-full bg-primary px-5 py-3 text-sm text-primary-foreground" type="submit">{{ __('Apply sponsor code') }}</button>
            </form>
        @endauth
    </x-site.section>
</x-layouts.site>
