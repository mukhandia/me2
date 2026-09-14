<x-layouts.site
    title="Sponsor {{ $child->first_name }} | ME2 Foundation"
    description="{{ \Illuminate\Support\Str::limit($child->sponsor_friendly_story, 140) }}"
>
    <x-site.page-hero
        eyebrow="Education Pillar · Child Sponsorship"
        :title="$child->first_name"
        :subtitle="$child->grade ? $child->grade.' · '.($child->location ?: 'Kenya') : ($child->location ?: 'Kenya')"
        :image="$child->display_photo"
        :image-alt="$child->photo_consent ? $child->full_name : 'Learner photo pending consent'"
    >
        <x-slot:intro>
            <p>{{ $child->sponsor_friendly_story }}</p>
        </x-slot:intro>
        <x-slot:actions>
            <x-site.action-link :href="route('sponsorship.children')" variant="outline">All opportunities</x-site.action-link>
        </x-slot:actions>
    </x-site.page-hero>

    @if (session('status'))
        <x-site.section>
            <x-ui.alert>{{ session('status') }}</x-ui.alert>
        </x-site.section>
    @endif

    <x-site.section>
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-7">
                <x-site.heading as="h2" size="md">About this learner</x-site.heading>
                <x-site.prose class="mt-6">
                    <p>{{ $child->sponsor_friendly_story }}</p>
                    <p>
                        Programme focus: {{ $child->programme }}.
                        @if ($child->school)
                            Currently connected with {{ $child->school }}.
                        @endif
                    </p>
                </x-site.prose>
                @unless ($child->photo_consent)
                    <p class="mt-6 rounded-2xl border border-border bg-surface px-5 py-4 text-sm text-muted-foreground">
                        Real photographs are published only when caregiver consent is on file. A placeholder image is shown until the ME2 team receives approved assets from the client.
                    </p>
                @endunless
            </div>

            <div class="lg:col-span-5">
                <x-site.panel>
                    @if ($available)
                        <x-site.heading as="h2" size="sm">Apply to sponsor</x-site.heading>
                        <p class="mt-3 text-sm text-muted-foreground">Submit an application. ME2 staff review capacity and activate the agreement.</p>
                        <form method="POST" action="{{ route('sponsorship.children.apply', $child->public_slug) }}" class="mt-6 space-y-4">
                            @csrf
                            @guest
                                <x-ui.input name="name" label="Full name" :value="old('name')" required />
                                <x-ui.input name="email" type="email" label="Email" :value="old('email')" required />
                                <x-ui.input name="organization" label="Organization (optional)" :value="old('organization')" />
                                <x-ui.input name="phone" label="Phone" :value="old('phone')" />
                                <x-ui.input name="country" label="Country" :value="old('country')" />
                            @else
                                @if (auth()->user()?->isSponsor())
                                    <p class="text-sm text-muted-foreground">Applying as {{ auth()->user()->name }}.</p>
                                @else
                                    <p class="text-sm text-muted-foreground">Sign in with a sponsor account, or log out to apply with sponsor details.</p>
                                @endif
                            @endguest
                            <x-ui.textarea name="message" label="Message to ME2" :value="old('message')" rows="4" />
                            <label class="inline-flex items-start gap-3 text-sm">
                                <input type="checkbox" name="agreement" value="1" class="mt-1" required>
                                <span>I understand sponsorship is a commitment reviewed by ME2 Foundation and that personal learner data remains protected.</span>
                            </label>
                            @error('agreement')
                                <p class="text-sm text-destructive">{{ $message }}</p>
                            @enderror
                            @error('child')
                                <p class="text-sm text-destructive">{{ $message }}</p>
                            @enderror
                            @error('sponsor')
                                <p class="text-sm text-destructive">{{ $message }}</p>
                            @enderror
                            <x-ui.button type="submit" variant="accent" class="w-full">Submit sponsorship application</x-ui.button>
                        </form>
                    @else
                        <x-site.heading as="h2" size="sm">Currently matched</x-site.heading>
                        <p class="mt-3 text-sm text-muted-foreground">This learner is no longer open for new sponsorship applications. Explore other opportunities.</p>
                        <div class="mt-6">
                            <x-ui.button href="{{ route('sponsorship.children') }}" variant="primary">Browse opportunities</x-ui.button>
                        </div>
                    @endif
                </x-site.panel>
            </div>
        </div>
    </x-site.section>
</x-layouts.site>
