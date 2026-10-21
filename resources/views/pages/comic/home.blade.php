@php
$primaryActions = \App\Comic\Content\ComicCallsToAction::primary();
$supportingActions = \App\Comic\Content\ComicCallsToAction::supporting();
$allActions = \App\Comic\Content\ComicCallsToAction::all();

$coreProblems = [
    ['icon' => 'message-square', 'text' => __('Fragmented and inconsistent messaging')],
    ['icon' => 'radio', 'text' => __('Limited understanding of media and digital culture')],
    ['icon' => 'settings', 'text' => __('Weak or absent communication systems')],
    ['icon' => 'users', 'text' => __('Underdeveloped communication capacity')],
    ['icon' => 'laptop', 'text' => __('Low and uneven adoption of communication technologies')],
    ['icon' => 'activity', 'text' => __('Reactive rather than intentional public engagement')],
];

$developmentLevels = [
    [
        'heading' => __('LEVEL 1: FOUNDATION – Theology & Literacy'),
        'items' => [
            [
                'label' => __('Theology'),
                'body' => __('Grounding church communication in biblical truth and the Church’s understanding of witness, proclamation, and mission.'),
            ],
            [
                'label' => __('Literacy'),
                'body' => __('Equipping churches to understand communication environments, including media systems, cultural dynamics, public narratives, and digital communication behavior.'),
            ],
        ],
    ],
    [
        'heading' => __('LEVEL 2: SYSTEMS – Infrastructure & Capacity'),
        'items' => [
            [
                'label' => __('Infrastructure'),
                'body' => __('Building structured communication systems, platforms, and workflows that enable consistent content creation, management, and distribution.'),
            ],
            [
                'label' => __('Capacity'),
                'body' => __('Developing communication leadership within churches through structured training, role definition, and ongoing mentorship.'),
            ],
        ],
    ],
    [
        'heading' => __('LEVEL 3: ACCELERATION – Emerging Technologies'),
        'items' => [
            [
                'label' => __('Emerging Technologies (Artificial Intelligence, Digital Media Platforms, Data Analytics, Automation Systems)'),
                'body' => __('Integrating modern technologies to enhance communication effectiveness and reach.'),
            ],
        ],
    ],
];

$journeySteps = [
    __('Phase 1: Communication Status Assessment'),
    __('Phase 2: Intervention Design'),
    __('Phase 3: Capacity Building'),
    __('Phase 4: Infrastructure Development'),
    __('Phase 5: Implementation Support'),
    __('Phase 6: Continuous Improvement'),
];

$interventionAreas = [
    ['icon' => 'clipboard-list', 'title' => __('Communication audits and diagnostics')],
    ['icon' => 'radio', 'title' => __('Church communication strategy development')],
    ['icon' => 'graduation-cap', 'title' => __('Training and certification of communication teams')],
    ['icon' => 'laptop', 'title' => __('Digital communication systems')],
    ['icon' => 'message-square', 'title' => __('Narrative shaping and crisis communication support')],
    ['icon' => 'file-text', 'title' => __('Content production systems')],
    ['icon' => 'sparkles', 'title' => __('Emerging technologies-enabled tools')],
    ['icon' => 'users', 'title' => __('Regional learning hubs')],
];
@endphp

<x-layouts.site
    :title="__('CoMiC Home | Communications Mission for Churches')"
    :description="__('CoMiC equips churches to move from to a structured fragmented communication, clear, and credible Gospel witness.')"
