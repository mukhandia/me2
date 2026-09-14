<x-layouts.site
    title="Volunteer With Us — Your Skills Can Transform Lives | ME2 Foundation"
    description="Volunteers serve across all our pillars based on their skills, interests, and availability. Apply and discover where your skills can make the greatest difference."
>
    <x-site.page-hero
        eyebrow="Volunteer With Us"
        title="Your Skills Can Transform Lives"
        :image="asset('images/volunteer.jpg')"
        image-alt="Professional volunteers and young mentees working together outdoors"
    >
        <x-slot:intro>
            <p>Every profession has the power to create meaningful impact.</p>
        </x-slot:intro>
        <x-slot:actions>
            <x-site.action-link :href="route('contact')" variant="primary">
                <x-icon name="users" class="size-5" />
                Volunteer
            </x-site.action-link>
        </x-slot:actions>
    </x-site.page-hero>

    <x-site.section>
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-7">
                <x-site.prose>
                    <p>
                        Whether you are a teacher, accountant, software developer, counsellor, engineer,
                        lawyer, healthcare professional, photographer, marketer, entrepreneur, researcher, or
                        student, your knowledge and experience can help strengthen communities.
                    </p>
                    <p>
                        Volunteers serve across all our pillars based on their skills, interests, and
                        availability from mentoring young entrepreneurs and supporting education program to
                        strengthening church communication, organizing community initiatives, conducting
                        research, and providing professional expertise.
                    </p>
                    <p class="font-display text-2xl italic leading-snug text-foreground">
                        Apply and discover where your skills can make the greatest difference.
                    </p>
                </x-site.prose>
                <div class="mt-9">
                    <x-site.action-link :href="route('contact')" variant="primary">
                        <x-icon name="users" class="size-5" />
                        Volunteer
                    </x-site.action-link>
                </div>
            </div>
            <div class="lg:col-span-5">
                <x-site.list-panel
                    title="Where Volunteers Serve"
                    :items="[
                        'Education',
                        'Entrepreneurship & Economic Empowerment',
                        'Church Communication & Digital Engagement',
                        'Community Initiatives',
                    ]"
                />
            </div>
        </div>
    </x-site.section>

    <x-site.cta-band
        eyebrow="Inspire Change"
        title="Greater Impact Happens Together"
        :primary-href="route('partner')"
        primary-label="Partner"
        :secondary-href="route('give')"
        secondary-label="Give"
    >
        <x-slot:body>
            <p>The most meaningful transformation is achieved through collaboration.</p>
        </x-slot:body>
    </x-site.cta-band>
</x-layouts.site>
