@php
$primaryActions = [
    ['label' => 'Assess Your Church', 'href' => route('contact'), 'icon' => 'clipboard-list'],
    ['label' => 'Register Your Church', 'href' => route('contact'), 'icon' => 'building-2'],
    ['label' => 'Join a Training', 'href' => route('contact'), 'icon' => 'graduation-cap'],
    ['label' => 'Access Resources', 'href' => route('contact'), 'icon' => 'book-open'],
    ['label' => 'Partner with CoMiC', 'href' => route('partner'), 'icon' => 'handshake'],
];

$coreProblems = [
    ['icon' => 'message-square', 'text' => 'Fragmented and inconsistent messaging'],
    ['icon' => 'radio', 'text' => 'Limited understanding of media and digital culture'],
    ['icon' => 'settings', 'text' => 'Weak or absent communication systems'],
    ['icon' => 'users', 'text' => 'Underdeveloped communication capacity'],
    ['icon' => 'laptop', 'text' => 'Low and uneven adoption of communication technologies'],
    ['icon' => 'activity', 'text' => 'Reactive rather than intentional public engagement'],
];

$developmentLevels = [
    [
        'heading' => 'LEVEL 1: FOUNDATION – Theology & Literacy',
        'items' => [
            [
                'label' => 'Theology',
                'body' => 'Grounding church communication in biblical truth and the Church’s understanding of witness, proclamation, and mission.',
            ],
            [
                'label' => 'Literacy',
                'body' => 'Equipping churches to understand communication environments, including media systems, cultural dynamics, public narratives, and digital communication behavior.',
            ],
        ],
    ],
    [
        'heading' => 'LEVEL 2: SYSTEMS – Infrastructure & Capacity',
        'items' => [
            [
                'label' => 'Infrastructure',
                'body' => 'Building structured communication systems, platforms, and workflows that enable consistent content creation, management, and distribution.',
            ],
            [
                'label' => 'Capacity',
                'body' => 'Developing communication leadership within churches through structured training, role definition, and ongoing mentorship.',
            ],
        ],
    ],
    [
        'heading' => 'LEVEL 3: ACCELERATION – Emerging Technologies',
        'items' => [
            [
                'label' => 'Emerging Technologies (Artificial Intelligence, Digital Media Platforms, Data Analytics, Automation Systems)',
                'body' => 'Integrating modern technologies to enhance communication effectiveness and reach.',
            ],
        ],
    ],
];

$journeySteps = [
    'Phase 1: Communication Status Assessment',
    'Phase 2: Intervention Design',
    'Phase 3: Capacity Building',
    'Phase 4: Infrastructure Development',
    'Phase 5: Implementation Support',
    'Phase 6: Continuous Improvement',
];

$interventionAreas = [
    ['icon' => 'clipboard-list', 'title' => 'Communication audits and diagnostics'],
    ['icon' => 'radio', 'title' => 'Church communication strategy development'],
    ['icon' => 'graduation-cap', 'title' => 'Training and certification of communication teams'],
    ['icon' => 'laptop', 'title' => 'Digital communication systems'],
    ['icon' => 'message-square', 'title' => 'Narrative shaping and crisis communication support'],
    ['icon' => 'file-text', 'title' => 'Content production systems'],
    ['icon' => 'sparkles', 'title' => 'Emerging technologies-enabled tools'],
    ['icon' => 'users', 'title' => 'Regional learning hubs'],
];

