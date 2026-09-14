<x-layouts.site
    title="Who We Are — ME2 Foundation"
    description="ME2 Foundation is a faith-inspired development foundation committed to unlocking human potential and strengthening communities through practical, sustainable solutions."
>
    <x-site.page-hero
        eyebrow="Who We Are"
        title="Building a Legacy of Transformation"
        :image="asset('images/community.jpg')"
        image-alt="Volunteers and community members planning together around a table"
    >
        <x-slot:intro>
            <p>
                ME2 Foundation is a faith-inspired development foundation committed to unlocking human
                potential and strengthening communities through practical, sustainable solutions.
            </p>
        </x-slot:intro>
    </x-site.page-hero>

    <x-site.section>
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-7">
                <x-site.prose>
                    <p>
                        Our work is centered on three interconnected pillars; Education, Entrepreneurship &
                        Economic Empowerment, and Church Communication & Digital Engagement. Together, these
                        pillars create opportunities for people to learn, innovate, lead, and contribute
                        meaningfully to society.
                    </p>
                    <p>
                        Rather than delivering short-term interventions, we invest in people, institutions,
                        and strategic partnerships that create lasting transformation. We believe sustainable
                        change happens when communities are equipped with the knowledge, opportunities, and
                        confidence to shape their own future.
                    </p>
                </x-site.prose>
            </div>
            <div class="lg:col-span-5">
                <x-site.panel class="bg-ink text-ink-foreground">
                    <p class="eyebrow text-accent">Our Purpose</p>
                    <p class="mt-5 font-display text-2xl leading-snug sm:text-3xl">
                        To build a legacy platform that empowers communities through education,
                        entrepreneurship, and digital faith engagement.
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
                    We advance sustainable community transformation by expanding access to education,
                    nurturing entrepreneurship, strengthening church communication, and building strategic
                    partnerships that create opportunity, restore dignity, and inspire hope.
                </p>
            </div>
        </x-site.container>
    </section>

    <x-site.section tone="paper">
        <div class="grid gap-10 lg:grid-cols-12 lg:items-center lg:gap-16">
            <div class="lg:col-span-5">
                <x-site.eyebrow>Our Vision</x-site.eyebrow>
                <x-site.heading as="h2" size="lg" class="mt-6">A legacy platform for lasting change</x-site.heading>
            </div>
            <p class="text-[1.0625rem] leading-[1.85] text-muted-foreground lg:col-span-7 lg:text-lg">
                To build a legacy platform that empowers communities through education,
                entrepreneurship, and digital faith engagement.
            </p>
        </div>
    </x-site.section>

    <x-site.section tone="surface">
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
                @foreach ([
                    ['icon' => 'sparkles', 'title' => 'Faith', 'body' => 'inspires compassion, integrity, and purpose.'],
                    ['icon' => 'compass', 'title' => 'Skill', 'body' => 'equips people with knowledge, innovation, and practical solutions.'],
                    ['icon' => 'target', 'title' => 'Strategy', 'body' => 'transforms vision into measurable, sustainable impact.'],
                ] as $principle)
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

    <x-site.section>
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <x-site.eyebrow>Our Impact Approach</x-site.eyebrow>
                <x-site.heading as="h2" size="md" class="mt-6">Creating Change That Lasts</x-site.heading>
            </div>
            <x-site.prose class="lg:col-span-7">
                <p>
                    Meaningful transformation does not happen through projects alone, it happens when
                    people are equipped, institutions are strengthened, and communities take ownership of
                    their future.
                </p>
                <p>
                    Our approach combines education, entrepreneurship, church engagement, strategic
                    partnerships, and community participation to create solutions that are practical,
                    sustainable, and locally driven.
                </p>
                <p>
                    By investing in people rather than dependency, we help communities build resilience,
                    unlock opportunity, and create lasting impact for generations to come.
                </p>
            </x-site.prose>
        </div>
    </x-site.section>

    <x-site.cta-band
        eyebrow="Inspire Change"
        title="Your legacy begins here"
        :primary-href="route('give')"
        primary-label="Give"
        :secondary-href="route('pillars.index')"
        secondary-label="Our Pillars"
    >
        <x-slot:body>
            <p>
                ME2 Foundation is more than an organization. It is a growing community of people
                committed to creating lasting change.
            </p>
        </x-slot:body>
    </x-site.cta-band>
</x-layouts.site>
