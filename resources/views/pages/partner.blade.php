<x-layouts.site
    title="Partner With Us: Greater Impact Happens Together | ME2 Foundation"
    description="ME2 Foundation works alongside churches, businesses, educational institutions, development organizations, government agencies, foundations, and community leaders."
>
    <x-site.page-hero
        eyebrow="Partner With Us"
        title="Greater Impact Happens Together"
        :image="asset('images/partner.jpg')"
        image-alt="Community leaders and corporate partners meeting around plans"
    >
        <x-slot:intro>
            <p>The most meaningful transformation is achieved through collaboration.</p>
        </x-slot:intro>
        <x-slot:actions>
            <x-site.action-link :href="route('contact')" variant="secondary">
                <x-icon name="handshake" class="size-5" />
                Partner
            </x-site.action-link>
            <x-site.action-link :href="route('comic.partner')">
                {{ __('Partner with CoMiC') }}
            </x-site.action-link>
        </x-slot:actions>
    </x-site.page-hero>

    <x-site.section>
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-7">
                <x-site.prose>
                    <p>
                        ME2 Foundation works alongside churches, businesses, educational institutions,
                        development organizations, government agencies, foundations, and community leaders to
                        design solutions that create measurable and lasting impact.
                    </p>
                    <p>
                        Whether you contribute expertise, funding, technology, networks, or strategic
                        support, your partnership helps expand opportunities and strengthen communities.
                    </p>
                </x-site.prose>
                <div class="mt-9 flex flex-wrap items-center gap-4">
                    <x-site.action-link :href="route('contact')" variant="secondary">
                        <x-icon name="handshake" class="size-5" />
                        Partner
                    </x-site.action-link>
                    <x-site.action-link :href="route('comic.partner')">
                        {{ __('Apply to partner with CoMiC') }}
                    </x-site.action-link>
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-6 text-sm text-muted-foreground">
                        <x-icon name="building-2" class="size-5" />
                        Corporate &amp; Development Partners
                    </span>
                </div>
            </div>
            <div class="lg:col-span-5">
                <x-site.list-panel
                    title="Who We Work With"
                    :items="[
                        'Churches',
                        'Businesses',
                        'Educational Institutions',
                        'Development Organizations',
                        'Government Agencies',
                        'Foundations',
                        'Community Leaders',
                    ]"
                />
            </div>
        </div>
    </x-site.section>

    <x-site.cta-band
        eyebrow="Inspire Change"
        title="Your legacy begins here"
        :primary-href="route('give')"
        primary-label="Give"
        :secondary-href="route('volunteer')"
        secondary-label="Volunteer"
    >
        <x-slot:body>
            <p>
                ME2 Foundation is more than an organization. It is a growing community of people
                committed to creating lasting change.
            </p>
        </x-slot:body>
    </x-site.cta-band>
</x-layouts.site>
