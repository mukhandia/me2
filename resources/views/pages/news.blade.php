@php
$categories = [
    ['label' => 'Education', 'image' => asset('images/education.jpg'), 'alt' => 'Learners in a classroom'],
    ['label' => 'Community Initiatives', 'image' => asset('images/community.jpg'), 'alt' => 'Community members planning'],
    ['label' => 'Church Communication', 'image' => asset('images/church.jpg'), 'alt' => 'Church media team at work'],
];
$resources = ['Organizational Profile', 'Brand Guidelines', 'Logos', 'Photography', 'Videos', 'Downloads'];
@endphp

<x-layouts.site
    title="News & Media — ME2 Foundation"
    description="Stories, updates, and media resources from ME2 Foundation across education, entrepreneurship, and church communication."
>
    <x-site.page-hero eyebrow="News & Media" title="Stories of hope, opportunity, and impact">
        <x-slot:intro>
            <p>
                This is where ME2 Foundation stories, programme updates, and media resources will be
                published as they are released.
            </p>
        </x-slot:intro>
    </x-site.page-hero>

    <x-site.section>
        <div class="grid gap-10 lg:grid-cols-3">
            @foreach ($categories as $category)
                <article class="flex h-full flex-col overflow-hidden rounded-2xl border border-border bg-card shadow-soft transition-all duration-300 hover:-translate-y-1 hover:shadow-lift">
                    <img src="{{ $category['image'] }}" alt="{{ $category['alt'] }}" width="1600" height="1200" loading="lazy" class="aspect-[16/9] w-full object-cover">
                    <div class="flex flex-1 flex-col p-8">
                        <p class="eyebrow text-primary">{{ $category['label'] }}</p>
                        <x-site.heading as="h2" size="sm" class="mt-4">Coming soon</x-site.heading>
                        <p class="mt-4 flex-1 text-[0.95rem] leading-relaxed text-muted-foreground">
                            Updates from this pillar will appear here.
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </x-site.section>

    <x-site.section tone="surface">
        <div class="grid gap-10 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <x-site.heading as="h2" size="md">Media & Resource Centre</x-site.heading>
                <p class="measure mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                    A single place for partners, media, and churches to access approved ME2 Foundation
                    materials.
                </p>
            </div>
            <div class="lg:col-span-7">
                <x-site.panel>
                    <ul class="grid gap-3 sm:grid-cols-2" role="list">
                        @foreach ($resources as $resource)
                            <li class="flex min-h-12 items-center rounded-xl border border-border bg-surface px-5 text-[0.95rem] text-muted-foreground">
                                {{ $resource }}
                            </li>
                        @endforeach
                    </ul>
                </x-site.panel>
            </div>
        </div>
    </x-site.section>

    <x-site.cta-band
        eyebrow="Inspire Change"
        title="Your legacy begins here"
        :primary-href="route('give')"
        primary-label="Give"
        :secondary-href="route('contact')"
        secondary-label="Contact"
    />
</x-layouts.site>
