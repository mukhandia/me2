<x-layouts.dashboard
    title="{{ $order->number }} | ME2 Foundation"
    description="{{ __('CoMiC order') }}"
    role="CoMiC"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header :title="$order->number" :description="$order->offering?->name" />
    @if (session('status'))
        <p class="mb-4 rounded-xl border border-border bg-card px-4 py-3 text-sm">{{ session('status') }}</p>
    @endif
    <dl class="grid max-w-xl gap-2 text-sm">
        <div class="flex justify-between gap-4"><dt>{{ __('Status') }}</dt><dd>{{ $order->statusLabel() }}</dd></div>
        <div class="flex justify-between gap-4"><dt>{{ __('Amount') }}</dt><dd>{{ $order->currency }} {{ number_format($order->amount) }}</dd></div>
        <div class="flex justify-between gap-4"><dt>{{ __('Method') }}</dt><dd>{{ $order->driver }}</dd></div>
        @if ($order->church)
            <div class="flex justify-between gap-4"><dt>{{ __('Church') }}</dt><dd>{{ $order->church->name }}</dd></div>
        @endif
    </dl>
    @if ($order->driver === 'manual' && $order->status === 'pending')
        <form class="mt-6" method="POST" action="{{ route('comic.payments.orders.confirm', $order) }}">
            @csrf
            <button class="rounded-full bg-primary px-5 py-3 text-sm text-primary-foreground" type="submit">{{ __('Confirm offline payment') }}</button>
        </form>
    @endif
</x-layouts.dashboard>
