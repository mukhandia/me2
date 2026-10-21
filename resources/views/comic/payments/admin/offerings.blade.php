<x-layouts.dashboard
    title="{{ __('Paid services') }} | ME2 Foundation"
    description="{{ __('CoMiC price catalogue.') }}"
    role="CoMiC"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Paid services')"
        :description="__('Set prices when you are ready. Seeded services stay at 0 until then. Consultancy is never compulsory.')"
    />
    @if (session('status'))
        <p class="rounded-xl border border-border bg-card px-4 py-3 text-sm">{{ session('status') }}</p>
    @endif
    <x-ui.card :title="__('Currency')">
        <form method="POST" action="{{ route('comic.payments.currency') }}" class="flex flex-wrap items-end gap-3">
            @csrf
            @method('PUT')
            <label class="text-sm">
                {{ __('Default currency') }}
                <input name="currency" value="{{ old('currency', $currency) }}" maxlength="3" class="mt-2 block min-h-12 rounded-xl border border-border px-4 uppercase">
            </label>
            <button class="rounded-full bg-primary px-5 py-3 text-sm text-primary-foreground" type="submit">{{ __('Save currency') }}</button>
        </form>
    </x-ui.card>
    <div class="mt-4 flex flex-wrap gap-3 text-sm">
        <a class="text-primary" href="{{ route('comic.payments.offerings.create') }}">{{ __('Add a service') }}</a>
        <a class="text-primary" href="{{ route('comic.payments.orders.index') }}">{{ __('Orders') }}</a>
        <a class="text-primary" href="{{ route('comic.payments.revenue') }}">{{ __('Revenue') }}</a>
        <a class="text-primary" href="{{ route('comic.payments.grants.index') }}">{{ __('Grants') }}</a>
    </div>
    <div class="mt-6 grid gap-4">
        @foreach ($offerings as $offering)
            <x-ui.card :title="$offering->name">
                <p class="text-sm text-muted-foreground">{{ $offering->kind->label() }} · {{ $offering->priceLabel() }}</p>
                <a class="mt-3 inline-flex text-sm font-medium text-primary" href="{{ route('comic.payments.offerings.edit', $offering) }}">{{ __('Edit') }}</a>
            </x-ui.card>
        @endforeach
    </div>
</x-layouts.dashboard>
