<x-layouts.site
    title="Gift received — ME2 Foundation"
    description="Thank you for your gift."
    robots="noindex"
>
    <x-site.section>
        <div class="mx-auto max-w-xl">
            <x-site.panel>
                <x-site.heading as="h1" size="sm">
                    @if ($donation->isPaid())
                        Asante — your gift was received
                    @else
                        Payment still processing
                    @endif
                </x-site.heading>
                <p class="mt-4 text-[0.95rem] leading-relaxed text-muted-foreground">
                    {{ $donation->fund }} · KES {{ number_format((float) $donation->amount, 2) }}
                </p>
                @if ($donation->receipt_number)
                    <p class="mt-2 text-sm">Receipt: <strong>{{ $donation->receipt_number }}</strong></p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('give.receipt', $donation) }}" class="inline-flex min-h-11 items-center rounded-full bg-primary px-6 text-sm font-medium text-primary-foreground">
                            View receipt
                        </a>
                        <a href="{{ route('give.receipt', ['donation' => $donation, 'download' => 1]) }}" class="inline-flex min-h-11 items-center rounded-full border border-border px-6 text-sm">
                            Download receipt
                        </a>
                    </div>
                @endif
            </x-site.panel>
        </div>
    </x-site.section>
</x-layouts.site>
