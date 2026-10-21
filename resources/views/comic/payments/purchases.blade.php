<x-layouts.site
    title="{{ __('My purchases') }} | ME2 Foundation"
    description="{{ __('CoMiC orders and receipts.') }}"
>
    <x-site.section>
        <h1 class="text-4xl font-semibold">{{ __('My purchases') }}</h1>
        <div class="mt-8 grid gap-4">
            @forelse ($orders as $order)
                <article class="rounded-2xl border border-border bg-card p-5">
                    <h2 class="text-xl font-semibold"><a href="{{ route('comic.purchases.show', $order) }}">{{ $order->offering?->name }}</a></h2>
                    <p class="mt-2 text-sm text-muted-foreground">{{ $order->number }} · {{ $order->statusLabel() }} · {{ $order->currency }} {{ number_format($order->amount) }}</p>
                </article>
            @empty
                <p class="text-sm text-muted-foreground">{{ __('You have no CoMiC orders yet.') }}</p>
            @endforelse
        </div>
    </x-site.section>
</x-layouts.site>
