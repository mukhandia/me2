<x-layouts.site
    title="Church Communication & Digital Transformation | ME2 Foundation"
    description="ME2 Foundation partners with churches to strengthen communication systems, improve digital engagement, and build capacity to reach every generation."
>
    <x-site.page-hero
        eyebrow="Church Communication & Digital Transformation"
        title="Equipping Churches for Effective Ministry in a Digital World"
        :image="asset('images/church.jpg')"
        image-alt="A church media team running a camera and livestream desk during a service"
    >
        <x-slot:intro>
            <p>
                The Church remains one of the most influential institutions in shaping values,
                strengthening families, and transforming communities. Yet many churches face challenges
                in communicating effectively within an increasingly digital and interconnected world.
            </p>
        </x-slot:intro>
        <x-slot:actions>
            <x-site.action-link :href="route('contact')" variant="primary">Transform Your Church's Digital Ministry</x-site.action-link>
        </x-slot:actions>
    </x-site.page-hero>

    <x-site.section>
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-7">
                <x-site.prose>
                    <p class="font-display text-2xl italic leading-snug text-foreground">
                        ME2 Foundation exists to help churches bridge that gap.
                    </p>
                    <p>
                        Through our Church Communication & Digital Transformation Pillar, we partner with
                        churches to strengthen communication systems, improve digital engagement, and build
                        the capacity needed to reach every generation with clarity, excellence, and
                        relevance.
                    </p>
                    <p>
                        We believe communication is not merely an administrative function; it is a ministry.
                        When churches communicate well, they disciple more effectively, build stronger
                        communities, engage younger generations, and extend their impact far beyond the
                        church building.
                    </p>
                    <p>
                        Our support goes beyond technology. We work with churches to develop communication
                        strategies, strengthen branding and public engagement, improve media production,
                        establish effective digital platforms, and integrate emerging technologies including
                        Artificial Intelligence to enhance ministry while remaining faithful to the Gospel.
                    </p>
                    <p>
                        We also help churches design inclusive ministry programs that intentionally engage
                        children, youth, young adults, families, senior adults, and persons living with
                        disabilities, ensuring that no one is left behind.
                    </p>
                    <p>
                        Through communication assessments, consultancy, training, digital resource
                        development, media infrastructure planning, website development, livestream
                        solutions, AI-powered communication tools, and ongoing technical support, we help
                        churches become future-ready while remaining firmly rooted in biblical truth.
                    </p>
                    <p>
                        Beyond individual church support, ME2 Foundation is building a collaborative digital
                        ecosystem where churches can access practical resources, learn from one another,
                        share best practices, connect with communication professionals, and receive expert
                        guidance that strengthens ministry for years to come.
                    </p>
                    <p>
                        Our vision is to see churches across Africa communicating with excellence, embracing
                        innovation responsibly, and using technology to advance the Great Commission more
                        effectively.
                    </p>
                </x-site.prose>
            </div>
            <aside class="lg:col-span-5">
                <div class="sticky top-28 space-y-6">
                    <x-site.panel class="bg-ink text-ink-foreground">
                        <p class="eyebrow text-accent">Communication as Ministry</p>
                        <p class="mt-5 font-display text-2xl leading-snug sm:text-3xl">
                            ME2 Foundation exists to help churches bridge that gap.
                        </p>
                    </x-site.panel>
                    <x-site.panel>
                        <p class="eyebrow text-primary">Our Vision</p>
                        <p class="mt-5 text-[0.95rem] leading-[1.8] text-muted-foreground">
                            Churches across Africa communicating with excellence and embracing innovation
                            responsibly.
                        </p>
                    </x-site.panel>
                </div>
            </aside>
        </div>
    </x-site.section>

    <x-site.section tone="surface">
        <div class="max-w-3xl">
            <p class="eyebrow text-secondary">How We Create Impact</p>
            <x-site.heading as="h2" size="md" class="mt-5">Services that strengthen ministry communication</x-site.heading>
        </div>
        <div class="mt-10 grid gap-8 lg:grid-cols-2">
            <x-site.list-panel
                title="Services and Support Include"
                :columns="2"
                :items="[
                    'Church Communication Audits',
                    'Digital Transformation Strategy',
                    'Church Branding & Identity',
                    'Website Development & Digital Presence',
                    'Social Media Strategy & Content Planning',
                    'Livestream & Media Production Support',
                    'AI Tools for Ministry Communication',
                    'Communication & Media Training',
                    'Equipment Planning & Advisory',
                    'Ministry Program Design',
                    'Resource Development',
                    'Digital Accessibility Solutions',
                    'Ongoing Communication Consultancy',
                ]"
            />
            <x-site.list-panel
                title="Who Can Get Involved"
                :columns="2"
                :items="[
                    'Churches',
                    'Pastors and Church Leaders',
                    'Communication & Media Teams',
                    'Worship & Creative Teams',
                    'IT Professionals',
                    'Graphic Designers',
                    'Photographers & Videographers',
                    'Software Developers',
                    'Digital Strategists',
                    'Trainers',
                    'Volunteers',
                    'Technology Partners',
                ]"
            />
        </div>
        <div class="mt-12">
            <x-site.action-link :href="route('contact')" variant="primary">Transform Your Church's Digital Ministry</x-site.action-link>
        </div>
    </x-site.section>

    <x-site.cta-band
        eyebrow="Inspire Change"
        title="Your legacy begins here"
        :primary-href="route('give')"
        primary-label="Give"
        :secondary-href="route('volunteer')"
        secondary-label="Volunteer"
    />
</x-layouts.site>