>
    {{-- A. CoMiC introduction --}}
    <section class="relative isolate overflow-hidden bg-ink">
        <img
            src="{{ asset('images/church.jpg') }}"
            srcset="{{ asset('images/church.jpg') }} 960w, {{ asset('images/church.jpg') }} 1920w"
            sizes="100vw"
            alt="A church media team preparing cameras and livestream equipment before a service"
            width="1920"
            height="1280"
            fetchpriority="high"
            data-heavy
            class="absolute inset-0 size-full object-cover object-center opacity-45"
        >
        <div class="absolute inset-0 bg-gradient-to-b from-ink/75 via-ink/70 to-ink/90" aria-hidden="true"></div>
        <x-site.container class="relative py-16 text-center sm:py-20 lg:py-24">
            <div class="mx-auto max-w-3xl">
                <x-site.heading as="h1" size="xl" class="rise text-ink-foreground drop-shadow-sm">
                    {{ __('CoMiC') }}
                </x-site.heading>
                <p class="rise mt-6 font-display text-2xl italic text-accent sm:text-3xl">
                    {{ __('Communications Mission for Churches') }}
                </p>
                <p class="rise mx-auto mt-8 max-w-2xl text-[1.125rem] font-medium leading-[1.7] text-ink-foreground">
                    {{ \App\Comic\Content\ComicCopy::text('hero_identity') }}
                </p>
                <div class="rise mt-10 flex flex-wrap justify-center gap-3">
                    @foreach ($primaryActions as $action)
                        <x-site.action-link
                            :href="$action['href']"
                            :variant="$loop->first ? 'accent' : 'ghostOnInk'"
                        >
                            {{ $action['label'] }}
                        </x-site.action-link>
                    @endforeach
                </div>
            </div>
        </x-site.container>
    </section>

    {{-- CoMiC introduction --}}
    <x-site.section size="tight">
        <div class="grid gap-8 lg:grid-cols-12 lg:items-start lg:gap-12">
            <div class="lg:col-span-5">
                <div class="lg:sticky lg:top-20">
                    <x-site.heading as="h2" size="md">
                        {{ __('CoMiC (Communications Mission for Churches)') }}
                    </x-site.heading>
                    <div class="mt-6 overflow-hidden rounded-2xl shadow-lift">
                        <img
                            src="{{ asset('images/church.jpg') }}"
                            srcset="{{ asset('images/church.jpg') }} 800w, {{ asset('images/church.jpg') }} 1600w"
                            sizes="(min-width: 1024px) 40vw, 100vw"
                            alt="A church media team preparing cameras and livestream equipment before a service"
                            width="1600"
                            height="1200"
                            loading="lazy"
                            decoding="async"
                            class="aspect-[4/3] w-full object-cover"
                        >
                    </div>
                </div>
            </div>

            <div class="space-y-4 lg:col-span-7">
                <article class="rounded-2xl border border-border bg-card p-6 shadow-soft sm:p-7">
                    <div class="flex items-start gap-4">
                        <span class="mt-1 grid size-10 shrink-0 place-items-center rounded-xl bg-primary/8 text-primary">
                            <x-icon name="radio" class="size-5" />
                        </span>
                        <p class="text-[1.0625rem] leading-[1.85] text-muted-foreground">
                            {{ \App\Comic\Content\ComicCopy::text('introduction') }}
                        </p>
                    </div>
                </article>

                <article class="rounded-2xl border border-border bg-card p-6 shadow-soft sm:p-7">
                    <div class="flex items-start gap-4">
                        <span class="mt-1 grid size-10 shrink-0 place-items-center rounded-xl bg-secondary/15 text-secondary">
                            <x-icon name="message-square" class="size-5" />
                        </span>
                        <p class="text-[1.0625rem] leading-[1.85] text-muted-foreground">
                            {{ \App\Comic\Content\ComicCopy::text('disconnect') }}
                        </p>
                    </div>
                </article>

                <article class="relative overflow-hidden rounded-2xl border border-border bg-ink p-6 text-ink-foreground shadow-lift sm:p-7">
                    <div class="absolute inset-y-0 left-0 w-1.5 bg-accent" aria-hidden="true"></div>
                    <p class="eyebrow text-accent">{{ __('Conviction') }}</p>
                    <p class="mt-4 font-display text-2xl leading-snug sm:text-[1.85rem]">
                        {{ \App\Comic\Content\ComicCopy::text('conviction') }}
                    </p>
                </article>
            </div>
        </div>
    </x-site.section>

    {{-- Vision & Mission --}}
    <x-site.section id="vision" tone="surface" size="tight">
        <div class="grid gap-5 lg:grid-cols-2">
            <article class="relative flex h-full flex-col overflow-hidden rounded-[1.75rem] border border-border bg-card p-7 shadow-lift sm:p-8">
                <div class="absolute -right-10 -top-10 size-40 rounded-full bg-accent/20 blur-3xl" aria-hidden="true"></div>
                <div class="relative">
                    <span class="grid size-12 place-items-center rounded-xl bg-accent text-accent-foreground">
                        <x-icon name="target" class="size-6" />
                    </span>
                    <x-site.heading as="h2" size="md" class="mt-5">{{ __('Vision') }}</x-site.heading>
                    <div class="mt-4 h-px w-14 bg-accent" aria-hidden="true"></div>
                    <p class="mt-5 font-display text-2xl leading-snug text-foreground sm:text-[1.85rem] sm:leading-[1.35]">
                        {{ \App\Comic\Content\ComicCopy::text('vision') }}
                    </p>
                </div>
            </article>

            <article id="mission" class="relative flex h-full flex-col overflow-hidden rounded-[1.75rem] bg-primary p-7 text-primary-foreground shadow-lift sm:p-8">
                <div class="absolute -bottom-12 -left-8 size-48 rounded-full bg-accent/25 blur-3xl" aria-hidden="true"></div>
                <div class="relative">
                    <span class="grid size-12 place-items-center rounded-xl bg-accent text-accent-foreground">
                        <x-icon name="compass" class="size-6" />
                    </span>
                    <x-site.heading as="h2" size="md" class="mt-5 text-primary-foreground">{{ __('Mission') }}</x-site.heading>
                    <div class="mt-4 h-px w-14 bg-accent" aria-hidden="true"></div>
                    <p class="mt-5 text-[1.0625rem] leading-[1.85] text-primary-foreground/95 sm:text-lg">
                        {{ \App\Comic\Content\ComicCopy::text('mission') }}
                    </p>

                    <ul class="mt-7 grid gap-3 sm:grid-cols-2" role="list">
                        @foreach ([
                            __('theological grounding'),
                            __('literacy development'),
                            __('systems building'),
                            __('leadership capacity'),
                            __('responsible integration of emerging technologies'),
                        ] as $pillar)
                            <li class="rounded-xl border border-primary-foreground/15 bg-primary-foreground/10 px-4 py-3 text-[0.9rem] font-medium leading-snug text-primary-foreground">
                                {{ $pillar }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </article>
        </div>
    </x-site.section>

    {{-- Core problem --}}
    <x-site.section id="core-problem" tone="surface" size="tight">
        <div class="mx-auto max-w-3xl text-center">
            <x-site.heading as="h2" size="md">{{ __('Core Problem Statement') }}</x-site.heading>
            <p class="mt-4 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                {{ \App\Comic\Content\ComicCopy::text('core_problem') }}
            </p>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($coreProblems as $problem)
                <article class="group relative overflow-hidden rounded-2xl border border-border bg-card p-6 shadow-soft transition-all duration-300 hover:-translate-y-1 hover:border-primary/35 hover:shadow-lift">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-primary via-secondary to-accent" aria-hidden="true"></div>
                    <div class="flex items-start gap-4">
                        <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-primary/8 text-primary transition-colors group-hover:bg-primary group-hover:text-primary-foreground">
                            <x-icon :name="$problem['icon']" class="size-5" />
                        </span>
                        <div class="min-w-0">
                            <p class="text-[0.7rem] font-medium tracking-[0.14em] text-muted-foreground uppercase">
                                {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </p>
                            <p class="mt-2 text-[0.98rem] font-medium leading-snug text-foreground">
                                {{ $problem['text'] }}
                            </p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6 overflow-hidden rounded-2xl border border-border bg-ink text-ink-foreground shadow-lift">
            <div class="grid lg:grid-cols-12">
                <div class="flex items-center justify-center border-b border-ink-foreground/10 bg-ink-foreground/5 px-6 py-6 lg:col-span-3 lg:border-r lg:border-b-0">
                    <p class="font-display text-3xl italic text-accent sm:text-4xl">{{ __('Impact') }}</p>
                </div>
                <div class="px-6 py-6 lg:col-span-9 lg:px-8">
                    <p class="text-[1.0625rem] leading-[1.85] text-ink-foreground/90 lg:text-lg">
                        {{ \App\Comic\Content\ComicCopy::text('impact') }}
                    </p>
                </div>
            </div>
        </div>
    </x-site.section>

    {{-- Strategic objective --}}
    <x-site.section id="strategic-objective" size="tight">
        <div class="relative overflow-hidden rounded-[1.75rem] border border-border bg-card shadow-lift">
            <div class="absolute -right-16 -top-16 size-56 rounded-full bg-primary/10 blur-3xl" aria-hidden="true"></div>
            <div class="absolute -bottom-20 -left-10 size-64 rounded-full bg-secondary/10 blur-3xl" aria-hidden="true"></div>
            <div class="absolute inset-y-0 left-0 w-1.5 bg-gradient-to-b from-primary via-secondary to-accent" aria-hidden="true"></div>

            <div class="relative grid gap-8 p-7 sm:p-8 lg:grid-cols-12 lg:gap-10 lg:p-10">
                <div class="lg:col-span-4">
                    <x-site.heading as="h2" size="md">{{ __('Strategic Objective') }}</x-site.heading>
                    <div class="mt-5 hidden h-px w-16 bg-accent lg:block" aria-hidden="true"></div>
                </div>

                <div class="lg:col-span-8">
                    <p class="font-display text-2xl leading-snug text-foreground sm:text-3xl lg:text-[2.15rem] lg:leading-[1.35]">
                        {{ __('To enable churches to develop intentional, structured, and contextually responsive communication systems that strengthen both internal ministry coherence and external witness.') }}
                    </p>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-border bg-surface/80 p-5">
                            <p class="text-[0.7rem] font-medium tracking-[0.14em] text-primary uppercase">{{ __('Internal') }}</p>
                            <p class="mt-2 text-[0.98rem] font-medium leading-snug text-foreground">{{ __('internal ministry coherence') }}</p>
                        </div>
                        <div class="rounded-2xl border border-border bg-surface/80 p-5">
                            <p class="text-[0.7rem] font-medium tracking-[0.14em] text-secondary uppercase">{{ __('External') }}</p>
                            <p class="mt-2 text-[0.98rem] font-medium leading-snug text-foreground">{{ __('external witness') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-site.section>

    {{-- CoMiC framework / Development levels --}}
    <x-site.section id="framework" tone="surface" size="tight">
        <div class="max-w-3xl">
            <x-site.heading as="h2" size="md">
                {{ __('CoMiC Framework: Pillars as Development Levels') }}
            </x-site.heading>
        </div>

        <div class="mt-8 grid gap-5 lg:grid-cols-3">
            @foreach ($developmentLevels as $level)
                <x-site.panel class="h-full">
                    <h3 class="font-display text-2xl leading-snug">{{ $level['heading'] }}</h3>
                    <div class="mt-4 space-y-4">
                        @foreach ($level['items'] as $item)
                            <div>
                                <h4 class="text-[0.95rem] font-medium text-foreground">{{ $item['label'] }}:</h4>
                                <p class="mt-2 text-[0.95rem] leading-relaxed text-muted-foreground">{{ $item['body'] }}</p>
                            </div>
                        @endforeach
                        @if (str_contains($level['heading'], 'FOUNDATION') && ($foundationCourses ?? collect())->isNotEmpty())
                            <div>
                                <h4 class="text-[0.95rem] font-medium text-foreground">{{ __('Foundation learning') }}:</h4>
                                <ul class="mt-2 space-y-1 text-[0.95rem]">
                                    @foreach ($foundationCourses as $course)
                                        <li><a class="text-primary underline" href="{{ route('learning.courses.show', $course) }}">{{ $course->title }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </x-site.panel>
            @endforeach
        </div>
    </x-site.section>

    <x-site.section size="tight">
        <div class="max-w-3xl">
            <x-site.heading as="h2" size="md">{{ __('Support and the CoMiC network') }}</x-site.heading>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-3">
            @foreach ($supportingActions as $action)
                <a
                    href="{{ $action['href'] }}"
                    class="group flex h-full flex-col items-start rounded-2xl border border-border bg-card p-5 shadow-soft transition-all duration-300 hover:-translate-y-1 hover:border-primary/40 hover:shadow-lift focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                >
                    <span class="grid size-11 place-items-center rounded-xl bg-accent text-accent-foreground">
                        <x-icon :name="$action['icon']" class="size-5" />
                    </span>
                    <span class="mt-4 font-display text-xl leading-snug">{{ $action['label'] }}</span>
                    <span class="mt-auto inline-flex items-center gap-2 pt-4 text-sm font-medium text-primary">
                        {{ __('Continue') }}
                        <x-icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
                    </span>
                </a>
            @endforeach
        </div>
        <p class="mt-6 max-w-3xl text-sm text-muted-foreground">
            {{ __('The assessment, church registration, dashboard, and core resources stay free. ME2 consultancy is optional and never required.') }}
            <a class="text-primary underline" href="{{ route('comic.services') }}">{{ __('View optional paid services') }}</a>
        </p>
    </x-site.section>

    {{-- Implementation journey --}}
    <x-site.section id="implementation-journey" size="tight">
        <div class="max-w-3xl">
            <x-site.heading as="h2" size="md">{{ __('Implementation Approach') }}</x-site.heading>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($journeySteps as $step)
                <div class="rounded-2xl border border-border bg-card p-6 shadow-soft">
                    <h3 class="font-display text-2xl leading-snug">{{ $step }}</h3>
                </div>
            @endforeach
        </div>
        <div class="mt-8">
            <x-comic.practice-cycle />
        </div>
    </x-site.section>

    {{-- Key intervention areas --}}
    <x-site.section id="intervention-areas" tone="surface" size="tight">
        <div class="max-w-3xl">
            <x-site.heading as="h2" size="md">{{ __('Key Intervention Areas') }}</x-site.heading>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($interventionAreas as $area)
                <x-site.panel interactive class="h-full">
                    <span class="grid size-11 place-items-center rounded-xl bg-primary/8 text-primary">
                        <x-icon :name="$area['icon']" class="size-5" />
                    </span>
                    <h3 class="mt-4 font-display text-xl leading-snug">{{ $area['title'] }}</h3>
                </x-site.panel>
            @endforeach
        </div>
    </x-site.section>

    {{-- Expected outcomes --}}
    <x-site.section id="expected-outcomes" size="tight">
        <div class="grid gap-6 lg:grid-cols-12 lg:gap-10 lg:items-center">
            <div class="lg:col-span-5">
                <x-site.heading as="h2" size="md">{{ __('Expected Outcomes') }}</x-site.heading>
            </div>
            <x-site.prose class="lg:col-span-7">
                <p>
                    {{ \App\Comic\Content\ComicCopy::text('outcomes') }}
                </p>
            </x-site.prose>
        </div>
    </x-site.section>

    {{-- Call to action + primary buttons --}}
    <x-site.section id="call-to-action" tone="ink" size="tight" class="!text-ink-foreground">
        <div class="mx-auto max-w-3xl text-center">
            <x-site.heading as="h2" size="lg" class="text-ink-foreground">
                {{ __('One-Line Identity') }}
            </x-site.heading>
            <p class="mx-auto mt-4 max-w-2xl text-[1.0625rem] leading-[1.85] text-ink-foreground">
                {{ \App\Comic\Content\ComicCopy::text('hero_identity') }}
            </p>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($allActions as $action)
                <a
                    href="{{ $action['href'] }}"
                    class="group flex h-full flex-col items-start rounded-2xl border border-ink-foreground/15 bg-ink-foreground/5 p-5 transition-all duration-300 hover:-translate-y-1 hover:border-accent/50 hover:bg-ink-foreground/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                >
                    <span class="grid size-11 place-items-center rounded-xl bg-accent text-accent-foreground">
                        <x-icon :name="$action['icon']" class="size-5" />
                    </span>
                    <span class="mt-4 font-display text-xl leading-snug text-ink-foreground">
                        {{ $action['label'] }}
                    </span>
                    <span class="mt-auto inline-flex items-center gap-2 pt-4 text-sm font-medium text-accent">
                        {{ __('Continue') }}
                        <x-icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
                    </span>
                </a>
            @endforeach
        </div>
    </x-site.section>
</x-layouts.site>
