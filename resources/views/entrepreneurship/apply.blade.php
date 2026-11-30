@php
    $mandatory = $settings['mandatory_fields'] ?? [];
    $amountEnabled = (bool) ($settings['amount_field_enabled'] ?? false);
    $groups = [
        'applicant' => __('Applicant and entrepreneur details'),
        'enterprise' => __('Enterprise / opportunity details'),
        'resources' => __('Resources and support requested'),
        'risk' => __('Risk, compliance and supporting information'),
    ];
    $totalSections = count($groups) + 1;
@endphp

<x-layouts.site
    :title="__('Submit an Enterprise Idea')"
    palette="entrepreneurship"
    :navy-hero="true"
>
    <section class="relative isolate overflow-hidden bg-ink text-ink-foreground" data-site-hero-ink>
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,color-mix(in_oklab,var(--color-primary)_28%,transparent),transparent_55%)]" aria-hidden="true"></div>
        <x-site.container class="relative pt-16 pb-14 sm:pt-20 sm:pb-16">
            <nav aria-label="{{ __('Breadcrumb') }}" class="ent-fade-up">
                <ol class="flex flex-wrap items-center gap-2 text-[0.8rem] text-ink-foreground/65">
                    <li><a href="{{ route('pillars.entrepreneurship') }}" class="hover:text-ink-foreground">{{ __('Entrepreneurship') }}</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="font-medium text-ink-foreground">{{ __('Submit an idea') }}</li>
                </ol>
            </nav>

            <p class="ent-fade-up ent-fade-up-delay-1 eyebrow mt-8 text-accent">{{ __('Enterprise application') }}</p>
            <span class="ent-rule mt-5 block h-px w-14 bg-accent/80" aria-hidden="true"></span>
            <h1 class="ent-fade-up ent-fade-up-delay-2 mt-6 max-w-3xl font-display text-[2.15rem] leading-[1.12] tracking-tight text-balance sm:text-5xl lg:text-[3.25rem]">
                {{ __('Submit an Enterprise Idea') }}
            </h1>
            <p class="ent-fade-up ent-fade-up-delay-2 mt-5 max-w-2xl text-[1.05rem] leading-[1.75] text-ink-foreground/78 sm:text-[1.125rem]">
                {{ __('Use this secure form if you want to pursue an enterprise beyond Skills Camp. Submission does not constitute approval or a promise of funding.') }}
            </p>
        </x-site.container>
    </section>

    <x-site.section tone="paper" size="default" class="!pt-12 sm:!pt-16">
        <div class="mx-auto max-w-5xl">
            @if ($errors->any())
                <x-ui.alert variant="danger" class="mb-10">
                    {{ __('Please correct the highlighted fields and try again.') }}
                </x-ui.alert>
            @endif

            <div class="lg:grid lg:grid-cols-[15rem_minmax(0,1fr)] lg:items-start lg:gap-12 xl:gap-16">
                <aside class="mb-10 lg:mb-0" aria-label="{{ __('Form sections') }}">
                    <div class="sticky top-28 overflow-hidden rounded-2xl border border-border/80 bg-surface/90 p-5 shadow-soft backdrop-blur-sm lg:border-border lg:bg-surface lg:p-5">
                        <p class="eyebrow text-primary">{{ __('Progress') }}</p>
                        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">
                            {{ __(':total short sections — jump ahead anytime.', ['total' => $totalSections]) }}
                        </p>
                        <ol class="mt-5 flex gap-2 overflow-x-auto pb-1 lg:flex-col lg:gap-1.5 lg:overflow-visible lg:pb-0">
                            @foreach ($groups as $groupKey => $groupLabel)
                                <li class="shrink-0">
                                    <a
                                        href="#section-{{ $groupKey }}"
                                        class="group flex items-center gap-3 rounded-xl px-2.5 py-2.5 text-sm text-muted-foreground transition-colors hover:bg-primary/[0.06] hover:text-foreground"
                                    >
                                        <span class="flex size-7 shrink-0 items-center justify-center rounded-full border border-primary/20 bg-primary/[0.06] text-[0.7rem] font-semibold text-primary transition-colors group-hover:border-primary/40 group-hover:bg-primary/10">
                                            {{ $loop->iteration }}
                                        </span>
                                        <span class="hidden max-w-[10.5rem] leading-snug lg:inline">{{ $groupLabel }}</span>
                                        <span class="lg:hidden">{{ $loop->iteration }}/{{ $totalSections }}</span>
                                    </a>
                                </li>
                            @endforeach
                            <li class="shrink-0">
                                <a
                                    href="#section-documents"
                                    class="group flex items-center gap-3 rounded-xl px-2.5 py-2.5 text-sm text-muted-foreground transition-colors hover:bg-primary/[0.06] hover:text-foreground"
                                >
                                    <span class="flex size-7 shrink-0 items-center justify-center rounded-full border border-primary/20 bg-primary/[0.06] text-[0.7rem] font-semibold text-primary transition-colors group-hover:border-primary/40 group-hover:bg-primary/10">
                                        {{ $totalSections }}
                                    </span>
                                    <span class="hidden max-w-[10.5rem] leading-snug lg:inline">{{ __('Documents & declaration') }}</span>
                                    <span class="lg:hidden">{{ $totalSections }}/{{ $totalSections }}</span>
                                </a>
                            </li>
                        </ol>
                    </div>
                </aside>

                <form method="POST" action="{{ route('entrepreneurship.apply.store') }}" enctype="multipart/form-data" class="space-y-10">
                    @csrf

                    @foreach ($groups as $groupKey => $groupLabel)
                        <section id="section-{{ $groupKey }}" class="scroll-mt-32 overflow-hidden rounded-2xl border border-border/80 bg-surface/50 shadow-soft">
                            <header class="border-b border-border/70 bg-primary/[0.04] px-5 py-5 sm:px-7 sm:py-6">
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="flex size-8 items-center justify-center rounded-full bg-primary text-[0.75rem] font-semibold text-primary-foreground">
                                        {{ $loop->iteration }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-[0.7rem] font-semibold tracking-[0.18em] text-primary uppercase">
                                            {{ __('Section :n of :total', ['n' => $loop->iteration, 'total' => $totalSections]) }}
                                        </p>
                                        <h2 class="mt-1 font-display text-xl text-foreground sm:text-2xl">{{ $groupLabel }}</h2>
                                    </div>
                                </div>
                            </header>

                            <div class="space-y-5 px-5 py-6 sm:px-7 sm:py-8">
                                @foreach ($fields as $name => $field)
                                    @continue($field['group'] !== $groupKey)
                                    @continue($name === 'amount_requested' && ! $amountEnabled)
                                    @continue($name === 'support_types')

                                    @php
                                        $required = in_array($name, $mandatory, true);
                                        $label = __($field['label']).($required ? ' *' : '');
                                    @endphp

                                    @if ($field['type'] === 'text')
                                        <x-ui.textarea :name="$name" :label="$label" :value="old($name)" :required="$required" />
                                    @elseif ($field['type'] === 'select')
                                        <x-ui.select :name="$name" :label="$label" :required="$required">
                                            <option value="">{{ __('Select…') }}</option>
                                            @foreach ($stages as $stage)
                                                <option value="{{ $stage }}" @selected(old($name) === $stage)>{{ __(ucfirst($stage)) }}</option>
                                            @endforeach
                                        </x-ui.select>
                                    @else
                                        <x-ui.input
                                            :type="$field['type'] === 'email' ? 'email' : 'text'"
                                            :name="$name"
                                            :label="$label"
                                            :value="old($name)"
                                            :required="$required"
                                        />
                                    @endif
                                @endforeach

                                @if ($groupKey === 'resources')
                                    <div class="space-y-3">
                                        <x-ui.label>{{ __('Type of support requested') }}{{ in_array('support_types', $mandatory, true) ? ' *' : '' }}</x-ui.label>
                                        <div class="grid gap-3 sm:grid-cols-2">
                                            @foreach ($supportOptions as $option)
                                                <label class="flex items-center gap-3 rounded-xl border border-border bg-card/80 px-4 py-3.5 text-sm text-foreground transition-colors hover:border-primary/35 hover:bg-primary/[0.03]">
                                                    <input
                                                        type="checkbox"
                                                        name="support_types[]"
                                                        value="{{ $option }}"
                                                        class="size-4 rounded border-input text-primary focus-visible:ring-ring"
                                                        @checked(in_array($option, old('support_types', []), true))
                                                    >
                                                    <span>{{ __(str_replace('_', ' ', ucfirst($option))) }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                        @error('support_types')
                                            <p class="text-xs text-destructive" role="alert">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    @if ($amountEnabled)
                                        <x-ui.input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            name="amount_requested"
                                            :label="__('Amount requested').(in_array('amount_requested', $mandatory, true) ? ' *' : '')"
                                            :value="old('amount_requested')"
                                        />
                                    @endif
                                @endif
                            </div>
                        </section>
                    @endforeach

                    <section id="section-documents" class="scroll-mt-32 overflow-hidden rounded-2xl border border-border/80 bg-surface/50 shadow-soft">
                        <header class="border-b border-border/70 bg-primary/[0.04] px-5 py-5 sm:px-7 sm:py-6">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="flex size-8 items-center justify-center rounded-full bg-primary text-[0.75rem] font-semibold text-primary-foreground">
                                    {{ $totalSections }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[0.7rem] font-semibold tracking-[0.18em] text-primary uppercase">
                                        {{ __('Section :n of :total', ['n' => $totalSections, 'total' => $totalSections]) }}
                                    </p>
                                    <h2 class="mt-1 font-display text-xl text-foreground sm:text-2xl">{{ __('Supporting documents') }}</h2>
                                </div>
                            </div>
                        </header>

                        <div class="space-y-6 px-5 py-6 sm:px-7 sm:py-8">
                            <p class="text-sm leading-relaxed text-muted-foreground">
                                {{ __('Optional. Allowed types and limits are set by ME2.') }}
                                {{ __('Max :count files, :kb KB each.', ['count' => $settings['max_attachments'] ?? 3, 'kb' => $settings['max_attachment_kb'] ?? 5120]) }}
                            </p>
                            <label class="flex cursor-pointer flex-col gap-2 rounded-2xl border border-dashed border-primary/25 bg-primary/[0.03] px-5 py-7 transition-colors hover:border-primary/45 hover:bg-primary/[0.05]">
                                <span class="text-sm font-medium text-foreground">{{ __('Attach files') }}</span>
                                <input type="file" name="attachments[]" multiple class="block w-full text-sm text-muted-foreground file:mr-3 file:rounded-full file:border-0 file:bg-primary file:px-4 file:py-2 file:text-sm file:font-medium file:text-primary-foreground">
                            </label>
                            @error('attachments')
                                <p class="text-xs text-destructive" role="alert">{{ $message }}</p>
                            @enderror
                            @error('attachments.*')
                                <p class="text-xs text-destructive" role="alert">{{ $message }}</p>
                            @enderror

                            <div class="space-y-4 rounded-2xl border border-primary/20 bg-card px-5 py-6 sm:px-6 sm:py-7">
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary" aria-hidden="true">
                                        <svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M8 2v7M8 12.5h.01" stroke-linecap="round"/></svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-[0.7rem] font-semibold tracking-[0.18em] text-primary uppercase">{{ __('Declaration') }}</p>
                                        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">{{ $settings['privacy_notice'] ?? '' }}</p>
                                    </div>
                                </div>
                                <div class="space-y-3 border-t border-border/70 pt-4">
                                    <label class="flex items-start gap-3 rounded-xl bg-surface/70 px-3.5 py-3 text-sm text-foreground">
                                        <input type="checkbox" name="privacy_accepted" value="1" class="mt-1 size-4 rounded border-input text-primary focus-visible:ring-ring" @checked(old('privacy_accepted')) required>
                                        <span>{{ __('I acknowledge the privacy notice. *') }}</span>
                                    </label>
                                    <label class="flex items-start gap-3 rounded-xl bg-surface/70 px-3.5 py-3 text-sm text-foreground">
                                        <input type="checkbox" name="declaration_accepted" value="1" class="mt-1 size-4 rounded border-input text-primary focus-visible:ring-ring" @checked(old('declaration_accepted')) required>
                                        <span>{{ __('I declare that the information provided is accurate to the best of my knowledge. I understand submission is not approval and not a promise of funding. *') }}</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </section>

                    <div class="flex flex-col gap-4 rounded-2xl border border-primary/20 bg-primary/[0.05] px-5 py-6 shadow-soft sm:flex-row sm:items-center sm:justify-between sm:px-7 sm:py-7">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-foreground">{{ __('Ready to submit?') }}</p>
                            <p class="mt-1 text-sm text-muted-foreground">
                                {{ __('You can return to Entrepreneurship anytime. Submission confirms receipt only.') }}
                            </p>
                        </div>
                        <div class="flex shrink-0 flex-wrap items-center gap-3">
                            <a href="{{ route('pillars.entrepreneurship') }}" class="text-sm text-muted-foreground underline-offset-4 transition-colors hover:text-foreground hover:underline">
                                {{ __('Back to Entrepreneurship') }}
                            </a>
                            <x-ui.button type="submit" variant="primary" size="lg">{{ __('Submit application') }}</x-ui.button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </x-site.section>
</x-layouts.site>
