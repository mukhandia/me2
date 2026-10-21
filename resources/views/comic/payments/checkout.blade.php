<x-layouts.site
    title="{{ __('Checkout') }} | ME2 Foundation"
    description="{{ $offering->name }}"
>
    <x-site.section>
        <h1 class="text-4xl font-semibold">{{ __('Checkout') }}</h1>
        <p class="mt-4 max-w-3xl text-muted-foreground">{{ $offering->name }} · {{ $offering->priceLabel() }}</p>
        <p class="mt-2 max-w-3xl text-sm text-muted-foreground">{{ __('Buying this service is optional. The free assessment, registration, dashboard, and core resources stay available.') }}</p>
        @if (session('status'))
            <p class="mt-4 text-sm">{{ session('status') }}</p>
        @endif
        <form method="POST" action="{{ route('comic.checkout.store', $offering) }}" class="mt-8 grid max-w-xl gap-4">
            @csrf
            <fieldset>
                <legend class="text-sm font-medium">{{ __('Payment method') }}</legend>
                <div class="mt-3 grid gap-2">
                    @foreach ($drivers as $driver)
                        <label class="flex items-center gap-2 text-sm">
                            <input type="radio" name="driver" value="{{ $driver->driver() }}" @checked(old('driver', $drivers[0]->driver()) === $driver->driver()) required>
                            {{ $driver->label() }}
                        </label>
                    @endforeach
                </div>
                @error('driver')<p class="mt-2 text-sm text-destructive">{{ $message }}</p>@enderror
            </fieldset>
            @if ($churches->isNotEmpty())
                <label class="text-sm font-medium" for="church_id">{{ __('Church') }}</label>
                <select id="church_id" name="church_id" class="min-h-12 rounded-xl border border-border px-4">
                    <option value="">{{ __('No church') }}</option>
                    @foreach ($churches as $church)
                        <option value="{{ $church->id }}" @selected((string) old('church_id') === (string) $church->id)>{{ $church->name }}</option>
                    @endforeach
                </select>
                @error('church_id')<p class="text-sm text-destructive">{{ $message }}</p>@enderror
            @endif
            <label class="text-sm font-medium" for="phone">{{ __('M-Pesa phone') }}</label>
            <input id="phone" name="phone" value="{{ old('phone') }}" class="min-h-12 rounded-xl border border-border px-4" placeholder="{{ __('07…') }}">
            <label class="text-sm font-medium" for="details">{{ __('Notes for the team') }}</label>
            <textarea id="details" name="details" rows="3" class="rounded-xl border border-border px-4 py-3">{{ old('details') }}</textarea>
            @error('offering')<p class="text-sm text-destructive">{{ $message }}</p>@enderror
            <button class="rounded-full bg-primary px-5 py-3 text-sm text-primary-foreground" type="submit">{{ __('Place order') }}</button>
        </form>
    </x-site.section>
</x-layouts.site>
