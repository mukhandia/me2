@php
$journey = [
    ['label' => 'Mindset', 'icon' => 'brain', 'body' => 'Entrepreneurial thinking nurtured while young people are still in school.'],
    ['label' => 'Skills', 'icon' => 'wrench', 'body' => 'Practical, entrepreneurial and enterprise skills built step by step.'],
    ['label' => 'Idea', 'icon' => 'lightbulb', 'body' => 'Recognising abilities and identifying viable opportunities nearby.'],
    ['label' => 'Starting Small', 'icon' => 'rocket', 'body' => 'Beginning with what is available — no perfect conditions required.'],
    ['label' => 'Mentorship', 'icon' => 'users', 'body' => 'Mentors, professionals and networks walking with each young person.'],
    ['label' => 'Establishment', 'icon' => 'building-2', 'body' => 'Support through setting up and the earliest stages of trading.'],
    ['label' => 'Growth', 'icon' => 'trending-up', 'body' => 'Linkages to partners for appropriate resources or starter funding.'],
    ['label' => 'Sustainability', 'icon' => 'leaf', 'body' => 'Continued support towards greater independence and sustainability.'],
];
$ourRole = [
    ['label' => 'Identify potential, interests and practical skills.', 'icon' => 'search'],
    ['label' => 'Help young people identify viable opportunities.', 'icon' => 'compass'],
    ['label' => 'Build entrepreneurial and practical skills.', 'icon' => 'wrench'],
    ['label' => 'Connect them with mentors, professionals and relevant networks.', 'icon' => 'heart-handshake'],
    ['label' => 'Support them in developing and testing small ideas.', 'icon' => 'flask-conical'],
    ['label' => 'Walk alongside them through establishment and early growth.', 'icon' => 'building-2'],
    ['label' => 'Connect promising initiatives to partners who can provide appropriate resources or starter funding.', 'icon' => 'handshake'],
    ['label' => 'Continue supporting them towards greater independence and sustainability.', 'icon' => 'coins'],
];
@endphp

<x-layouts.site
    title="Entrepreneurship & Economic Empowerment — ME2 Foundation"
    description="Through the Start Small Initiative, ME2 Foundation cultivates a generation of job creators with mentorship, training, market linkages, and startup support."
