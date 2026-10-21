<x-layouts.site
    :title="__('Start your assessment | CoMiC')"
    :description="__('The CoMiC assessment helps a church see its communication strengths and the next steps.')"
>
    <x-site.page-hero :eyebrow="__('CoMiC')" :title="__('Start your assessment')">
        <x-slot:intro>
            <p>
                {{ __('The CoMiC church assessment is a guided check of communication systems, capacity, and readiness. It uses a church account. Answers stay with that church and produce a report with recommended actions.') }}
            </p>
        </x-slot:intro>
    </x-site.page-hero>

    <x-site.section>
        <div class="mx-auto max-w-3xl">
            <x-site.panel>
                @if ($guest)
                    <div class="space-y-4">
                        <p class="text-sm leading-relaxed text-muted-foreground">
                            {{ __('Already registered a church? Sign in and you will go straight into the assessment.') }}
                        </p>
                        <p class="text-sm leading-relaxed text-muted-foreground">
                            {{ __('New church? Register your church, then continue into the assessment.') }}
                        </p>
                    </div>
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('login') }}" class="inline-flex min-h-12 items-center justify-center rounded-full bg-primary px-6 text-sm font-medium text-primary-foreground">
                            {{ __('Sign in') }}
                        </a>
                        <a href="{{ route('register.church') }}" class="inline-flex min-h-12 items-center justify-center rounded-full border border-border px-6 text-sm font-medium text-foreground">
                            {{ __('Register your church') }}
                        </a>
                    </div>
                @else
                    <p class="text-sm leading-relaxed text-muted-foreground">
                        {{ __('The assessment opens for a registered church account.') }}
                    </p>
                @endif
            </x-site.panel>
        </div>
    </x-site.section>
</x-layouts.site>
