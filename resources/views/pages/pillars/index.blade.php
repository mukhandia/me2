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
        'programme' => ['to' => route('sponsorship'), 'label' => 'Child Sponsorship Programme'],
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
@endphp

<x-layouts.site
    title="Our Pillars of Transformation — ME2 Foundation"
    description="Education, Entrepreneurship & Economic Empowerment, and Church Communication & Digital Transformation — the three interconnected pillars of ME2 Foundation."
>
    <x-site.page-hero eyebrow="Our Pillars of Transformation" title="Three interconnected pillars">
        <x-slot:intro>
            <p>
                Our work is centered on three interconnected pillars; Education, Entrepreneurship &
                Economic Empowerment, and Church Communication & Digital Engagement. Together, these
                pillars create opportunities for people to learn, innovate, lead, and contribute
                meaningfully to society.
            </p>
        </x-slot:intro>
    </x-site.page-hero>

    <x-site.section>
        <div class="grid gap-10 lg:grid-cols-3">
            @foreach ($pillars as $pillar)
                <article class="flex h-full flex-col overflow-hidden rounded-2xl border border-border bg-card shadow-soft transition-all duration-300 hover:-translate-y-1 hover:shadow-lift">
                    <x-site.figure :src="$pillar['image']" :alt="$pillar['alt']" ratio="16/9" class="[&_div]:rounded-none [&_div]:shadow-none" />
                    <div class="flex flex-1 flex-col p-8">
                        <span class="grid size-11 place-items-center rounded-xl bg-accent text-accent-foreground">
                            <x-icon :name="$pillar['icon']" class="size-5" />
                        </span>
                        <p class="eyebrow mt-6 text-primary">{{ $pillar['eyebrow'] }}</p>
                        <x-site.heading as="h2" size="sm" class="mt-4">{{ $pillar['title'] }}</x-site.heading>
                        <p class="mt-5 flex-1 text-[0.95rem] leading-[1.8] text-muted-foreground">{{ $pillar['body'] }}</p>
                        @if (! empty($pillar['programme']))
                            <p class="mt-6 border-l-2 border-accent pl-4 text-[0.85rem] text-muted-foreground">
                                Delivered in part through the
                                <a href="{{ $pillar['programme']['to'] }}" class="font-medium text-primary hover:underline">{{ $pillar['programme']['label'] }}</a>
                            </p>
                        @endif
                        <div class="mt-7">
                            <x-site.action-link :href="$pillar['to']" variant="outline">
                                Read more
                                <x-icon name="arrow-right" class="size-4" />
                            </x-site.action-link>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </x-site.section>

    <x-site.cta-band
        eyebrow="Inspire Change"
        title="Together, we are transforming communities and empowering futures."
        :primary-href="route('give')"
        primary-label="Give"
        :secondary-href="route('volunteer')"
        secondary-label="Volunteer"
    />
</x-layouts.site>
