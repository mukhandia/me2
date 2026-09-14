@php
$journeyStages = [
    ['stage' => 'Identification & Intake', 'icon' => 'users', 'steps' => ['Community scouting', 'Needs assessments', 'Child profiling', 'Intake approval']],
    ['stage' => 'Education Support Services', 'icon' => 'school', 'steps' => ['Enrollment and school placement', 'Provision of basic needs', 'Health and counselling support', 'Academic monitoring and termly evaluations']],
    ['stage' => 'Mentorship, Monitoring & Future Preparation', 'icon' => 'compass', 'steps' => ['Mentorship and coaching', 'Leadership development and life skills', 'Field monitoring visits and tracking key indicators', 'Career guidance and entrepreneurship exposure']],
];
$supportAreas = [
    ['label' => 'Educational sponsorship and scholarships', 'icon' => 'graduation-cap'],
    ['label' => 'Mentorship and coaching', 'icon' => 'heart-handshake'],
    ['label' => 'Leadership development', 'icon' => 'compass'],
    ['label' => 'Life skills and personal development', 'icon' => 'users'],
    ['label' => 'Digital literacy and emerging technologies', 'icon' => 'laptop'],
    ['label' => 'Career guidance and entrepreneurship exposure', 'icon' => 'briefcase'],
    ['label' => 'School partnerships', 'icon' => 'school'],
    ['label' => 'Parent and community engagement', 'icon' => 'hand-heart'],
    ['label' => 'Academic support initiatives', 'icon' => 'book-open'],
];
$audiences = ['Learners', 'Parents and Guardians', 'Schools and Educational Institutions', 'Teachers', 'Mentors', 'Education Professionals', 'Volunteers', 'Sponsors', 'Corporate Partners', 'Development Partners'];
@endphp

<x-layouts.site
    title="Education — Preparing Learners for Life, Leadership and Purpose"
    description="The ME2 Foundation Education Pillar combines academic support with mentorship, leadership development, life skills, digital literacy, values formation, and career guidance."
