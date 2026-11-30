@php
$supportingActions = \App\Comic\Content\ComicCallsToAction::supporting();

$coreProblems = [
    ['icon' => 'messages-square', 'text' => __('Fragmented and inconsistent messaging')],
    ['icon' => 'clapperboard', 'text' => __('Limited understanding of media and digital culture')],
    ['icon' => 'network', 'text' => __('Weak or absent communication systems')],
    ['icon' => 'user-cog', 'text' => __('Underdeveloped communication capacity')],
    ['icon' => 'smartphone', 'text' => __('Low and uneven adoption of communication technologies')],
    ['icon' => 'siren', 'text' => __('Reactive rather than intentional public engagement')],
];

$developmentLevels = [
    [
        'heading' => __('LEVEL 1: FOUNDATION – Theology & Literacy'),
        'items' => [
            [
                'label' => __('Theology'),
                'href' => route('comic.theology'),
                'body' => __('Grounding church communication in biblical truth and the Church’s understanding of witness, proclamation, and mission.'),
            ],
            [
                'label' => __('Literacy'),
                'href' => route('comic.literacy'),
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

$accreditationPartners = [
    [
        'name' => __('YouVersion'),
        'role' => __('Scripture engagement'),
        'body' => __('Bible engagement tools that help churches keep Scripture at the centre of digital witness.'),
        'icon' => 'book-open',
        'status' => 'confirmed',
        'featured' => true,
    ],
    [
        'name' => __('Theological institution'),
        'role' => __('Academic partnership'),
        'body' => __('Formation and accreditation pathways for church communication leaders.'),
        'icon' => 'school',
        'status' => 'pending',
        'featured' => false,
    ],
    [
        'name' => __('Communications organisation'),
        'role' => __('Practice partnership'),
        'body' => __('Shared expertise across media, messaging, and congregational storytelling.'),
        'icon' => 'radio',
        'status' => 'pending',
        'featured' => false,
    ],
    [
        'name' => __('Global ministry network'),
        'role' => __('Reach & collaboration'),
        'body' => __('Wider church networks that extend CoMiC’s learning and support.'),
        'icon' => 'handshake',
        'status' => 'pending',
        'featured' => false,
    ],
];
@endphp

<x-layouts.site
    :title="__('CoMiC Home | Communications Mission for Churches')"
    :description="__('CoMiC equips churches to move from fragmented communication to a structured, clear and credible Gospel witness.')"
    header-theme="comic"
    palette="comic"
>
    {{-- A. CoMiC introduction — teal/mustard hero (no navy) --}}
    <section class="relative isolate overflow-hidden bg-secondary">
        <img
            src="{{ asset('images/church.jpg') }}"
            srcset="{{ asset('images/church.jpg') }} 960w, {{ asset('images/church.jpg') }} 1920w"
            sizes="100vw"
            alt="{{ __('A church media team preparing cameras and livestream equipment before a service') }}"
            width="1920"
            height="1280"
            fetchpriority="high"

            class="absolute inset-0 size-full object-cover object-center opacity-35"
        >
        <div class="absolute inset-0 bg-gradient-to-b from-secondary/80 via-secondary/75 to-secondary/95" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 h-1.5 bg-gradient-to-r from-secondary via-accent to-secondary" aria-hidden="true"></div>
        <x-site.container class="relative py-16 text-center sm:py-20 lg:py-24">
            <div class="mx-auto max-w-3xl">
                <x-site.heading as="h1" size="xl" class="rise text-secondary-foreground drop-shadow-sm">
                    {{ __('CoMiC') }}
                </x-site.heading>
                <p class="rise mt-6 font-display text-2xl italic text-accent sm:text-3xl">
                    {{ __('Communications Mission for Churches') }}
                </p>
                <p class="rise mx-auto mt-8 max-w-2xl text-[1.125rem] font-medium leading-[1.7] text-secondary-foreground">
                    {{ \App\Comic\Content\ComicCopy::text('hero_identity') }}
                </p>
                @if ($assessAction ?? null)
                    <div class="rise mt-10 flex flex-wrap items-center justify-center gap-3">
                        <a
                            href="{{ $assessAction['href'] }}"
                            class="inline-flex min-h-12 items-center justify-center rounded-full bg-accent px-6 text-sm font-medium text-accent-foreground shadow-soft"
                        >
                            {{ $assessAction['label'] }}
                        </a>
                    </div>
                @endif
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
                            alt="{{ __('A church media team preparing cameras and livestream equipment before a service') }}"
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
                            __('Theological Grounding'),
                            __('Literacy Development'),
                            __('Systems Building'),
                            __('Leadership Capacity'),
                            __('Responsible Integration of Emerging Technologies'),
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

    {{-- Accreditation & partners --}}
    <x-site.section id="accreditation" tone="surface" size="tight">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <p class="eyebrow text-primary">{{ __('Network') }}</p>
                <x-site.heading as="h2" size="md" class="mt-3">{{ __('Accreditation & partners') }}</x-site.heading>
                <p class="mt-4 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                    {{ __('Trusted collaborators strengthen CoMiC’s reach and accountability. Confirmed partners appear first; remaining places will be named as agreements are signed.') }}
                </p>
            </div>
            <a
                href="{{ route('comic.partner') }}"
                class="inline-flex min-h-11 shrink-0 items-center gap-2 self-start rounded-full border border-border bg-card px-5 text-sm font-medium text-foreground shadow-soft transition-all duration-300 hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-lift focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
            >
                {{ __('Apply to partner with CoMiC') }}
                <x-icon name="arrow-right" class="size-4" />
            </a>
        </div>

        <ul class="mt-10 grid list-none gap-4 lg:grid-cols-12" role="list">
            @foreach ($accreditationPartners as $partner)
                @php
                    $isConfirmed = ($partner['status'] ?? '') === 'confirmed';
                    $isFeatured = ! empty($partner['featured']);
                @endphp
                <li @class([
                    'group relative overflow-hidden rounded-[1.75rem] border p-6 shadow-soft transition-all duration-300 hover:-translate-y-1 hover:shadow-lift sm:p-7',
                    'lg:col-span-5 border-transparent bg-ink text-ink-foreground' => $isFeatured,
                    'lg:col-span-7 border-border bg-card hover:border-primary/35' => ! $isFeatured && $loop->iteration === 2,
                    'lg:col-span-6 border-border bg-card hover:border-primary/35' => ! $isFeatured && $loop->iteration > 2,
                ])>
                    @if ($isFeatured)
                        <div class="absolute -right-16 -top-16 size-48 rounded-full bg-accent/20 blur-3xl" aria-hidden="true"></div>
                        <div class="absolute inset-y-0 left-0 w-1.5 bg-accent" aria-hidden="true"></div>
                    @else
                        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-primary via-secondary to-accent opacity-0 transition-opacity duration-300 group-hover:opacity-100" aria-hidden="true"></div>
                    @endif

                    <div class="relative flex h-full flex-col">
                        <div class="flex items-start justify-between gap-4">
                            <span @class([
                                'grid size-12 place-items-center rounded-xl',
                                'bg-accent text-accent-foreground' => $isFeatured,
                                'bg-primary/10 text-primary' => ! $isFeatured,
                            ])>
                                <x-icon :name="$partner['icon']" class="size-6" />
                            </span>
                            <span @class([
                                'inline-flex items-center rounded-full px-3 py-1 text-[0.7rem] font-medium tracking-[0.08em] uppercase',
                                'bg-accent/20 text-accent' => $isConfirmed,
                                'border border-dashed border-border text-muted-foreground' => ! $isConfirmed,
                            ])>
                                {{ $isConfirmed ? __('Confirmed') : __('Coming soon') }}
                            </span>
                        </div>

                        <p @class([
                            'mt-5 text-[0.72rem] font-medium tracking-[0.14em] uppercase',
                            'text-accent' => $isFeatured,
                            'text-muted-foreground' => ! $isFeatured,
                        ])>
                            {{ $partner['role'] }}
                        </p>
                        <h3 @class([
                            'mt-2 font-display text-2xl leading-snug',
                            'text-ink-foreground' => $isFeatured,
                            'text-foreground' => ! $isFeatured,
                        ])>
                            {{ $partner['name'] }}
                        </h3>
                        <p @class([
                            'mt-3 text-[0.98rem] leading-relaxed',
                            'text-ink-foreground/80' => $isFeatured,
                            'text-muted-foreground' => ! $isFeatured,
                        ])>
                            {{ $partner['body'] }}
                        </p>
                    </div>
                </li>
            @endforeach
        </ul>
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
                        <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-primary/10 text-primary transition-colors group-hover:bg-primary group-hover:text-primary-foreground">
                            <x-icon :name="$problem['icon']" class="size-6" />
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
                                <h4 class="text-[0.95rem] font-medium text-foreground">
                                    @if (! empty($item['href']))
                                        <a href="{{ $item['href'] }}" class="text-foreground underline decoration-primary/40 underline-offset-2 transition-colors hover:text-primary hover:decoration-primary">{{ $item['label'] }}</a>
                                    @else
                                        {{ $item['label'] }}
                                    @endif
                                    :
                                </h4>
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
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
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

    {{-- Internship opportunities --}}
    <x-site.section id="internships" tone="surface" size="tight">
        <article class="relative overflow-hidden rounded-[1.75rem] border border-border bg-card p-7 shadow-lift sm:p-8 lg:p-10">
            <div class="absolute -right-16 -top-16 size-48 rounded-full bg-accent/20 blur-3xl" aria-hidden="true"></div>
            <div class="absolute inset-y-0 left-0 w-1.5 bg-accent" aria-hidden="true"></div>
            <div class="relative grid gap-8 lg:grid-cols-12 lg:items-end lg:gap-10">
                <div class="lg:col-span-7">
                    <span class="grid size-12 place-items-center rounded-xl bg-accent text-accent-foreground">
                        <x-icon name="briefcase" class="size-6" />
                    </span>
                    <x-site.heading as="h2" size="md" class="mt-5">{{ __('Internship Opportunities') }}</x-site.heading>
                    <p class="mt-3 font-display text-2xl italic leading-snug text-foreground sm:text-[1.85rem]">
                        {{ __('Grow Your Skills. Gain Experience. Make an Impact.') }}
                    </p>
                    <p class="mt-5 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                        {{ __('CoMiC offers internship opportunities for individuals seeking practical experience in church communication, media, digital engagement, and related areas. Interns gain hands-on exposure while contributing their skills to strengthening communication and advancing the Gospel.') }}
                    </p>
                </div>
                <div class="lg:col-span-5">
                    <h3 class="text-[0.72rem] font-medium tracking-[0.14em] text-muted-foreground uppercase">{{ __('Internship Application Details') }}</h3>
                    <ul class="mt-4 space-y-3 text-[0.95rem] leading-relaxed text-foreground" role="list">
                        <li>
                            <span class="font-medium">{{ __('Area of Interest') }}:</span>
                            <span class="text-muted-foreground"> {{ __('Specify the department or area you wish to gain experience in.') }}</span>
                        </li>
                        <li>
                            <span class="font-medium">{{ __('Preferred Duration') }}:</span>
                            <span class="text-muted-foreground"> {{ __('Indicate your proposed internship period.') }}</span>
                        </li>
                        <li>
                            <span class="font-medium">{{ __('Availability') }}:</span>
                            <span class="text-muted-foreground"> {{ __('State when you are available to begin.') }}</span>
                        </li>
                    </ul>
                    <a
                        href="{{ route('comic.internships.create') }}"
                        class="mt-6 inline-flex min-h-12 items-center justify-center rounded-full bg-accent px-6 text-sm font-medium text-accent-foreground transition-transform hover:-translate-y-0.5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                    >
                        {{ __('Apply for Internship') }}
                    </a>
                </div>
            </div>
        </article>
    </x-site.section>

    {{-- Church assessment preview (full flow after sign-in) --}}
    <x-site.section id="assessment-highlights" tone="surface" size="tight">
        <div class="max-w-3xl">
            <x-site.heading as="h2" size="md">{{ __('How the church assessment works') }}</x-site.heading>
            <p class="mt-4 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                {{ __('Preview the path your church follows after registering—reflect on communication maturity, see a summarized result, and receive guidance for next steps.') }}
            </p>
        </div>

        @php
            $assessmentHighlights = [
                [
                    'icon' => 'building-2',
                    'title' => __('Register or sign in with your church account'),
                    'body' => __('Create or access your church profile so responses stay tied to your congregation\'s context.'),
                ],
                [
                    'icon' => 'clipboard-list',
                    'title' => __('Answer questions across maturity stages'),
                    'body' => __('Work through structured prompts across five maturity stages: beginning → developing → functional → established → advanced.'),
                ],
                [
                    'icon' => 'chart-bar',
                    'title' => __('Receive an average score'),
                    'body' => __('Your answers roll up into a single average so leadership can see overall maturity at a glance.'),
                ],
                [
                    'icon' => 'file-text',
                    'title' => __('Get a report with recommended interventions'),
                    'body' => __('Review a written summary with tailored next steps to strengthen communication capacity.'),
                ],
            ];
        @endphp

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($assessmentHighlights as $highlight)
                <x-site.panel class="h-full p-6 sm:p-7">
                    <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-primary/8 text-primary">
                        <x-icon :name="$highlight['icon']" class="size-5" />
                    </span>
                    <h3 class="mt-4 font-display text-xl leading-snug">{{ $highlight['title'] }}</h3>
                    <p class="mt-3 text-[0.95rem] leading-relaxed text-muted-foreground">{{ $highlight['body'] }}</p>
                </x-site.panel>
            @endforeach
        </div>

        <div class="mt-8 flex flex-wrap items-center gap-4">
            <a
                href="{{ route('comic.assess') }}"
                class="inline-flex items-center gap-2 rounded-xl bg-accent px-5 py-3 text-sm font-semibold text-accent-foreground shadow-soft transition hover:bg-accent/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
            >
                {{ __('Assess Your Church') }}
                <x-icon name="arrow-right" class="size-4" />
            </a>
            <p class="max-w-xl text-sm text-muted-foreground">
                {{ __('Signing in unlocks the full questionnaire, scoring, and downloadable report.') }}
            </p>
        </div>
    </x-site.section>

    {{-- Implementation journey --}}
    <x-site.section id="implementation-journey" size="tight">
        <div class="max-w-3xl">
            <x-site.heading as="h2" size="md">{{ __('Implementation Approach') }}</x-site.heading>
            <p class="mt-4 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                {{ __('An eight-phase journey that moves churches from diagnosis to durable communication capacity.') }}
            </p>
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

    {{-- Call to action --}}
    <x-site.section id="call-to-action" size="tight" class="bg-secondary text-secondary-foreground">
        <div class="mx-auto max-w-3xl text-center">
            <x-site.heading as="h2" size="lg" class="text-secondary-foreground">
                {{ __('One-Line Identity') }}
            </x-site.heading>
            <p class="mx-auto mt-4 max-w-2xl text-[1.0625rem] leading-[1.85] text-secondary-foreground">
                {{ \App\Comic\Content\ComicCopy::text('hero_identity') }}
            </p>
        </div>
    </x-site.section>
</x-layouts.site>
