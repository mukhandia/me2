<x-layouts.site
    :title="__('Entrepreneur workspace')"
    palette="entrepreneurship"
>
    <x-site.section tone="surface" size="tight" class="pt-16">
        <div class="mx-auto max-w-3xl">
            <x-site.eyebrow tone="primary">{{ __('Entrepreneurship') }}</x-site.eyebrow>
            <x-site.heading as="h1" size="lg" class="mt-4">{{ __('Your submissions') }}</x-site.heading>
            <p class="mt-5 max-w-2xl text-[1.0625rem] leading-[1.85] text-muted-foreground">
                {{ __('Track the status of enterprise ideas you have submitted. Submission does not constitute approval or a promise of funding.') }}
            </p>
        </div>
    </x-site.section>

    <x-site.section tone="paper" size="tight">
        <div class="mx-auto max-w-3xl space-y-4">
            @forelse ($applications as $application)
                <a
                    href="{{ route('entrepreneurship.workspace.show', $application) }}"
                    class="group block rounded-2xl border border-border bg-card px-5 py-5 shadow-soft transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/35 hover:shadow-lift"
                >
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0 space-y-1">
                            <p class="text-xs font-medium uppercase tracking-[0.14em] text-primary">
                                {{ __('Reference') }}
                            </p>
                            <p class="font-mono text-base font-semibold tracking-tight text-foreground sm:text-lg">
                                {{ $application->reference }}
                            </p>
                        </div>
                        <x-ui.status-badge :status="$application->status" />
                    </div>

                    <div class="mt-4 flex flex-wrap items-center gap-x-3 gap-y-1 border-t border-border/80 pt-4 text-sm text-muted-foreground">
                        <span class="font-medium text-foreground">
                            {{ $application->enterprise_name ?: $application->full_name }}
                        </span>
                        @if ($application->submitted_at)
                            <span aria-hidden="true" class="text-border">·</span>
                            <span>{{ __('Submitted') }} {{ $application->submitted_at->toFormattedDateString() }}</span>
                        @endif
                        @if ($application->stage)
                            <span aria-hidden="true" class="text-border">·</span>
                            <span>{{ __('Stage') }}: {{ ucwords(str_replace('_', ' ', $application->stage->value)) }}</span>
                        @endif
                    </div>

                    <p class="mt-3 text-sm font-medium text-primary/70 transition-colors group-hover:text-primary">
                        {{ __('View submission') }} →
                    </p>
                </a>
            @empty
                <div class="rounded-2xl border border-dashed border-primary/25 bg-primary/[0.03] px-6 py-10 text-center">
                    <p class="text-[1.0625rem] leading-relaxed text-muted-foreground">
                        {{ __('You have no entrepreneurship submissions linked to this account yet.') }}
                    </p>
                    <div class="mt-6">
                        <x-site.action-link :href="route('entrepreneurship.apply')" variant="primary">
                            {{ __('Submit an Enterprise Idea') }}
                        </x-site.action-link>
                    </div>
                </div>
            @endforelse
        </div>
    </x-site.section>
</x-layouts.site>
