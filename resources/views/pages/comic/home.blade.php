@php
$primaryActions = [
    ['label' => 'Assess Your Church', 'href' => route('contact'), 'icon' => 'clipboard-list'],
    ['label' => 'Register Your Church', 'href' => route('contact'), 'icon' => 'building-2'],
    ['label' => 'Join a Training', 'href' => route('contact'), 'icon' => 'graduation-cap'],
    ['label' => 'Access Resources', 'href' => route('contact'), 'icon' => 'book-open'],
    ['label' => 'Partner with CoMiC', 'href' => route('partner'), 'icon' => 'handshake'],
];

$frameworkPillars = [
    [
        'title' => 'Diagnose',
        'body' => 'Understand where your church stands in communication, digital readiness, and ministry engagement.',
    ],
    [
        'title' => 'Design',
        'body' => 'Build a practical roadmap that aligns strategy, systems, teams, and tools with your mission.',
    ],
    [
        'title' => 'Develop',
        'body' => 'Strengthen capacity through training, mentoring, templates, and guided implementation.',
    ],
    [
        'title' => 'Deploy',
        'body' => 'Activate platforms, workflows, and content practices that serve every generation well.',
    ],
    [
        'title' => 'Deepen',
        'body' => 'Measure progress, refine what works, and grow sustainable communication culture over time.',
    ],
];

$developmentLevels = [
    [
        'level' => 'Level 1',
        'title' => 'Aware',
        'body' => 'The church recognizes communication gaps but relies on informal, reactive practices.',
    ],
    [
        'level' => 'Level 2',
        'title' => 'Emerging',
        'body' => 'Basic channels exist. Branding, messaging, and team roles are still inconsistent.',
    ],
    [
        'level' => 'Level 3',
        'title' => 'Structured',
        'body' => 'Clear workflows, content rhythms, and ownership begin to support weekly ministry.',
    ],
    [
        'level' => 'Level 4',
        'title' => 'Integrated',
        'body' => 'Communication strategy connects worship, discipleship, outreach, and digital platforms.',
    ],
    [
        'level' => 'Level 5',
        'title' => 'Transformational',
        'body' => 'The church communicates with excellence, reaches every generation, and multiplies impact.',
    ],
];

$journeySteps = [
    ['step' => '01', 'title' => 'Discover', 'body' => 'Complete a CoMiC assessment and clarify your starting point.'],
    ['step' => '02', 'title' => 'Register', 'body' => 'Onboard your church and identify leaders who will champion the journey.'],
    ['step' => '03', 'title' => 'Train', 'body' => 'Equip pastors, media teams, and volunteers with practical skills.'],
    ['step' => '04', 'title' => 'Implement', 'body' => 'Apply frameworks, tools, and playbooks inside real ministry contexts.'],
    ['step' => '05', 'title' => 'Grow', 'body' => 'Track outcomes, share learning, and advance to the next development level.'],
];

$interventionAreas = [
    ['icon' => 'radio', 'title' => 'Communication Strategy', 'body' => 'Clarify audiences, messages, and ministry priorities.'],
    ['icon' => 'image', 'title' => 'Brand & Visual Identity', 'body' => 'Build consistent, trustworthy church presence across channels.'],
    ['icon' => 'laptop', 'title' => 'Digital Platforms', 'body' => 'Strengthen websites, livestreams, and social media systems.'],
    ['icon' => 'users', 'title' => 'Team Capacity', 'body' => 'Train leaders and volunteers to communicate with excellence.'],
    ['icon' => 'sparkles', 'title' => 'AI for Ministry', 'body' => 'Use emerging tools responsibly to improve clarity and reach.'],
    ['icon' => 'heart-handshake', 'title' => 'Inclusive Engagement', 'body' => 'Design communication that serves children, youth, families, and persons with disabilities.'],
];

$outcomes = [
    'Clearer gospel communication across every ministry touchpoint',
    'Stronger digital presence that serves members and seekers alike',
    'Equipped communication and media teams with shared standards',
    'Measurable progress across CoMiC development levels',
    'Healthier collaboration between churches, trainers, and partners',
    'Sustainable systems that reduce burnout and increase ministry reach',
];
@endphp

<x-layouts.site
    title="CoMiC Home | Church Communication Maturity & Impact Catalyst"
    description="CoMiC helps churches assess readiness, grow communication capacity, and implement practical digital ministry systems that serve every generation."
