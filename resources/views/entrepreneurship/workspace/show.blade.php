@php
    $amountEnabled = (bool) ($settings['amount_field_enabled'] ?? false);
    $statusLabel = ucwords(str_replace('_', ' ', $application->status->value));
    $stageLabel = ucwords(str_replace('_', ' ', $application->stage->value));
@endphp

<x-layouts.site
    :title="__('Submission').' '.$application->reference"
    palette="entrepreneurship"
>
    <x-site.section tone="surface" size="tight" class="pt-16">
        <div class="mx-auto max-w-3xl">
            <p class="text-sm">
                <a
                    href="{{ route('entrepreneurship.workspace.index') }}"
                    class="inline-flex items-center gap-1.5 font-medium text-primary underline-offset-4 hover:underline"
                >
                    ← {{ __('Back to submissions') }}
                </a>
            </p>

            <x-site.eyebrow tone="primary" class="mt-8">{{ __('Entrepreneurship') }}</x-site.eyebrow>

            <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-xs font-medium uppercase tracking-[0.14em] text-primary">{{ __('Reference') }}</p>
                    <h1 class="mt-2 font-mono text-[1.75rem] font-semibold tracking-tight text-foreground sm:text-4xl lg:text-[2.75rem]">
                        {{ $application->reference }}
                    </h1>
                    <p class="mt-3 text-[1.0625rem] text-muted-foreground">
                        {{ $application->enterprise_name ?: $application->full_name }}
                    </p>
                </div>
                <x-ui.status-badge :status="$application->status" class="shrink-0" />
            </div>

            <dl class="mt-8 grid gap-4 rounded-2xl border border-border bg-card p-5 shadow-soft sm:grid-cols-3">
                <div>
                    <dt class="text-xs font-medium uppercase tracking-[0.12em] text-muted-foreground">{{ __('Status') }}</dt>
                    <dd class="mt-2 text-sm font-semibold text-foreground">{{ $statusLabel }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-[0.12em] text-muted-foreground">{{ __('Stage') }}</dt>
                    <dd class="mt-2 text-sm font-semibold text-foreground">{{ $stageLabel }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-[0.12em] text-muted-foreground">{{ __('Submitted') }}</dt>
                    <dd class="mt-2 text-sm font-semibold text-foreground">
                        {{ $application->submitted_at?->toFormattedDateString() ?? '—' }}
                    </dd>
                </div>
            </dl>
        </div>
    </x-site.section>

    <x-site.section tone="paper" size="tight">
        <div class="mx-auto max-w-3xl space-y-8">
            @if (session('status'))
                <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
            @endif

            @if ($application->status->value === 'info_requested' && filled($application->decision_rationale))
                <section class="rounded-2xl border border-primary/25 bg-primary/[0.04] px-5 py-5 shadow-soft sm:px-6">
                    <h2 class="font-display text-lg text-foreground sm:text-xl">{{ __('Additional information requested') }}</h2>
                    <p class="mt-3 whitespace-pre-wrap text-sm leading-relaxed text-muted-foreground">{{ $application->decision_rationale }}</p>
                </section>
            @endif

            @if ($application->decision)
                <section class="rounded-2xl border border-border bg-card px-5 py-5 shadow-soft sm:px-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border pb-4">
                        <h2 class="font-display text-lg text-foreground sm:text-xl">{{ __('Decision outcome') }}</h2>
                        <x-ui.badge variant="primary">{{ ucwords(str_replace('_', ' ', $application->decision->value)) }}</x-ui.badge>
                    </div>
                    @if (filled($application->decision_rationale) && $application->status->value !== 'info_requested')
                        <p class="mt-4 whitespace-pre-wrap text-sm leading-relaxed text-muted-foreground">{{ $application->decision_rationale }}</p>
                    @endif
                </section>
            @endif

            @if ($developmentPlan)
                <section class="overflow-hidden rounded-2xl border border-border bg-card shadow-soft">
                    <header class="flex flex-wrap items-start justify-between gap-3 border-b border-border bg-surface/80 px-5 py-4 sm:px-6">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-[0.14em] text-primary">{{ __('EDP') }}</p>
                            <h2 class="mt-1 font-display text-lg text-foreground sm:text-xl">{{ __('Enterprise Development Plan') }}</h2>
                        </div>
                        <x-ui.badge variant="ink">{{ ucwords(str_replace('_', ' ', (string) $developmentPlan->status)) }}</x-ui.badge>
                    </header>

                    <div class="space-y-6 px-5 py-5 sm:px-6 sm:py-6">
                        @foreach ([
                            'objectives' => __('Objectives'),
                            'activities' => __('Activities'),
                            'support' => __('Agreed support'),
                            'responsibilities' => __('Responsibilities'),
                            'milestones' => __('Milestones'),
                            'review_dates' => __('Review dates'),
                        ] as $key => $label)
                            @php $items = $developmentPlan->{$key} ?? []; @endphp
                            @if (! empty($items))
                                <div>
                                    <h3 class="text-sm font-semibold text-foreground">{{ $label }}</h3>
                                    <ul class="mt-2 space-y-2 border-l-2 border-primary/20 pl-4 text-sm leading-relaxed text-muted-foreground">
                                        @foreach ((array) $items as $item)
                                            <li>
                                                @if (is_array($item))
                                                    {{ collect($item)->filter()->implode(' — ') ?: json_encode($item) }}
                                                @else
                                                    {{ $item }}
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        @endforeach

                        @if ($developmentPlan->checkins->isNotEmpty())
                            <div class="border-t border-border pt-6">
                                <h3 class="text-sm font-semibold text-foreground">{{ __('Check-ins') }}</h3>
                                <ul class="mt-4 space-y-4">
                                    @foreach ($developmentPlan->checkins->sortByDesc('checked_at') as $checkin)
                                        <li class="rounded-xl border border-border/80 bg-surface/60 px-4 py-3">
                                            <p class="text-sm font-medium text-foreground">
                                                {{ $checkin->checked_at?->toDayDateTimeString() }}
                                            </p>
                                            @if (filled($checkin->progress_notes))
                                                <p class="mt-2 whitespace-pre-wrap text-sm leading-relaxed text-muted-foreground">{{ $checkin->progress_notes }}</p>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </section>
            @endif

            @if ($supportRecord && $supportRecord['has_agreement'])
                <section class="rounded-2xl border border-border bg-card px-5 py-5 shadow-soft sm:px-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border pb-4">
                        <h2 class="font-display text-lg text-foreground sm:text-xl">{{ __('Support agreement') }}</h2>
                        <x-ui.badge variant="primary">{{ ucwords(str_replace('_', ' ', (string) $supportRecord['status'])) }}</x-ui.badge>
                    </div>

                    <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                        @if (! empty($supportRecord['support_types']))
                            <div class="sm:col-span-2">
                                <dt class="text-xs font-medium uppercase tracking-[0.12em] text-muted-foreground">{{ __('Support types') }}</dt>
                                <dd class="mt-2 text-sm text-foreground">{{ implode(', ', $supportRecord['support_types']) }}</dd>
                            </div>
                        @endif
                        @if ($supportRecord['agreement_accepted_at'])
                            <div>
                                <dt class="text-xs font-medium uppercase tracking-[0.12em] text-muted-foreground">{{ __('Agreement recorded') }}</dt>
                                <dd class="mt-2 text-sm text-foreground">{{ $supportRecord['agreement_accepted_at']->toDayDateTimeString() }}</dd>
                            </div>
                        @endif
                    </dl>

                    @if (filled($supportRecord['conditions']))
                        <div class="mt-5">
                            <h3 class="text-sm font-semibold text-foreground">{{ __('Conditions') }}</h3>
                            <p class="mt-2 whitespace-pre-wrap text-sm leading-relaxed text-muted-foreground">{{ $supportRecord['conditions'] }}</p>
                        </div>
                    @endif

                    @if (! empty($supportRecord['milestones']))
                        <div class="mt-5">
                            <h3 class="text-sm font-semibold text-foreground">{{ __('Milestones') }}</h3>
                            <ul class="mt-2 space-y-2 border-l-2 border-primary/20 pl-4 text-sm text-muted-foreground">
                                @foreach ($supportRecord['milestones'] as $milestone)
                                    <li>
                                        @if (is_array($milestone))
                                            {{ collect($milestone)->filter()->implode(' — ') ?: json_encode($milestone) }}
                                        @else
                                            {{ $milestone }}
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </section>
            @endif

            @if ($canReply)
                <section class="rounded-2xl border border-primary/20 bg-card px-5 py-5 shadow-soft sm:px-6">
                    <h2 class="font-display text-lg text-foreground sm:text-xl">{{ __('Reply / update submission') }}</h2>
                    <p class="mt-2 text-sm leading-relaxed text-muted-foreground">
                        {{ __('You can update selected fields while this information request is open.') }}
                    </p>

                    <form method="POST" action="{{ route('entrepreneurship.workspace.update', $application) }}" class="mt-6 space-y-4">
                        @csrf
                        @method('PUT')

                        <x-ui.textarea name="problem_need" :label="__('Problem or need being addressed')" :value="old('problem_need', $application->problem_need)" />
                        <x-ui.textarea name="proposed_solution" :label="__('Proposed solution')" :value="old('proposed_solution', $application->proposed_solution)" />
                        <x-ui.textarea name="support_justification" :label="__('How requested support addresses the need')" :value="old('support_justification', $application->support_justification)" />
                        <x-ui.textarea name="market_evidence" :label="__('Evidence of market demand or opportunity')" :value="old('market_evidence', $application->market_evidence)" />
                        <x-ui.textarea name="known_risks" :label="__('Known business or market risks')" :value="old('known_risks', $application->known_risks)" />

                        @if ($amountEnabled)
                            <x-ui.input
                                name="amount_requested"
                                type="number"
                                step="0.01"
                                :label="__('Amount requested')"
                                :value="old('amount_requested', $application->amount_requested)"
                            />
                        @endif

                        <x-ui.button type="submit" variant="primary">{{ __('Save update') }}</x-ui.button>
                    </form>
                </section>
            @endif
        </div>
    </x-site.section>
</x-layouts.site>