>
    <div class="border-b border-border bg-background">
        <x-site.container class="py-4">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-2 text-[0.8rem] text-muted-foreground">
                    <li><a href="{{ route('home') }}" class="hover:text-primary">ME2 Foundation</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('pillars.index') }}" class="hover:text-primary">Our Pillars</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="font-medium text-foreground">Entrepreneurship &amp; Economic Empowerment</li>
                </ol>
            </nav>
        </x-site.container>
    </div>

    <x-site.page-hero
        eyebrow="Entrepreneurship & Economic Empowerment"
        title="Cultivating a Generation of Job Creators"
        :image="asset('images/entrepreneurship.jpg')"
        image-alt="A young entrepreneur reviewing her products with a business mentor"
    >
        <x-slot:intro>
            <p>
                Across Kenya and much of Africa, thousands of young people complete their education each
                year with aspirations for a brighter future. Yet many enter a labor market that cannot
                absorb the growing number of graduates. While formal education provides valuable
                knowledge, it often places greater emphasis on preparing learners for employment than on
                equipping them to create opportunities for themselves and others.
            </p>
        </x-slot:intro>
        <x-slot:actions>
            <x-site.action-link :href="route('give')" variant="secondary">Start Your Entrepreneurial Journey</x-site.action-link>
            <x-site.action-link :href="route('volunteer')" variant="outline">Build Your Future Through Entrepreneurship</x-site.action-link>
        </x-slot:actions>
    </x-site.page-hero>

    <x-site.section>
        <div class="max-w-3xl">
            <p class="eyebrow text-secondary">The Start Small Journey</p>
            <x-site.heading as="h2" size="md" class="mt-5">Mindset first, then one step at a time</x-site.heading>
            <p class="mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                Entrepreneurial thinking should be nurtured while young people are still in school, not after graduation. A
                young person does not need significant capital, fully equipped premises or a perfect business plan to take
                the first step — and we keep walking with them long after it.
            </p>
        </div>
        <ol class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4" role="list">
            @foreach ($journey as $i => $step)
                <li class="reveal relative flex h-full flex-col rounded-2xl border border-border bg-card p-6 shadow-soft transition-transform duration-300 hover:-translate-y-1">
                    <div class="flex items-center justify-between gap-3">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-secondary/10 text-secondary">
                            <x-icon :name="$step['icon']" class="size-5" />
                        </span>
                        <span class="font-display text-2xl text-accent">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <h3 class="mt-5 font-display text-2xl leading-snug">{{ $step['label'] }}</h3>
                    <p class="mt-3 text-[0.9rem] leading-relaxed text-muted-foreground">{{ $step['body'] }}</p>
                </li>
            @endforeach
        </ol>
    </x-site.section>

    <x-site.section tone="surface">
        <div class="max-w-3xl">
            <p class="eyebrow text-primary">Our Role</p>
            <x-site.heading as="h2" size="md" class="mt-5">We walk with young people — not a one-off training session</x-site.heading>
        </div>
        <ul class="mt-12 grid gap-5 sm:grid-cols-2" role="list">
            @foreach ($ourRole as $role)
                <li class="reveal flex h-full items-start gap-4 rounded-2xl border border-border bg-card p-6 shadow-soft transition-all duration-300 hover:-translate-y-1 hover:border-secondary/40 hover:shadow-lift">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <x-icon :name="$role['icon']" class="size-5" />
                    </span>
                    <p class="text-[0.95rem] leading-relaxed text-foreground">{{ $role['label'] }}</p>
                </li>
            @endforeach
        </ul>
        <div class="mt-12">
            <x-site.action-link :href="route('volunteer')" variant="secondary">
                Build Your Future Through Entrepreneurship
                <x-icon name="arrow-right" class="size-4" />
            </x-site.action-link>
        </div>
    </x-site.section>

    <x-site.section>
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-7">
                <x-site.prose>
                    <p>
                        ME2 Foundation believes entrepreneurship is more than a career choice.it is a
                        mindset. That mindset should be nurtured alongside formal education, enabling young
                        people to recognize opportunities, solve real-world challenges, and develop the
                        confidence to build sustainable livelihoods.
                    </p>
                    <p>
                        Through our
                        <strong class="font-medium text-foreground">Start Small Initiative</strong>, we
                        help students and young people shift their thinking from “
                        <em>Where will I find a job?</em>” to “<em>How can I create value?</em>” We encourage
                        them to identify their talents, utilize the resources already available around them,
                        and begin with what they have, rather than waiting for significant capital, perfect
                        facilities, or ideal circumstances.
                    </p>
                    <p>
                        Our approach is practical, progressive, and relationship-driven. We walk alongside
                        aspiring entrepreneurs from the earliest stages of idea development through business
                        planning, mentorship, skills development, market linkages, and enterprise growth. As
                        businesses mature, we continue providing guidance until they become sustainable and
                        capable of creating opportunities for others.
                    </p>
                    <p>
                        Recognizing that access to capital remains a challenge for many young entrepreneurs,
                        ME2 Foundation works with corporate partners, development organizations,
                        philanthropists, and individual supporters to mobilize seed funding and startup
                        support for promising ventures that demonstrate commitment, innovation, and growth
                        potential.
                    </p>
                    <p>
                        By investing in people before businesses, we are cultivating a generation of ethical
                        entrepreneurs who create employment, strengthen local economies, and contribute to
                        thriving communities.
                    </p>
                </x-site.prose>
            </div>
            <aside class="lg:col-span-5">
                <div class="sticky top-28 space-y-6">
                    <x-site.panel class="bg-ink text-ink-foreground">
                        <p class="eyebrow text-accent">Start Small Initiative</p>
                        <p class="mt-5 font-display text-2xl leading-snug sm:text-3xl">How can I create value?</p>
                    </x-site.panel>
                    <x-site.panel>
                        <p class="eyebrow text-primary">Our Approach</p>
                        <p class="mt-5 text-[0.95rem] leading-[1.8] text-muted-foreground">
                            Practical, progressive, and relationship-driven — from idea development to
                            enterprise growth.
                        </p>
                    </x-site.panel>
                </div>
            </aside>
        </div>
    </x-site.section>

    <x-site.section tone="surface">
        <div class="max-w-3xl">
            <p class="eyebrow text-secondary">How We Create Impact</p>
            <x-site.heading as="h2" size="md" class="mt-5">Practical pathways from idea to enterprise</x-site.heading>
        </div>
        <div class="mt-10 grid gap-8 lg:grid-cols-2">
            <x-site.list-panel
                title="Our Focus Areas"
                :items="[
                    'Entrepreneurial mindset development',
                    'Business ideation and innovation',
                    'Mentorship and business coaching',
                    'Practical entrepreneurship training',
                    'Financial literacy and enterprise management',
                    'Business incubation and growth support',
                    'Market access and networking opportunities',
                    'Startup funding through strategic partnerships',
                    'Ongoing mentorship until business sustainability',
                ]"
            />
            <x-site.list-panel
                title="Who Can Get Involved"
                :items="[
                    'Students',
                    'Young Entrepreneurs',
                    'Business Mentors',
                    'Trainers and Coaches',
                    'Investors',
                    'Corporate Partners',
                    'Financial Institutions',
                    'Professional Volunteers',
                    'Development Partners',
                ]"
            />
        </div>
        <div class="mt-12 flex flex-wrap items-center gap-4">
            <x-site.action-link :href="route('give')" variant="secondary">Start Your Entrepreneurial Journey</x-site.action-link>
            <span class="text-sm text-muted-foreground">or</span>
            <x-site.action-link :href="route('volunteer')" variant="outline">Build Your Future Through Entrepreneurship</x-site.action-link>
        </div>
    </x-site.section>

    <x-site.cta-band
        eyebrow="Inspire Change"
        title="Greater Impact Happens Together"
        :primary-href="route('partner')"
        primary-label="Partner"
        :secondary-href="route('pillars.index')"
        secondary-label="Our Pillars"
    >
        <x-slot:body>
            <p>The most meaningful transformation is achieved through collaboration.</p>
        </x-slot:body>
    </x-site.cta-band>
</x-layouts.site>