$heroPillars = [
    [
        'level' => 'Level 1',
        'title' => 'Foundation',
        'icon' => 'book-open',
        'iconClass' => 'bg-primary text-primary-foreground',
        'body' => 'Level 1 of the CoMiC framework: theology and literacy. It grounds church communication in biblical witness and equips churches to understand communication, media, and digital behaviour.',
        'topics' => 'Theology, communication understanding, media and digital literacy, audience understanding, and ethics.',
        'href' => route('comic.home').'#framework',
        'action' => 'Explore the framework',
        'delay' => '80ms',
    ],
    [
        'level' => 'Level 2',
        'title' => 'Systems',
        'icon' => 'settings',
        'iconClass' => 'bg-secondary text-secondary-foreground',
        'body' => 'Level 2 of the CoMiC framework: infrastructure and capacity. It builds communication systems, platforms, workflows, and communication leadership.',
        'topics' => 'Strategy, team, content, platforms, workflow, and crisis communication.',
        'href' => route('contact'),
        'action' => 'Take the assessment',
        'delay' => '160ms',
    ],
    [
        'level' => 'Level 3',
        'title' => 'Acceleration',
        'icon' => 'rocket',
        'iconClass' => 'bg-accent text-accent-foreground',
        'body' => 'Level 3 of the CoMiC framework: emerging technologies, including artificial intelligence, analytics, automation, and technology readiness.',
        'topics' => 'AI adoption, analytics, automation, digital innovation, and emerging platforms.',
        'href' => route('comic.join'),
        'action' => 'Join CoMiC',
        'delay' => '240ms',
    ],
];
@endphp

<x-layouts.site
    title="CoMiC Home | Communications Mission for Churches"
    description="CoMiC equips churches to move from to a structured fragmented communication, clear, and credible Gospel witness."