>
    {{-- A. Introduction + primary actions --}}
    <section class="relative isolate overflow-hidden bg-ink">
        <img
            src="{{ asset('images/church.jpg') }}"
            alt="A church media team preparing cameras and livestream equipment before a service"
            width="1920"
            height="1280"
            class="absolute inset-0 size-full object-cover object-center opacity-30"
        >
        <div class="absolute inset-0 bg-gradient-to-b from-ink/90 via-ink/85 to-ink/95" aria-hidden="true"></div>
        <x-site.container class="relative py-24 text-center sm:py-32 lg:py-40">
            <div class="mx-auto max-w-4xl">
                <p class="rise eyebrow text-accent">CoMiC Home</p>
                <x-site.heading as="h1" size="xl" class="rise mt-6 text-ink-foreground">
                    CoMiC
                </x-site.heading>
                <p class="rise mt-6 font-display text-2xl italic text-accent sm:text-3xl">
                    Church Communication Maturity &amp; Impact Catalyst
                </p>
                <p class="rise mx-auto mt-8 max-w-3xl text-[1.0625rem] leading-[1.85] text-ink-foreground/85">
                    CoMiC is ME2 Foundation’s framework for helping churches communicate the gospel with
                    clarity, build digital capacity with integrity, and grow from reactive messaging into
                    transformational ministry communication.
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

    {{-- Vision --}}
    <x-site.section id="vision">
        <div class="grid gap-12 lg:grid-cols-12 lg:items-center lg:gap-16">
            <div class="lg:col-span-5">
                <x-site.eyebrow>Vision</x-site.eyebrow>
                <x-site.heading as="h2" size="lg" class="mt-6">
                    Churches communicating with excellence across Africa
                </x-site.heading>
            </div>
            <x-site.prose class="lg:col-span-7">
                <p>
                    We envision churches that communicate with biblical clarity, cultural relevance, and
                    technological wisdom — reaching every generation, strengthening discipleship, and
                    extending the mission of Christ beyond the walls of the building.
                </p>
                <p>
                    CoMiC exists so congregations can move from fragmented communication efforts into
                    coherent, Spirit-led systems that serve people well and multiply gospel impact.
                </p>
            </x-site.prose>
        </div>
    </x-site.section>

    {{-- Mission --}}
    <section class="bg-primary text-primary-foreground">
        <x-site.container class="py-20 sm:py-24">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-center lg:gap-16">
                <div class="lg:col-span-5">
                    <p class="eyebrow text-accent">Mission</p>
                    <x-site.heading as="h2" size="lg" class="mt-6">
                        Equip churches to grow communication maturity and ministry impact
                    </x-site.heading>
                </div>
                <p class="text-[1.0625rem] leading-[1.85] text-primary-foreground/90 lg:col-span-7 lg:text-lg">
                    CoMiC assesses church communication readiness, builds practical capacity through
                    training and resources, and guides congregations through an implementation journey
                    that strengthens strategy, teams, platforms, and inclusive engagement.
                </p>
            </div>
        </x-site.container>
    </section>

    {{-- Core problem --}}
    <x-site.section id="core-problem" tone="surface">
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <x-site.eyebrow>Core problem</x-site.eyebrow>
                <x-site.heading as="h2" size="md" class="mt-6">
                    Many churches are influential — yet under-equipped to communicate in a digital world
                </x-site.heading>
            </div>
            <div class="space-y-6 lg:col-span-7">
                <x-site.prose>
                    <p>
                        The Church remains one of the most trusted institutions in shaping values,
                        families, and communities. Yet many congregations struggle with unclear messaging,
                        inconsistent branding, under-trained media teams, fragmented digital tools, and
                        limited capacity to engage younger generations.
                    </p>
                    <p>
                        Without a shared framework, churches often buy tools before defining strategy,
                        launch channels without ownership, or burn out volunteers who are asked to do
                        everything without support. The result is noise instead of clarity — activity
                        instead of transformation.
                    </p>
                </x-site.prose>
                <x-site.panel class="bg-ink text-ink-foreground">
                    <p class="eyebrow text-accent">Why CoMiC matters</p>
                    <p class="mt-5 font-display text-2xl leading-snug sm:text-3xl">
                        Communication is not merely administration. It is ministry — and ministry that
                        deserves intentional growth.
                    </p>
                </x-site.panel>
            </div>
        </div>
    </x-site.section>

    {{-- CoMiC framework --}}
    <x-site.section id="framework">
        <div class="max-w-3xl">
            <x-site.eyebrow>CoMiC framework</x-site.eyebrow>
            <x-site.heading as="h2" size="lg" class="mt-6">
                A practical pathway from assessment to lasting change
            </x-site.heading>
            <p class="mt-7 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                The CoMiC framework helps churches diagnose reality, design a clear plan, develop people
                and systems, deploy what works, and deepen maturity over time.
            </p>
        </div>
        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($frameworkPillars as $pillar)
                <x-site.panel class="h-full">
                    <p class="text-sm font-medium text-primary">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                    <h3 class="mt-4 font-display text-2xl leading-snug">{{ $pillar['title'] }}</h3>
                    <p class="mt-3 text-[0.95rem] leading-relaxed text-muted-foreground">{{ $pillar['body'] }}</p>
                </x-site.panel>
            @endforeach
        </div>
    </x-site.section>

    {{-- Development levels --}}
    <x-site.section id="development-levels" tone="paper">
        <div class="max-w-3xl">
            <x-site.eyebrow>Development levels</x-site.eyebrow>
            <x-site.heading as="h2" size="md" class="mt-6">
                Know where you are. Grow toward where you are called.
            </x-site.heading>
            <p class="mt-7 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                CoMiC maps church communication maturity across five development levels so leaders can
                celebrate progress and focus on the next faithful step.
            </p>
        </div>
        <ol class="mt-12 grid gap-5 lg:grid-cols-5" role="list">
            @foreach ($developmentLevels as $level)
                <li>
                    <x-site.panel class="h-full">
                        <p class="eyebrow text-secondary">{{ $level['level'] }}</p>
                        <h3 class="mt-4 font-display text-2xl leading-snug">{{ $level['title'] }}</h3>
                        <p class="mt-3 text-[0.95rem] leading-relaxed text-muted-foreground">{{ $level['body'] }}</p>
                    </x-site.panel>
                </li>
            @endforeach
        </ol>
    </x-site.section>

    {{-- Implementation journey --}}
    <x-site.section id="implementation-journey" tone="surface">
        <div class="max-w-3xl">
            <x-site.eyebrow>Implementation journey</x-site.eyebrow>
            <x-site.heading as="h2" size="md" class="mt-6">
                From first conversation to sustained capacity
            </x-site.heading>
        </div>
        <div class="mt-12 grid gap-5 md:grid-cols-2 xl:grid-cols-5">
            @foreach ($journeySteps as $step)
                <div class="rounded-2xl border border-border bg-card p-7 shadow-soft">
                    <p class="font-display text-3xl text-accent">{{ $step['step'] }}</p>
                    <h3 class="mt-4 font-display text-2xl leading-snug">{{ $step['title'] }}</h3>
                    <p class="mt-3 text-[0.95rem] leading-relaxed text-muted-foreground">{{ $step['body'] }}</p>
                </div>
            @endforeach
        </div>
    </x-site.section>

    {{-- Key intervention areas --}}
    <x-site.section id="intervention-areas">
        <div class="max-w-3xl">
            <x-site.eyebrow>Key intervention areas</x-site.eyebrow>
            <x-site.heading as="h2" size="md" class="mt-6">
                Where CoMiC strengthens church communication
            </x-site.heading>
        </div>
        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($interventionAreas as $area)
                <x-site.panel interactive class="h-full">
                    <span class="grid size-11 place-items-center rounded-xl bg-primary/8 text-primary">
                        <x-icon :name="$area['icon']" class="size-5" />
                    </span>
                    <h3 class="mt-6 font-display text-2xl leading-snug">{{ $area['title'] }}</h3>
                    <p class="mt-3 text-[0.95rem] leading-relaxed text-muted-foreground">{{ $area['body'] }}</p>
                </x-site.panel>
            @endforeach
        </div>
    </x-site.section>

    {{-- Expected outcomes --}}
    <x-site.section id="expected-outcomes" tone="surface">
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <x-site.eyebrow>Expected outcomes</x-site.eyebrow>
                <x-site.heading as="h2" size="md" class="mt-6">
                    What churches gain through CoMiC
                </x-site.heading>
                <p class="mt-7 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                    CoMiC is designed for measurable ministry progress — not one-off projects that fade
                    after a workshop.
                </p>
            </div>
            <div class="lg:col-span-7">
                <x-site.list-panel title="Outcomes we work toward" :items="$outcomes" />
            </div>
        </div>
    </x-site.section>

    {{-- Call to action + primary buttons --}}
    <x-site.section id="call-to-action" tone="ink" class="!text-ink-foreground">
        <div class="mx-auto max-w-3xl text-center">
            <p class="eyebrow text-accent">Call to action</p>
            <x-site.heading as="h2" size="lg" class="mt-6 text-ink-foreground">
                Take the next step with CoMiC
            </x-site.heading>
            <p class="mx-auto mt-7 max-w-2xl text-[1.0625rem] leading-[1.85] text-ink-foreground/85">
                Whether you are assessing readiness, registering your church, joining a training cohort,
                accessing resources, or exploring partnership — CoMiC gives your congregation a clear
                starting point and a shared path forward.
            </p>
        </div>
        <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($primaryActions as $action)
                <a
                    href="{{ $action['href'] }}"
                    class="group flex h-full flex-col items-start rounded-2xl border border-ink-foreground/15 bg-ink-foreground/5 p-6 transition-all duration-300 hover:-translate-y-1 hover:border-accent/50 hover:bg-ink-foreground/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                >
                    <span class="grid size-11 place-items-center rounded-xl bg-accent text-accent-foreground">
                        <x-icon :name="$action['icon']" class="size-5" />
                    </span>
                    <span class="mt-5 font-display text-xl leading-snug text-ink-foreground">
                        {{ $action['label'] }}
                    </span>
                    <span class="mt-auto inline-flex items-center gap-2 pt-6 text-sm font-medium text-accent">
                        Continue
                        <x-icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
                    </span>
                </a>
            @endforeach
        </div>
    </x-site.section>
</x-layouts.site>
