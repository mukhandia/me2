@props(['actions' => []])

<aside
    {{ $attributes->merge(['class' => 'relative isolate overflow-hidden bg-ink text-ink-foreground']) }}
    aria-label="{{ __('Entrepreneurship actions') }}"
>
    <div
        class="pointer-events-none absolute inset-0 bg-gradient-to-r from-primary/20 via-transparent to-accent/10"
        aria-hidden="true"
    ></div>

    <x-site.container class="relative py-12 sm:py-14">
        <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-md">
                <p class="eyebrow text-accent">{{ __('Take the next step') }}</p>
                <p class="mt-3 font-display text-2xl leading-snug text-ink-foreground sm:text-[1.65rem]">
                    {{ __('Capacity first. Support when readiness and need are clear.') }}
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                @foreach ($actions as $action)
                    @if (isset($action['label'], $action['href']))
                        <a
                            href="{{ $action['href'] }}"
                            @class([
                                'inline-flex min-h-11 items-center justify-center rounded-full px-6 text-sm font-medium transition-all duration-200 hover:-translate-y-0.5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2',
                                'bg-ink-foreground text-ink shadow-soft hover:shadow-lift focus-visible:outline-ink-foreground' => $loop->first,
                                'border border-ink-foreground/35 bg-transparent text-ink-foreground hover:border-accent hover:bg-ink-foreground/10 focus-visible:outline-ink-foreground' => ! $loop->first,
                            ])
                        >
                            {{ $action['label'] }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </x-site.container>
</aside>