>
    {{-- A. CoMiC introduction --}}
    <section class="relative isolate overflow-hidden bg-ink" aria-labelledby="comic-hero-heading">
        <img
            src="{{ asset('images/church.jpg') }}"
            alt="A church media team preparing cameras and livestream equipment before a service"
            width="1920"
            height="1280"
            class="absolute inset-0 size-full object-cover object-center opacity-40"
        >
        <div class="absolute inset-0 bg-gradient-to-b from-ink/85 via-ink/80 to-ink lg:bg-gradient-to-br lg:from-ink lg:via-ink/90 lg:to-primary/75" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -left-24 top-8 size-72 rounded-full bg-accent/30 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-16 bottom-0 size-80 rounded-full bg-secondary/35 blur-3xl" aria-hidden="true"></div>
        <x-site.container class="relative py-16 sm:py-20 lg:py-24">
            <div class="mx-auto max-w-3xl text-center">
                <p class="rise text-[0.75rem] font-medium tracking-[0.18em] text-accent uppercase">ME2 Foundation</p>
                <x-site.heading id="comic-hero-heading" as="h1" size="xl" class="rise mt-4 text-ink-foreground">
                    CoMiC
                </x-site.heading>
                <p class="rise mt-5 font-display text-2xl italic text-accent sm:text-3xl">
                    Communications Mission for Churches
                </p>
                <p class="rise mx-auto mt-6 max-w-2xl text-[1.0625rem] leading-[1.75] text-ink-foreground/90">
                    Three development levels carry a church from theological grounding and literacy, through communication systems, into the responsible use of emerging technology.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-5 md:grid-cols-3">
                @foreach ($heroPillars as $pillar)
                    <article
                        class="rise group flex h-full flex-col rounded-2xl border border-white/15 bg-card p-6 text-foreground shadow-soft motion-safe:transition motion-safe:duration-300 motion-safe:hover:-translate-y-1 motion-safe:hover:border-primary/30 motion-safe:hover:shadow-lift"
                        style="animation-delay: {{ $pillar['delay'] }}"
                    >
                        <span class="grid size-12 place-items-center rounded-xl {{ $pillar['iconClass'] }}">
                            <x-icon :name="$pillar['icon']" class="size-6" />
                        </span>
                        <p class="mt-5 text-[0.7rem] font-medium tracking-[0.14em] text-muted-foreground uppercase">{{ $pillar['level'] }}</p>
                        <h2 class="mt-2 font-display text-3xl leading-tight text-foreground">{{ $pillar['title'] }}</h2>
                        <p class="mt-3 text-[0.95rem] leading-relaxed text-muted-foreground">{{ $pillar['body'] }}</p>
                        <p class="mt-4 text-[0.85rem] leading-relaxed text-foreground/85">{{ $pillar['topics'] }}</p>
                        <a
                            href="{{ $pillar['href'] }}"
                            class="mt-auto inline-flex min-h-11 items-center gap-2 pt-6 text-[0.95rem] font-medium text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        >
                            {{ $pillar['action'] }}
                            <x-icon name="arrow-right" class="size-4 motion-safe:transition-transform motion-safe:group-hover:translate-x-1" />
                        </a>
                    </article>
                @endforeach
            </div>
        </x-site.container>
    </section>

    {{-- CoMiC introduction --}}
    <x-site.section size="tight">
        <div class="grid gap-8 lg:grid-cols-12 lg:items-start lg:gap-12">
            <div class="lg:col-span-5">
                <div class="lg:sticky lg:top-20">
                    <x-site.heading as="h2" size="md">
                        CoMiC (Communications Mission for Churches)
                    </x-site.heading>
                    <div class="mt-6 overflow-hidden rounded-2xl shadow-lift">
                        <img
                            src="{{ asset('images/church.jpg') }}"
                            alt="A church media team preparing cameras and livestream equipment before a service"
                            width="1600"
                            height="1200"
                            loading="lazy"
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
                            CoMiC (Communications Mission for Churches) is a structured church-strengthening initiative designed to improve how churches in Kenya communicate the Gospel and their ministry in a rapidly changing media and digital environment.
                        </p>
                    </div>
                </article>

                <article class="rounded-2xl border border-border bg-card p-6 shadow-soft sm:p-7">
                    <div class="flex items-start gap-4">
                        <span class="mt-1 grid size-10 shrink-0 place-items-center rounded-xl bg-secondary/15 text-secondary">
                            <x-icon name="message-square" class="size-5" />
                        </span>
                        <p class="text-[1.0625rem] leading-[1.85] text-muted-foreground">
                            It responds to a growing disconnect between strong theological conviction and weak communication systems. While churches remain active in ministry, many lack clarity, structure, skills, and tools required for consistent and effective communication.
                        </p>
                    </div>
                </article>

                <article class="relative overflow-hidden rounded-2xl border border-border bg-ink p-6 text-ink-foreground shadow-lift sm:p-7">
                    <div class="absolute inset-y-0 left-0 w-1.5 bg-accent" aria-hidden="true"></div>
                    <p class="eyebrow text-accent">Conviction</p>
                    <p class="mt-4 font-display text-2xl leading-snug sm:text-[1.85rem]">
                        CoMiC is built on the conviction that clear communication strengthens ministry impact and enables the Church’s witness to be more faithfully heard and understood.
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
                    <x-site.heading as="h2" size="md" class="mt-5">Vision</x-site.heading>
                    <div class="mt-4 h-px w-14 bg-accent" aria-hidden="true"></div>
                    <p class="mt-5 font-display text-2xl leading-snug text-foreground sm:text-[1.85rem] sm:leading-[1.35]">
                        A Church in Kenya that communicates the Gospel and its ministry with clarity, credibility, and contemporary relevance across all platforms and generations.
                    </p>
                </div>
            </article>

            <article id="mission" class="relative flex h-full flex-col overflow-hidden rounded-[1.75rem] bg-primary p-7 text-primary-foreground shadow-lift sm:p-8">
                <div class="absolute -bottom-12 -left-8 size-48 rounded-full bg-accent/25 blur-3xl" aria-hidden="true"></div>
                <div class="relative">
                    <span class="grid size-12 place-items-center rounded-xl bg-accent text-accent-foreground">
                        <x-icon name="compass" class="size-6" />
                    </span>
                    <x-site.heading as="h2" size="md" class="mt-5 text-primary-foreground">Mission</x-site.heading>
                    <div class="mt-4 h-px w-14 bg-accent" aria-hidden="true"></div>
                    <p class="mt-5 text-[1.0625rem] leading-[1.85] text-primary-foreground/95 sm:text-lg">
                        To strengthen church communication through theological grounding, literacy development, systems building, leadership capacity, and the responsible integration of emerging technologies.
                    </p>

                    <ul class="mt-7 grid gap-3 sm:grid-cols-2" role="list">
                        @foreach ([
                            'theological grounding',
                            'literacy development',
                            'systems building',
                            'leadership capacity',
                            'responsible integration of emerging technologies',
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
            <x-site.heading as="h2" size="md">Core Problem Statement</x-site.heading>
            <p class="mt-4 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                Many churches face a communication deficit characterized by:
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
                    <p class="font-display text-3xl italic text-accent sm:text-4xl">Impact</p>
                </div>
                <div class="px-6 py-6 lg:col-span-9 lg:px-8">
                    <p class="text-[1.0625rem] leading-[1.85] text-ink-foreground/90 lg:text-lg">
                        This results in reduced clarity of message, weakened internal alignment, and diminished public witness.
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
                    <x-site.heading as="h2" size="md">Strategic Objective</x-site.heading>
                    <div class="mt-5 hidden h-px w-16 bg-accent lg:block" aria-hidden="true"></div>
                </div>

                <div class="lg:col-span-8">
                    <p class="font-display text-2xl leading-snug text-foreground sm:text-3xl lg:text-[2.15rem] lg:leading-[1.35]">
                        To enable churches to develop intentional, structured, and contextually responsive communication systems that strengthen both internal ministry coherence and external witness.
                    </p>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-border bg-surface/80 p-5">
                            <p class="text-[0.7rem] font-medium tracking-[0.14em] text-primary uppercase">Internal</p>
                            <p class="mt-2 text-[0.98rem] font-medium leading-snug text-foreground">internal ministry coherence</p>
                        </div>
                        <div class="rounded-2xl border border-border bg-surface/80 p-5">
                            <p class="text-[0.7rem] font-medium tracking-[0.14em] text-secondary uppercase">External</p>
                            <p class="mt-2 text-[0.98rem] font-medium leading-snug text-foreground">external witness</p>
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
                CoMiC Framework: Pillars as Development Levels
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
                    </div>
                </x-site.panel>
            @endforeach
        </div>
    </x-site.section>

    {{-- Implementation journey --}}
    <x-site.section id="implementation-journey" size="tight">
        <div class="max-w-3xl">
            <x-site.heading as="h2" size="md">Implementation Approach</x-site.heading>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($journeySteps as $step)
                <div class="rounded-2xl border border-border bg-card p-6 shadow-soft">
                    <h3 class="font-display text-2xl leading-snug">{{ $step }}</h3>
                </div>
            @endforeach
        </div>
    </x-site.section>

    {{-- Key intervention areas --}}
    <x-site.section id="intervention-areas" tone="surface" size="tight">
        <div class="max-w-3xl">
            <x-site.heading as="h2" size="md">Key Intervention Areas</x-site.heading>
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
                <x-site.heading as="h2" size="md">Expected Outcomes</x-site.heading>
            </div>
            <x-site.prose class="lg:col-span-7">
                <p>
                    Clear communication systems, improved public witness, stronger internal alignment, increased digital engagement, professionalized communication workforce, and ethical adoption of emerging technologies.
                </p>
            </x-site.prose>
        </div>
    </x-site.section>

    {{-- Call to action + primary buttons --}}
    <x-site.section id="call-to-action" tone="ink" size="tight" class="!text-ink-foreground">
        <div class="mx-auto max-w-3xl text-center">
            <x-site.heading as="h2" size="lg" class="text-ink-foreground">
                One-Line Identity
            </x-site.heading>
            <p class="mx-auto mt-4 max-w-2xl text-[1.0625rem] leading-[1.85] text-ink-foreground">
                CoMiC equips churches to move from to a structured fragmented communication, clear, and credible Gospel witness.
            </p>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($primaryActions as $action)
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
                        Continue
                        <x-icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
                    </span>
                </a>
            @endforeach
        </div>
    </x-site.section>
</x-layouts.site>
