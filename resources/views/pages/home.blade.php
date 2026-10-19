@php
$pillars = [
    [
        'icon' => 'graduation-cap',
        'eyebrow' => 'Education',
        'title' => 'Preparing Learners for Life, Leadership and Purpose',
        'body' => 'Education should do more than prepare young people to pass examinations it should prepare them to navigate life, solve problems, create opportunities, and contribute meaningfully to society.',
        'image' => asset('images/education.jpg'),
        'alt' => 'Students learning together with a teacher in a bright classroom',
        'to' => route('pillars.education'),
    ],
    [
        'icon' => 'lightbulb',
        'eyebrow' => 'Entrepreneurship & Economic Empowerment',
        'title' => 'Cultivating a Generation of Job Creators',
        'body' => 'ME2 Foundation believes entrepreneurship is more than a career choice.it is a mindset. That mindset should be nurtured alongside formal education, enabling young people to recognize opportunities, solve real-world challenges, and develop the confidence to build sustainable livelihoods.',
        'image' => asset('images/entrepreneurship.jpg'),
        'alt' => 'A young entrepreneur reviewing her products with a business mentor',
        'to' => route('pillars.entrepreneurship'),
    ],
    [
        'icon' => 'radio',
        'eyebrow' => 'Church Communication & Digital Transformation',
        'title' => 'Equipping Churches for Effective Ministry in a Digital World',
        'body' => 'The Church remains one of the most influential institutions in shaping values, strengthening families, and transforming communities. Yet many churches face challenges in communicating effectively within an increasingly digital and interconnected world.',
        'image' => asset('images/church.jpg'),
        'alt' => 'A church media team running a camera and livestream desk during a service',
        'to' => route('pillars.church-communication'),
    ],
];

$principles = [
    ['icon' => 'sparkles', 'title' => 'Faith', 'body' => 'inspires compassion, integrity, and purpose.'],
    ['icon' => 'compass', 'title' => 'Skill', 'body' => 'equips people with knowledge, innovation, and practical solutions.'],
    ['icon' => 'target', 'title' => 'Strategy', 'body' => 'transforms vision into measurable, sustainable impact.'],
];

$stats = [
    ['value' => '—', 'label' => 'Children Supported'],
    ['value' => '—', 'label' => 'Active Sponsors'],
    ['value' => '—', 'label' => 'Partner Schools'],
    ['value' => '—', 'label' => 'Communities Reached'],
];

$needs = [
    ['icon' => 'graduation-cap', 'label' => 'A parent or guardian looking for education support', 'to' => route('pillars.education'), 'action' => 'Education Pillar'],
    ['icon' => 'lightbulb', 'label' => 'A young person interested in entrepreneurship', 'to' => route('pillars.entrepreneurship'), 'action' => 'Entrepreneurship & Economic Empowerment'],
    ['icon' => 'heart-handshake', 'label' => 'A professional looking to volunteer or mentor', 'to' => route('volunteer'), 'action' => 'Volunteer'],
    ['icon' => 'radio', 'label' => 'A church looking for digital transformation support', 'to' => route('pillars.church-communication'), 'action' => 'Church Communication & Digital Transformation'],
    ['icon' => 'handshake', 'label' => 'A company looking for a partnership opportunity', 'to' => route('partner'), 'action' => 'Partner With Us'],
    ['icon' => 'gift', 'label' => 'A donor looking for a specific programme to support', 'to' => route('give'), 'action' => 'Give'],
    ['icon' => 'users', 'label' => 'Someone looking specifically for child sponsorship opportunities', 'to' => route('sponsorship'), 'action' => 'Child Sponsorship'],
];

