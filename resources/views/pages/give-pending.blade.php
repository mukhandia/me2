<x-layouts.site
    title="Complete M-Pesa payment | ME2 Foundation"
    description="Confirm your M-Pesa STK Push payment."
    robots="noindex"
>
    <x-site.section>
        <div class="mx-auto max-w-xl">
            <x-site.panel>
                <x-site.heading as="h1" size="sm">Waiting for M-Pesa confirmation</x-site.heading>
                <p class="mt-4 text-[0.95rem] leading-relaxed text-muted-foreground">
                    Check your phone and enter your M-Pesa PIN to complete
                    KES {{ number_format((float) $donation->amount, 0) }} toward {{ $donation->fund }}.
                </p>
                <p class="mt-4 text-sm text-muted-foreground" data-donation-status>
                    Status: <strong>{{ $donation->status }}</strong>
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('give.status', $donation) }}" class="text-sm text-primary underline" data-poll-status data-status-url="{{ route('give.status', $donation) }}" data-success-url="{{ route('give.success', $donation) }}">
                        Refresh status
                    </a>
                    <a href="{{ route('give') }}" class="text-sm text-muted-foreground underline">Back to Give</a>
                </div>
            </x-site.panel>
        </div>
    </x-site.section>
</x-layouts.site>
