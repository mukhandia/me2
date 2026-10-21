<x-layouts.site
    title="{{ $order->number }} | ME2 Foundation"
    description="{{ $order->offering?->name }}"
>
    <x-site.section>
        <p class="text-sm text-muted-foreground">{{ $order->number }}</p>
        <h1 class="mt-2 text-4xl font-semibold">{{ $order->offering?->name }}</h1>
        @if (session('status'))
            <p class="mt-4 text-sm">{{ session('status') }}</p>
        @endif
        <dl class="mt-6 grid max-w-xl gap-2 text-sm">
            <div class="flex justify-between gap-4"><dt>{{ __('Status') }}</dt><dd>{{ $order->statusLabel() }}</dd></div>
            <div class="flex justify-between gap-4"><dt>{{ __('Amount') }}</dt><dd>{{ $order->currency }} {{ number_format($order->amount) }}</dd></div>
            <div class="flex justify-between gap-4"><dt>{{ __('Method') }}</dt><dd>{{ $order->driver }}</dd></div>
            @if ($order->issuedVoucher)
                <div class="flex justify-between gap-4"><dt>{{ __('Sponsor code') }}</dt><dd>{{ $order->issuedVoucher->code }}</dd></div>
                <div class="flex justify-between gap-4"><dt>{{ __('Seats remaining') }}</dt><dd>{{ $order->issuedVoucher->remaining() }}</dd></div>
            @endif
            @if ($order->grant?->seats > 1)
                <div class="flex justify-between gap-4"><dt>{{ __('Seats') }}</dt><dd>{{ $order->grant->seats }}</dd></div>
            @endif
        </dl>
        @if ($order->isPaid())
            <a class="mt-6 inline-flex text-sm font-medium text-primary" href="{{ route('comic.purchases.receipt', $order) }}">{{ __('Download receipt') }}</a>
        @endif
    </x-site.section>
</x-layouts.site>