>
    <div class="border-b border-border bg-background">
        <x-site.container class="py-4">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-2 text-[0.8rem] text-muted-foreground">
                    <li><a href="{{ route('home') }}" class="hover:text-primary">ME2 Foundation</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('pillars.index') }}" class="hover:text-primary">Our Pillars</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="font-medium text-foreground">Education</li>
                </ol>
            </nav>
        </x-site.container>
    </div>

    <x-site.page-hero
        eyebrow="Education"
        title="Preparing Learners for Life, Leadership and Purpose"
        :image="asset('images/education.jpg')"
        image-alt="Students learning together with a teacher in a bright classroom"
    >
        <x-slot:intro>
            <p>
                Education should do more than prepare young people to pass examinations it should prepare them to navigate
                life, solve problems, create opportunities, and contribute meaningfully to society.
            </p>
        </x-slot:intro>
        <x-slot:actions>
            <x-site.action-link :href="route('give')" variant="primary">Invest in a learner’s future</x-site.action-link>
            <x-site.action-link :href="route('sponsorship')" variant="outline">Sponsor a Child</x-site.action-link>
        </x-slot:actions>
    </x-site.page-hero>

    <x-site.section>
        <div class="max-w-3xl">
            <p class="eyebrow text-primary">The Learner Support Journey</p>
            <x-site.heading as="h2" size="md" class="mt-5">We walk alongside every learner</x-site.heading>
            <p class="mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                Our support begins long before a school fee is paid and continues well beyond the classroom — from
                identifying learners in their communities to preparing them for life, leadership, purpose and future
                opportunity.
            </p>
        </div>
        <ol class="mt-12 grid gap-6 lg:grid-cols-3" role="list">
            @foreach ($journeyStages as $i => $stage)
                <li class="reveal relative flex h-full flex-col rounded-2xl border border-border bg-card p-7 shadow-soft transition-transform duration-300 hover:-translate-y-1">
                    <div class="flex items-center gap-4">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                            <x-icon :name="$stage['icon']" class="size-5" />
                        </span>
                        <span class="font-display text-3xl text-accent">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <h3 class="mt-5 font-display text-2xl leading-snug">{{ $stage['stage'] }}</h3>
                    <ul class="mt-5 space-y-3" role="list">
                        @foreach ($stage['steps'] as $step)
                            <li class="flex items-start gap-3 text-[0.95rem] leading-relaxed text-muted-foreground">
                                <span class="mt-2 size-1.5 shrink-0 rotate-45 bg-secondary" aria-hidden="true"></span>
                                <span class="min-w-0">{{ $step }}</span>
                            </li>
                        @endforeach
                    </ul>
                    @if ($i < count($journeyStages) - 1)
                        <x-icon name="arrow-right" class="absolute right-5 top-7 size-4 text-border" />
                    @endif
                </li>
            @endforeach
        </ol>
    </x-site.section>

    <x-site.section tone="surface">
        <div class="max-w-2xl">
            <p class="eyebrow text-secondary">How We Create Impact</p>
            <x-site.heading as="h2" size="md" class="mt-5">Holistic learner development</x-site.heading>
        </div>
        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($supportAreas as $area)
                <div class="reveal flex h-full items-start gap-4 rounded-2xl border border-border bg-card p-6 shadow-soft transition-all duration-300 hover:-translate-y-1 hover:border-primary/40 hover:shadow-lift">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <x-icon :name="$area['icon']" class="size-5" />
                    </span>
                    <p class="text-[0.95rem] leading-relaxed text-foreground">{{ $area['label'] }}</p>
                </div>
            @endforeach
        </div>
    </x-site.section>

    <x-site.section tone="surface">
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-7">
                <x-site.prose>
                    <p>
                        Across many communities, academic success is still viewed as the ultimate goal. Yet every year,
                        thousands of learners complete their education only to discover that qualifications alone do not
                        guarantee opportunity. Many leave school without the practical skills, confidence, mentorship, or
                        direction needed to thrive in an ever-changing world.
                    </p>
                    <p class="font-display text-2xl italic leading-snug text-foreground">
                        ME2 Foundation believes education must go beyond the classroom.
                    </p>
                    <p>
                        Our Education Pillar is designed to nurture well-rounded individuals by combining academic support with
                        mentorship, leadership development, life skills, digital literacy, values formation, and career and
                        entrepreneurship guidance. We help learners discover their strengths, develop practical competencies,
                        and build the confidence to pursue purposeful futures.
                    </p>
                    <p>
                        We believe every child carries unique gifts. Our responsibility is to help them discover those gifts,
                        develop them with excellence, and use them to create positive change within their families, communities,
                        and beyond.
                    </p>
                    <p>
                        Our vision is to raise a generation of ethical leaders, innovative thinkers, compassionate citizens, and
                        lifelong learners who are equipped to shape a better future.
                    </p>
                </x-site.prose>
            </div>
            <aside class="lg:col-span-5">
                <div class="sticky top-28 space-y-6">
                    <x-site.panel class="bg-ink text-ink-foreground">
                        <p class="eyebrow text-accent">Apex Scholars Program</p>
                        <p class="mt-5 font-display text-2xl leading-snug sm:text-3xl">
                            ME2 Foundation believes education must go beyond the classroom.
                        </p>
                    </x-site.panel>
                    <x-site.panel>
                        <p class="eyebrow text-primary">Our Vision</p>
                        <p class="mt-5 text-[0.95rem] leading-[1.8] text-muted-foreground">
                            A generation of ethical leaders, innovative thinkers, compassionate citizens, and lifelong learners.
                        </p>
                    </x-site.panel>
                </div>
            </aside>
        </div>
    </x-site.section>

    <x-site.section>
        <div class="overflow-hidden rounded-2xl border border-border bg-card shadow-lift">
            <div class="grid lg:grid-cols-2">
                <div class="p-8 sm:p-12">
                    <p class="flex flex-wrap items-center gap-2 text-[0.75rem] text-muted-foreground">
                        <span>ME2 Foundation</span>
                        <x-icon name="arrow-right" class="size-3" />
                        <span>Education Pillar</span>
                        <x-icon name="arrow-right" class="size-3" />
                        <span class="font-medium text-primary">Apex Scholars / Child Sponsorship Programme</span>
                    </p>
                    <x-site.heading as="h2" size="md" class="mt-6">A programme within Education</x-site.heading>
                    <p class="measure mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                        Through the <strong class="font-medium text-foreground">Apex Scholars Program</strong>, we identify
                        bright learners whose potential is limited by financial or social barriers and connect them with
                        opportunities that enable them to remain in school and flourish. But our commitment extends beyond
                        scholarships. We walk alongside learners through mentorship, personal development, exposure programs,
                        and continuous support that prepares them not only for examinations, but for life.
                    </p>
                    <div class="mt-9 flex flex-wrap gap-4">
                        <x-site.action-link :href="route('sponsorship')" variant="primary">Sponsor a Child</x-site.action-link>
                        <x-site.action-link :href="route('give')" variant="outline">Invest in a learner’s future</x-site.action-link>
                    </div>
                </div>
                <div class="min-h-64 lg:min-h-full">
                    <img
                        src="{{ asset('images/sponsorship.jpg') }}"
                        alt="A sponsored learner smiling with school books in hand"
                        width="1600"
                        height="1200"
                        loading="lazy"
                        class="size-full object-cover"
                    >
                </div>
            </div>
        </div>
    </x-site.section>

    <x-site.section tone="surface">
        <div class="max-w-2xl">
            <p class="eyebrow text-primary">Who Can Get Involved</p>
            <x-site.heading as="h2" size="md" class="mt-5">Find where you fit</x-site.heading>
        </div>
        <ul class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3" role="list">
            @foreach ($audiences as $item)
                <li class="reveal flex items-center gap-3 rounded-2xl border border-border bg-card px-6 py-5 text-[0.95rem] shadow-soft transition-colors duration-300 hover:border-secondary/50">
                    <span class="size-1.5 shrink-0 rotate-45 bg-secondary" aria-hidden="true"></span>
                    <span class="min-w-0">{{ $item }}</span>
                </li>
            @endforeach
        </ul>
        <div class="mt-12">
            <x-site.action-link :href="route('give')" variant="primary">Invest in a learner’s future</x-site.action-link>
        </div>
    </x-site.section>

    <x-site.cta-band
        eyebrow="Child Sponsorship"
        title="Invest in a Child's Future"
        :primary-href="route('sponsorship')"
        primary-label="Sponsor a Child"
        :secondary-href="route('pillars.index')"
        secondary-label="Our Pillars"
    >
        <x-slot:body>
            <p>Every child deserves the opportunity to learn, grow, and dream beyond their circumstances.</p>
        </x-slot:body>
    </x-site.cta-band>
</x-layouts.site>
