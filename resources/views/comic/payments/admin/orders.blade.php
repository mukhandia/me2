<x-layouts.dashboard
    title="{{ __('Orders') }} | ME2 Foundation"
    description="{{ __('CoMiC payment orders.') }}"
    role="CoMiC"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header :title="__('Orders')" :description="__('Payment status for optional CoMiC services.')" />
    <div class="grid gap-3">
        @forelse ($orders as $order)
            <a class="rounded-2xl border border-border bg-card p-4" href="{{ route('comic.payments.orders.show', $order) }}">
                <span class="font-medium">{{ $order->number }}</span>
                <span class="mt-1 block text-sm text-muted-foreground">{{ $order->offering?->name }} · {{ $order->statusLabel() }} · {{ $order->currency }} {{ number_format($order->amount) }}</span>
            </a>
        @empty
            <p class="text-sm text-muted-foreground">{{ __('No orders yet.') }}</p>
        @endforelse
    </div>
</x-layouts.dashboard>
