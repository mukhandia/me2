<x-layouts.site
    :title="$study->title.' | '.__('CoMiC')"
    :description="\Illuminate\Support\Str::limit($study->results, 160)"
>
    <article class="mx-auto w-full max-w-3xl px-4 py-12 sm:px-6 sm:py-16">
        <p class="text-sm text-muted-foreground"><a href="{{ route('comic.case-studies.index') }}" class="hover:text-primary">{{ __('Case studies') }}</a></p>
        <h1 class="mt-3 font-display text-4xl text-foreground">{{ $study->title }}</h1>
        <div class="mt-8 space-y-6 text-sm leading-relaxed">
            @foreach ([
                __('Church profile') => $study->church_profile,
                __('Initial challenge') => $study->initial_challenge,
                __('Assessment') => $study->assessment,
                __('Intervention') => $study->intervention,
                __('Implementation') => $study->implementation,
                __('Results') => $study->results,
                __('Lessons learned') => $study->lessons_learned,
                __('Testimonial') => $study->testimonial,
                __('Before indicators') => $study->before_indicators,
                __('After indicators') => $study->after_indicators,
            ] as $label => $value)
                @if (filled($value))
                    <section>
                        <h2 class="text-base font-medium text-foreground">{{ $label }}</h2>
                        <p class="mt-2 whitespace-pre-line text-muted-foreground">{{ $value }}</p>
                    </section>
                @endif
            @endforeach
        </div>
    </article>
</x-layouts.site>
