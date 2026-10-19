@php
    /** @var array<string, string> $channelLabels */
@endphp

<x-layouts.site
    title="Register Your Church | CoMiC — ME2 Foundation"
    description="Register your church with CoMiC to build a Church CoMiC Profile and begin your communication development journey."
>
    <x-site.page-hero eyebrow="CoMiC" title="Register Your Church">
        <x-slot:intro>
            <p>
                Share your church details, leadership contacts, and current communication tools.
                After registration we generate your Church CoMiC Profile.
            </p>
            <p class="mt-3 text-sm text-muted-foreground">
                Already registered?
                <a href="{{ route('login') }}" class="text-primary underline">Sign in</a>.
            </p>
        </x-slot:intro>
    </x-site.page-hero>

    <x-site.section>
        <div class="mx-auto max-w-3xl">
            <x-site.panel>
                @if (session('status'))
                    <div class="mb-6">
                        <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6">
                        <x-ui.alert variant="danger">
                            Please correct the highlighted fields and try again.
                        </x-ui.alert>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.church.store') }}" class="space-y-10">
                    @csrf

                    <section class="space-y-6">
                        <div>
                            <x-site.heading as="h2" size="sm">Church information</x-site.heading>
                            <p class="mt-2 text-sm text-muted-foreground">Basic identity and location for your CoMiC profile. Fields marked <span class="text-destructive">*</span> are required.</p>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <x-ui.input label="Church name" name="name" :value="old('name')" required maxlength="160" />
                            </div>
                            <x-ui.input label="Denomination / church family" name="denomination" :value="old('denomination')" required maxlength="120" />
                            <x-ui.input label="Country" name="country" :value="old('country', 'Kenya')" required maxlength="80" />
                            <x-ui.input label="County" name="county" :value="old('county')" required maxlength="80" />
                            <x-ui.input label="Region" name="region" :value="old('region')" required maxlength="80" />
                            <x-ui.input label="Town" name="town" :value="old('town')" required maxlength="80" />
                            <div class="sm:col-span-2">
                                <x-ui.input label="Physical location" name="location" :value="old('location')" required maxlength="255" hint="Street, landmark, or full physical address" />
                            </div>
                            <x-ui.input label="Website" name="website" type="url" :value="old('website')" maxlength="255" hint="Optional — not required" placeholder="https://" />
                            <x-ui.input label="Main email" name="email" type="email" :value="old('email')" required maxlength="255" autocomplete="email" hint="Used for your portal login" />
                            <x-ui.input label="Telephone" name="phone" :value="old('phone')" required maxlength="40" autocomplete="tel" />
                            <x-ui.input label="Number of congregations" name="congregations_count" type="number" :value="old('congregations_count')" required min="1" />
                            <x-ui.input label="Approximate membership" name="membership_approx" type="number" :value="old('membership_approx')" required min="1" />
                            <x-ui.input label="Main contact person" name="contact_person" :value="old('contact_person')" required maxlength="120" />
                        </div>
                    </section>

                    <section class="space-y-6 border-t border-border pt-10">
                        <div>
                            <x-site.heading as="h2" size="sm">Leadership information</x-site.heading>
                            <p class="mt-2 text-sm text-muted-foreground">Pastoral and communication leadership contacts.</p>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-ui.input label="Senior / lead pastor" name="senior_pastor" :value="old('senior_pastor')" required maxlength="120" />
                            <x-ui.input label="Pastor contact details" name="senior_pastor_contact" :value="old('senior_pastor_contact')" required maxlength="80" />
                            <x-ui.input label="Communication lead" name="communication_lead" :value="old('communication_lead')" required maxlength="120" />
                            <x-ui.input label="Communication lead contact" name="communication_lead_contact" :value="old('communication_lead_contact')" required maxlength="80" />
                            <x-ui.input label="Communication team size" name="communication_team_size" type="number" :value="old('communication_team_size')" required min="0" />
                        </div>
                    </section>

                    <section class="space-y-6 border-t border-border pt-10">
                        <div>
                            <x-site.heading as="h2" size="sm">Communication information</x-site.heading>
                            <p class="mt-2 text-sm text-muted-foreground">Tick what your church currently has in place.</p>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            @foreach ($channelLabels as $key => $label)
                                <label class="flex min-h-11 cursor-pointer items-center gap-3 rounded-xl border border-border bg-surface px-4 py-3 text-sm">
                                    <input
                                        type="checkbox"
                                        name="communication_channels[{{ $key }}]"
                                        value="1"
                                        class="size-4 rounded border-border text-primary focus:ring-ring/25"
                                        @checked((bool) old("communication_channels.{$key}"))
                                    >
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('communication_channels')
                            <p class="text-xs text-destructive" role="alert">{{ $message }}</p>
                        @enderror
                    </section>

                    <section class="space-y-6 border-t border-border pt-10">
                        <div>
                            <x-site.heading as="h2" size="sm">Portal account</x-site.heading>
                            <p class="mt-2 text-sm text-muted-foreground">Create a password for the church portal (email above is your login).</p>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-ui.input label="Password" name="password" type="password" required autocomplete="new-password" />
                            <x-ui.input label="Confirm password" name="password_confirmation" type="password" required autocomplete="new-password" />
                        </div>
                    </section>

                    <div class="border-t border-border pt-8">
                        <button type="submit" class="min-h-12 w-full rounded-full bg-primary px-6 text-sm font-medium text-primary-foreground transition-transform hover:-translate-y-0.5 sm:w-auto sm:px-10">
                            Register church
                        </button>
                    </div>
                </form>
            </x-site.panel>
        </div>
    </x-site.section>
</x-layouts.site>
