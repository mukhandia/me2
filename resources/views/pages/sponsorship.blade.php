@php
$ways = ['Sponsor a Child', 'Support School Fees', 'Support Health & Wellbeing', 'Become a Mentor', 'Refer a Child'];
$stats = [
    ['value' => '—', 'label' => 'Children Supported'],
    ['value' => '—', 'label' => 'Active Sponsors'],
    ['value' => '—', 'label' => 'Partner Schools'],
    ['value' => '—', 'label' => 'Communities Reached'],
];
@endphp

<x-layouts.site
    title="Child Sponsorship — A Programme of the Education Pillar | ME2 Foundation"
    description="Our Child Sponsorship Program connects compassionate sponsors with children who need educational support, mentorship, and holistic care."
>
    <div class="border-b border-border bg-background">
        <x-site.container class="py-4">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-2 text-[0.8rem] text-muted-foreground">
                    <li><a href="{{ route('home') }}" class="hover:text-primary">ME2 Foundation</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('pillars.index') }}" class="hover:text-primary">Our Pillars</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('pillars.education') }}" class="hover:text-primary">Education</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="font-medium text-foreground">Child Sponsorship Programme</li>
                </ol>
            </nav>
        </x-site.container>
    </div>

    <x-site.page-hero
        eyebrow="A Programme within the Education Pillar"
        title="Child Sponsorship"
        subtitle="Invest in a Child's Future"
        :image="asset('images/sponsorship.jpg')"
        image-alt="A girl in school uniform holding her notebook beside her guardian"
    >
        <x-slot:intro>
            <p>Every child deserves the opportunity to learn, grow, and dream beyond their circumstances.</p>
        </x-slot:intro>
        <x-slot:actions>
            <x-site.action-link :href="route('give')" variant="accent">
                <x-icon name="heart-handshake" class="size-5" />
                Sponsor a Child
            </x-site.action-link>
            <x-site.action-link :href="route('pillars.education')" variant="outline">Back to the Education Pillar</x-site.action-link>
        </x-slot:actions>
    </x-site.page-hero>

    <x-site.section tone="surface">
        <x-site.panel>
            <p class="text-[0.8rem] uppercase tracking-[0.18em] text-muted-foreground">How this fits together</p>
            <ol class="mt-5 flex flex-wrap items-center gap-3 text-sm">
                <li class="rounded-full border border-border bg-surface px-4 py-2 font-medium">ME2 Foundation</li>
                <li aria-hidden="true" class="text-accent">→</li>
                <li class="rounded-full border border-border bg-surface px-4 py-2 font-medium">
                    <a href="{{ route('pillars.education') }}" class="hover:text-primary">Education Pillar</a>
                </li>
                <li aria-hidden="true" class="text-accent">→</li>
                <li class="rounded-full bg-primary px-4 py-2 font-medium text-primary-foreground">Child Sponsorship Programme</li>
            </ol>
            <p class="measure mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                Child Sponsorship is one of the ways ME2 Foundation delivers its Education Pillar — a
                pathway through which individuals and partners support vulnerable learners.
            </p>
        </x-site.panel>
    </x-site.section>

    <x-site.section>
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-7">
                <x-site.prose>
                    <p>
                        Our Child Sponsorship Program connects compassionate sponsors with children who need
                        educational support, mentorship, and holistic care. Through carefully managed
                        sponsorship, every child receives the encouragement, opportunities, and support
                        needed to thrive.
                    </p>
                    <p>
                        Sponsorship is more than meeting immediate needs, it is investing in a child's future
                        and helping them realize their God-given potential.
                    </p>
                </x-site.prose>
            </div>
            <div class="lg:col-span-5">
                <x-site.panel>
                    <x-site.heading as="h2" size="sm">Ways to Get Involved</x-site.heading>
                    <span class="mt-4 block h-px w-12 bg-accent" aria-hidden="true"></span>
                    <ul class="mt-6 space-y-3" role="list">
                        @foreach ($ways as $way)
                            <li class="flex min-h-11 items-center gap-3 rounded-xl border border-border bg-surface px-5 py-3 text-[0.95rem] font-medium">
                                <x-icon name="heart-handshake" class="size-5 shrink-0 text-secondary" />
                                <span class="min-w-0">{{ $way }}</span>
                            </li>
                        @endforeach
                    </ul>
                </x-site.panel>
            </div>
        </div>
        <dl class="mt-16 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($stats as $stat)
                <div><x-site.stat-card :value="$stat['value']" :label="$stat['label']" /></div>
            @endforeach
        </dl>
    </x-site.section>

    <x-site.section tone="surface">
        <div class="grid gap-12 lg:grid-cols-12 lg:items-center lg:gap-16">
            <div class="lg:col-span-6">
                <x-site.figure :src="asset('images/sponsorship.jpg')" alt="A sponsored learner with her guardian outside school" ratio="4/3" />
            </div>
            <div class="lg:col-span-6">
                <x-site.heading as="h2" size="md">The Sponsor Experience</x-site.heading>
                <p class="measure mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                    Sponsors receive regular updates on their child's journey — profile, progress
                    timeline, academic reports, health updates, documents, and communication history.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <x-site.action-link :href="route('sponsorship.children')" variant="accent">Browse opportunities</x-site.action-link>
                    <x-site.action-link :href="route('contact')" variant="outline">Talk to our team</x-site.action-link>
                </div>
            </div>
        </div>
    </x-site.section>

    @if (($opportunities ?? collect())->isNotEmpty())
        <x-site.section>
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <x-site.eyebrow>Approved matching pool</x-site.eyebrow>
                    <x-site.heading as="h2" size="md" class="mt-6">Featured sponsorship opportunities</x-site.heading>
                </div>
                <a href="{{ route('sponsorship.children') }}" class="text-sm font-medium text-primary hover:underline">View all</a>
            </div>
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($opportunities as $child)
                    <a href="{{ route('sponsorship.children.show', $child->public_slug) }}" class="group flex h-full flex-col rounded-2xl border border-border bg-card p-6 shadow-soft transition hover:-translate-y-1 hover:border-primary/40">
                        <img src="{{ $child->display_photo }}" alt="{{ $child->photo_consent ? $child->full_name : 'Learner photo pending consent' }}" class="aspect-[4/3] w-full rounded-xl object-cover" loading="lazy">
                        <h3 class="mt-5 font-display text-2xl">{{ $child->first_name }}</h3>
                        <p class="mt-2 text-sm text-muted-foreground">{{ $child->grade ?: 'Learner' }} · {{ $child->location ?: 'Kenya' }}</p>
                        <p class="mt-3 line-clamp-3 text-sm text-muted-foreground">{{ $child->sponsor_friendly_story }}</p>
                    </a>
                @endforeach
            </div>
        </x-site.section>
    @endif

    <x-site.cta-band
        eyebrow="Inspire Change"
        title="Invest in a Child's Future"
        :primary-href="route('sponsorship.children')"
        primary-label="Sponsor a Child"
        :secondary-href="route('contact')"
        secondary-label="Contact"
    >
        <x-slot:body>
            <p>Every child deserves the opportunity to learn, grow, and dream beyond their circumstances.</p>
        </x-slot:body>
    </x-site.cta-band>
</x-layouts.site>