$participation = [
    ['icon' => 'users', 'title' => 'Child Sponsorship', 'note' => 'A programme within the Education Pillar', 'to' => route('sponsorship')],
    ['icon' => 'heart-handshake', 'title' => 'Volunteer', 'note' => 'Give your time and skill', 'to' => route('volunteer')],
    ['icon' => 'handshake', 'title' => 'Partner With Us', 'note' => 'Partner as an organisation', 'to' => route('partner')],
    ['icon' => 'gift', 'title' => 'Give', 'note' => 'Support the work directly', 'to' => route('give')],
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
    title="ME2 Foundation: Transforming Communities. Empowering Futures."
    description="ME2 Foundation is a faith-inspired development foundation working through education, entrepreneurship, and church communication to build a legacy of hope, opportunity and service."
>
    <section class="relative isolate overflow-hidden bg-ink" aria-labelledby="home-hero-heading">
        <img
            src="{{ asset('images/hero.jpg') }}"
            alt="Schoolchildren walking together outside their school in the morning light"
            width="1920"
            height="1280"
            class="absolute inset-0 size-full object-cover object-center opacity-35"
        >
        <div class="absolute inset-0 bg-gradient-to-b from-ink/85 via-ink/80 to-ink lg:bg-gradient-to-br lg:from-ink lg:via-ink/90 lg:to-primary/75" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -left-24 top-8 size-72 rounded-full bg-accent/30 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-16 bottom-0 size-80 rounded-full bg-secondary/35 blur-3xl" aria-hidden="true"></div>
        <x-site.container class="relative py-16 sm:py-20 lg:py-24">
            <div class="mx-auto max-w-3xl text-center">
                <p class="rise text-[0.75rem] font-medium tracking-[0.18em] text-accent uppercase">ME2 Foundation</p>
                <x-site.heading id="home-hero-heading" as="h1" size="xl" class="rise mt-4 text-ink-foreground">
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

    <x-site.section>
        <div class="mx-auto max-w-3xl text-center">
            <x-site.eyebrow>Our Commitment</x-site.eyebrow>
            <x-site.heading as="h2" size="lg" class="mt-6">Practical pathways to lasting change</x-site.heading>
            <p class="mt-7 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                Guided by our conviction that
                <strong class="font-medium text-foreground">Faith, Skill and Strategy</strong> are the foundation of
                meaningful transformation, we are building a legacy of hope, opportunity, and service.
            </p>
        </div>
    </x-site.section>

    <x-site.section tone="paper">
        <div class="max-w-3xl">
            <x-site.eyebrow>Explore Our Three Pillars</x-site.eyebrow>
            <x-site.heading as="h2" size="lg" class="mt-6">Our Pillars of Transformation</x-site.heading>
        </div>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($pillars as $pillar)
                <a
                    href="{{ $pillar['to'] }}"
                    class="group flex h-full flex-col overflow-hidden rounded-2xl border border-border bg-card shadow-soft transition-all duration-300 hover:-translate-y-1 hover:border-primary/40 hover:shadow-lift focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                >
                    <div class="relative aspect-[16/9] overflow-hidden">
                        <img src="{{ $pillar['image'] }}" alt="{{ $pillar['alt'] }}" loading="lazy" class="size-full object-cover transition-transform duration-500 group-hover:scale-[1.04]">
                        <span class="absolute bottom-3 left-3 grid size-11 place-items-center rounded-xl bg-accent text-accent-foreground shadow-soft">
                            <x-icon :name="$pillar['icon']" class="size-5" />
                        </span>
                    </div>
                    <div class="flex flex-1 flex-col p-7">
                        <h3 class="font-display text-2xl leading-snug">{{ $pillar['eyebrow'] }}</h3>
                        <p class="mt-3 text-[0.95rem] font-medium leading-snug text-primary">{{ $pillar['title'] }}</p>
                        <p class="mt-4 line-clamp-4 text-[0.95rem] leading-relaxed text-muted-foreground">{{ $pillar['body'] }}</p>
                        <span class="mt-auto inline-flex items-center gap-2 pt-6 text-[0.95rem] font-medium text-primary">
                            Learn More
                            <x-icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </x-site.section>

    <x-site.section>
        <div class="max-w-3xl">
            <x-site.eyebrow>Ways to participate and support</x-site.eyebrow>
            <x-site.heading as="h2" size="md" class="mt-6">Choose how you would like to get involved</x-site.heading>
        </div>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($participation as $item)
                <a
                    href="{{ $item['to'] }}"
                    class="group flex h-full flex-col rounded-2xl border border-border bg-card p-7 shadow-soft transition-all duration-300 hover:-translate-y-1 hover:border-primary/40 hover:shadow-lift focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                >
                    <span class="grid size-11 place-items-center rounded-xl bg-accent text-accent-foreground">
                        <x-icon :name="$item['icon']" class="size-5" />
                    </span>
                    <h3 class="mt-6 font-display text-2xl leading-snug">{{ $item['title'] }}</h3>
                    <p class="mt-3 flex-1 text-[0.9rem] leading-relaxed text-muted-foreground">{{ $item['note'] }}</p>
                    <span class="mt-6 inline-flex items-center gap-2 text-[0.9rem] font-medium text-primary">
                        Continue
                        <x-icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
                    </span>
                </a>
            @endforeach
        </div>
    </x-site.section>

    <x-site.section tone="paper">
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-4">
                <x-site.eyebrow>Our Guiding Principle</x-site.eyebrow>
                <x-site.heading as="h2" size="lg" class="mt-6">Faith. Skill. Strategy.</x-site.heading>
                <p class="measure mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                    These three principles define who we are and guide everything we do.
                </p>
                <p class="mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                    Together, they shape every program, partnership, and opportunity we create.
                </p>
            </div>
            <div class="grid gap-6 sm:grid-cols-3 lg:col-span-8">
                @foreach ($principles as $principle)
                    <x-site.panel interactive>
                        <span class="grid size-12 place-items-center rounded-xl bg-primary/8 text-primary">
                            <x-icon :name="$principle['icon']" class="size-6" />
                        </span>
                        <h3 class="mt-7 font-display text-3xl">{{ $principle['title'] }}</h3>
                        <p class="mt-3 text-[0.95rem] leading-relaxed text-muted-foreground">{{ $principle['body'] }}</p>
                    </x-site.panel>
                @endforeach
            </div>
        </div>
    </x-site.section>

    <x-site.section tone="surface">
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-6">
                <x-site.eyebrow>Who We Are</x-site.eyebrow>
                <x-site.heading as="h2" size="md" class="mt-6">Building a Legacy of Transformation</x-site.heading>
                <x-site.prose class="mt-7">
                    <p>
                        ME2 Foundation is a faith-inspired development foundation committed to unlocking human potential and
                        strengthening communities through practical, sustainable solutions.
                    </p>
                    <p>
                        Our work is centered on three interconnected pillars; Education, Entrepreneurship & Economic
                        Empowerment, and Church Communication & Digital Engagement. Together, these pillars create opportunities
                        for people to learn, innovate, lead, and contribute meaningfully to society.
                    </p>
                </x-site.prose>
                <div class="mt-8">
                    <a href="{{ route('who-we-are') }}" class="group inline-flex min-h-11 items-center gap-2 text-[0.95rem] font-medium text-primary">
                        Read our full story
                        <x-icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
                    </a>
                </div>
            </div>
            <div class="flex flex-col lg:col-span-6">
                <x-site.figure
                    :src="asset('images/community.jpg')"
                    alt="Volunteers and community members planning together around a table"
                    ratio="4/3"
                />
                <x-site.panel class="mt-6 h-auto bg-ink text-ink-foreground">
                    <p class="eyebrow text-accent">Our Purpose</p>
                    <p class="mt-5 font-display text-2xl leading-snug sm:text-3xl">
                        To build a legacy platform that empowers communities through education, entrepreneurship, and digital
                        faith engagement.
                    </p>
                </x-site.panel>
            </div>
        </div>
    </x-site.section>

    <section class="bg-primary text-primary-foreground">
        <x-site.container class="py-20 sm:py-24">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-center lg:gap-16">
                <div class="lg:col-span-5">
                    <p class="eyebrow text-accent">Our Mission</p>
                    <x-site.heading as="h2" size="lg" class="mt-6">Transforming Communities. Empowering Futures.</x-site.heading>
                </div>
                <p class="text-[1.0625rem] leading-[1.85] text-primary-foreground/90 lg:col-span-7 lg:text-lg">
                    We advance sustainable community transformation by expanding access to education, nurturing
                    entrepreneurship, strengthening church communication, and building strategic partnerships that create
                    opportunity, restore dignity, and inspire hope.
                </p>
            </div>
        </x-site.container>
    </section>

    <x-site.section tone="surface">
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <x-site.eyebrow>Our Impact Approach</x-site.eyebrow>
                <x-site.heading as="h2" size="md" class="mt-6">Creating Change That Lasts</x-site.heading>
            </div>
            <x-site.prose class="lg:col-span-7">
                <p>
                    Meaningful transformation does not happen through projects alone, it happens when people are equipped,
                    institutions are strengthened, and communities take ownership of their future.
                </p>
                <p>
                    Our approach combines education, entrepreneurship, church engagement, strategic partnerships, and
                    community participation to create solutions that are practical, sustainable, and locally driven.
                </p>
                <p>
                    By investing in people rather than dependency, we help communities build resilience, unlock opportunity,
                    and create lasting impact for generations to come.
                </p>
            </x-site.prose>
        </div>
        <dl class="mt-16 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($stats as $stat)
                <div>
                    <x-site.stat-card :value="$stat['value']" :label="$stat['label']" />
                </div>
            @endforeach
        </dl>
    </x-site.section>

    <x-site.section>
        <div class="grid gap-12 lg:grid-cols-12 lg:items-center lg:gap-16">
            <div class="lg:col-span-6">
                <x-site.figure
                    :src="asset('images/sponsorship.jpg')"
                    alt="A girl in school uniform holding her notebook beside her guardian"
                    ratio="4/3"
                />
            </div>
            <div class="lg:col-span-6">
                <x-site.eyebrow>Be Part of the Change</x-site.eyebrow>
                <p class="mt-4 text-[0.8rem] text-muted-foreground">
                    A programme within our
                    <a href="{{ route('pillars.education') }}" class="font-medium text-primary hover:underline">Education Pillar</a>
                </p>
                <x-site.heading as="h2" size="lg" class="mt-4">Child Sponsorship</x-site.heading>
                <p class="mt-5 font-display text-2xl italic text-secondary">Invest in a Child's Future</p>
                <x-site.prose class="mt-7">
                    <p>Every child deserves the opportunity to learn, grow, and dream beyond their circumstances.</p>
                    <p>
                        Sponsorship is more than meeting immediate needs, it is investing in a child's future and helping them
                        realize their God-given potential.
                    </p>
                </x-site.prose>
                <div class="mt-8 flex flex-wrap gap-4">
                    <x-site.action-link :href="route('sponsorship.children')" variant="accent">Sponsor a Child</x-site.action-link>
                    <x-site.action-link :href="route('sponsorship')" variant="outline">Programme overview</x-site.action-link>
                </div>
            </div>
        </div>
    </x-site.section>

    @if (($featuredChildren ?? collect())->isNotEmpty())
        <x-site.section tone="paper">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <x-site.eyebrow>Featured sponsorship opportunities</x-site.eyebrow>
                    <x-site.heading as="h2" size="md" class="mt-6">Meet approved learners awaiting a sponsor</x-site.heading>
                </div>
                <a href="{{ route('sponsorship.children') }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-medium text-primary hover:underline">
                    View all opportunities
                    <x-icon name="arrow-right" class="size-4" />
                </a>
            </div>
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($featuredChildren as $child)
                    <a href="{{ route('sponsorship.children.show', $child->public_slug) }}" class="group flex h-full flex-col overflow-hidden rounded-2xl border border-border bg-card shadow-soft transition hover:-translate-y-1 hover:border-primary/40 hover:shadow-lift">
                        <div class="relative aspect-[4/3] overflow-hidden">
                            <img src="{{ $child->display_photo }}" alt="{{ $child->photo_consent ? $child->full_name : 'Learner photo pending consent' }}" class="size-full object-cover" loading="lazy">
                        </div>
                        <div class="flex flex-1 flex-col p-6">
                            <h3 class="font-display text-2xl">{{ $child->first_name }}</h3>
                            <p class="mt-2 text-sm text-muted-foreground">{{ $child->grade ?: 'Learner' }} · {{ $child->location ?: 'Kenya' }}</p>
                            <p class="mt-4 line-clamp-3 text-sm leading-relaxed text-muted-foreground">{{ $child->sponsor_friendly_story }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </x-site.section>
    @endif

    <x-site.section tone="surface">
        <div class="max-w-3xl">
            <x-site.eyebrow>Success stories</x-site.eyebrow>
            <x-site.heading as="h2" size="md" class="mt-6">Hope, opportunity, and service in practice</x-site.heading>
        </div>
        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            @foreach ([
                ['title' => 'Learners walking with mentors', 'body' => 'Education support combines school placement, mentorship, and values formation so young people can navigate life with purpose.'],
                ['title' => 'Young job creators starting small', 'body' => 'Entrepreneurship coaching helps students shift from waiting for jobs to creating value with the resources around them.'],
                ['title' => 'Churches communicating with clarity', 'body' => 'Digital ministry support equips congregations to engage families and communities with excellence and integrity.'],
            ] as $story)
                <x-site.panel>
                    <h3 class="font-display text-2xl leading-snug">{{ $story['title'] }}</h3>
                    <p class="mt-4 text-[0.95rem] leading-relaxed text-muted-foreground">{{ $story['body'] }}</p>
                </x-site.panel>
            @endforeach
        </div>
    </x-site.section>

    <x-site.section>
        <div class="grid gap-12 lg:grid-cols-12 lg:items-center lg:gap-16">
            <div class="lg:col-span-6">
                <x-site.eyebrow>Church communication highlights</x-site.eyebrow>
                <x-site.heading as="h2" size="md" class="mt-6">Equipping churches for effective ministry in a digital world</x-site.heading>
                <p class="mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                    The Church remains one of the most influential institutions in shaping values, strengthening families, and transforming communities.
                </p>
                <div class="mt-8">
                    <x-site.action-link :href="route('pillars.church-communication')" variant="primary">Explore Church Communication</x-site.action-link>
                </div>
            </div>
            <div class="lg:col-span-6">
                <x-site.figure :src="asset('images/church.jpg')" alt="A church media team running a camera and livestream desk during a service" ratio="4/3" />
            </div>
        </div>
    </x-site.section>

    <x-site.section tone="surface">
        <div class="grid gap-10 lg:grid-cols-2">
            <x-site.panel class="overflow-hidden p-0" interactive>
                <img
                    src="{{ asset('images/volunteer.jpg') }}"
                    alt="Professional volunteers and young mentees working together outdoors"
                    width="1600"
                    height="1200"
                    loading="lazy"
                    class="aspect-[16/9] w-full object-cover"
                >
                <div class="flex flex-1 flex-col p-8">
                    <x-site.eyebrow>Volunteer With Us</x-site.eyebrow>
                    <x-site.heading as="h2" size="sm" class="mt-5">Your Skills Can Transform Lives</x-site.heading>
                    <p class="mt-5 flex-1 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                        Every profession has the power to create meaningful impact.
                    </p>
                    <div class="mt-7">
                        <x-site.action-link :href="route('volunteer')" variant="primary">Volunteer</x-site.action-link>
                    </div>
                </div>
            </x-site.panel>

            <x-site.panel class="overflow-hidden p-0" interactive>
                <img
                    src="{{ asset('images/partner.jpg') }}"
                    alt="Community leaders and corporate partners meeting around plans"
                    width="1600"
                    height="1200"
                    loading="lazy"
                    class="aspect-[16/9] w-full object-cover"
                >
                <div class="flex flex-1 flex-col p-8">
                    <x-site.eyebrow>Partner With Us</x-site.eyebrow>
                    <x-site.heading as="h2" size="sm" class="mt-5">Greater Impact Happens Together</x-site.heading>
                    <p class="mt-5 flex-1 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                        The most meaningful transformation is achieved through collaboration.
                    </p>
                    <div class="mt-7">
                        <x-site.action-link :href="route('partner')" variant="secondary">Partner</x-site.action-link>
                    </div>
                </div>
            </x-site.panel>
        </div>
    </x-site.section>

    <x-site.section>
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-6">
                <x-site.eyebrow>Give</x-site.eyebrow>
                <x-site.heading as="h2" size="lg" class="mt-6">Every Gift Creates Opportunity</x-site.heading>
                <x-site.prose class="mt-7">
                    <p>Giving is more than making a donation, it is investing in people, ideas, and sustainable change.</p>
                    <p>
                        Your generosity helps educate children, mentor entrepreneurs, strengthen churches, mobilize volunteers,
                        and support program that transform lives and build resilient communities.
                    </p>
                </x-site.prose>
                <div class="mt-8">
                    <x-site.action-link :href="route('give')" variant="accent">Donate</x-site.action-link>
                </div>
            </div>
            <div class="lg:col-span-6">
                <x-site.list-panel
                    title="Support"
                    :items="[
                        'Education',
                        'Child Sponsorship',
                        'Entrepreneurship & Economic Empowerment',
                        'Church Communication & Digital Engagement',
                        'Community Initiatives',
                        'General Foundation Fund',
                    ]"
                />
            </div>
        </div>
    </x-site.section>

    <section class="border-b border-border bg-surface">
        <x-site.container class="py-12 sm:py-14">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <x-site.eyebrow>Find your pathway</x-site.eyebrow>
                    <h2 class="mt-4 font-display text-3xl leading-tight sm:text-4xl">What are you looking for?</h2>
                </div>
                <a href="{{ route('pillars.index') }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-medium text-primary hover:underline">
                    See everything ME2 does
                    <x-icon name="arrow-right" class="size-4" />
                </a>
            </div>

            <ul class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3" role="list">
                @foreach ($needs as $need)
                    <li>
                        <a
                            href="{{ $need['to'] }}"
                            class="group flex h-full items-start gap-4 rounded-2xl border border-border bg-card p-5 shadow-soft transition-all duration-300 hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-lift focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        >
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-primary/8 text-primary">
                                <x-icon :name="$need['icon']" class="size-5" />
                            </span>
                            <span class="min-w-0">
                                <span class="block text-[0.95rem] font-medium leading-snug text-foreground">{{ $need['label'] }}</span>
                                <span class="mt-2 inline-flex items-center gap-1.5 text-[0.8rem] font-medium text-primary">
                                    {{ $need['action'] }}
                                    <x-icon name="arrow-right" class="size-3.5 transition-transform group-hover:translate-x-1" />
                                </span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </x-site.container>
    </section>

    <x-site.cta-band
        eyebrow="Your legacy begins here"
        title="Your legacy begins here"
        :primary-href="route('give')"
        primary-label="Give"
        :secondary-href="route('volunteer')"
        secondary-label="Volunteer"
    >
        <x-slot:body>
            <p>
                ME2 Foundation is more than an organization. It is a growing community of people committed to creating
                lasting change.
            </p>
            <p>
                Whether you choose to volunteer, mentor, sponsor a child, strengthen your church, partner with us, or
                invest in community transformation, your contribution becomes part of a larger story of hope, opportunity,
                and impact.
            </p>
            <p class="font-display text-xl italic text-accent sm:text-2xl">
                Together, we are transforming communities and empowering futures. Volunteer. Mentor. Partner. Give.
                Inspire Change.
            </p>
        </x-slot:body>
    </x-site.cta-band>

    <x-site.section tone="paper">
        <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
            <div class="lg:col-span-7">
                <x-site.eyebrow>Contact</x-site.eyebrow>
                <x-site.heading as="h2" size="md" class="mt-6">Talk with the ME2 team</x-site.heading>
                <p class="mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                    Nairobi, Kenya · info@me2foundation.org
                </p>
            </div>
            <div class="lg:col-span-5">
                <x-site.action-link :href="route('contact')" variant="primary">Contact ME2 Foundation</x-site.action-link>
            </div>
        </div>
    </x-site.section>
</x-layouts.site>
