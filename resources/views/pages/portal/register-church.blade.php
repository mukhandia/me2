@php
    /** @var array<string, string> $channelLabels */
@endphp

<x-layouts.site
    :title="__('Register Your Church | CoMiC — ME2 Foundation')"
    :description="__('Register your church with CoMiC to build a Church CoMiC Profile and begin your communication development journey.')"
>
    <x-site.page-hero :eyebrow="__('CoMiC')" :title="__('Register Your Church')">
        <x-slot:intro>
            <p>
                {{ __('Share your church details, leadership contacts, and current communication tools. After registration we generate your Church CoMiC Profile.') }}
            </p>
            <p class="mt-3 text-sm text-muted-foreground">
                {{ __('Already registered?') }}
                <a href="{{ route('login') }}" class="text-primary underline">{{ __('Sign in') }}</a>.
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
                            {{ __('Please correct the highlighted fields and try again.') }}
                        </x-ui.alert>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.church.store') }}" class="space-y-10">
                    @csrf

                    <section class="space-y-6">
                        <div>
                            <x-site.heading as="h2" size="sm">{{ __('Church information') }}</x-site.heading>
                            <p class="mt-2 text-sm text-muted-foreground">{{ __('Basic identity and location for your CoMiC profile. Fields marked * are required.') }}</p>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <x-ui.input :label="__('Church name')" name="name" :value="old('name')" required maxlength="160" :placeholder="__('e.g. Grace Community Church')" />
                            </div>
                            @if ($countries->isNotEmpty())
                                <p class="text-sm text-muted-foreground sm:col-span-2">{{ __('Choose the country, region, and county from the geography list.') }}</p>
                            @endif
                            <x-geography.dependent-selects
                                :countries="$countries"
                                :regions="$regions"
                                :counties="$counties"
                                :denominations="$denominations"
                                county-required
                            />
                            <x-ui.input :label="__('Town')" name="town" :value="old('town')" required maxlength="80" :placeholder="__('e.g. Nairobi')" />
                            <div class="sm:col-span-2">
                                <x-ui.input :label="__('Physical location')" name="location" :value="old('location')" required maxlength="255" :hint="__('Street, landmark, or full physical address')" :placeholder="__('e.g. Ngong Road, near Prestige Plaza')" />
                            </div>
                            <x-ui.input :label="__('Website')" name="website" type="url" :value="old('website')" maxlength="255" :hint="__('Optional — not required')" placeholder="{{ __('https://') }}" />
                            <x-ui.input :label="__('Main email')" name="email" type="email" :value="old('email')" required maxlength="255" autocomplete="email" :hint="__('Used for your portal login')" :placeholder="__('e.g. info@yourchurch.org')" />
                            <x-ui.input :label="__('Telephone')" name="phone" :value="old('phone')" required maxlength="40" autocomplete="tel" :placeholder="__('e.g. +254 712 345 678')" />
                            <x-ui.input :label="__('Number of congregations')" name="congregations_count" type="number" :value="old('congregations_count')" required min="1" :placeholder="__('e.g. 1')" />
                            <x-ui.input :label="__('Approximate membership')" name="membership_approx" type="number" :value="old('membership_approx')" required min="1" :placeholder="__('e.g. 250')" />
                            <x-ui.input :label="__('Main contact person')" name="contact_person" :value="old('contact_person')" required maxlength="120" autocomplete="name" :placeholder="__('e.g. Jane Mwangi')" />
                        </div>
                    </section>

                    <section class="space-y-6 border-t border-border pt-10">
                        <div>
                            <x-site.heading as="h2" size="sm">{{ __('Leadership information') }}</x-site.heading>
                            <p class="mt-2 text-sm text-muted-foreground">{{ __('Pastoral and communication leadership contacts.') }}</p>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-ui.input :label="__('Senior / lead pastor')" name="senior_pastor" :value="old('senior_pastor')" required maxlength="120" :placeholder="__('e.g. Rev. Samuel Otieno')" />
                            <x-ui.input :label="__('Pastor contact details')" name="senior_pastor_contact" :value="old('senior_pastor_contact')" required maxlength="80" :placeholder="__('e.g. +254 712 345 678')" />
                            <x-ui.input :label="__('Communication lead')" name="communication_lead" :value="old('communication_lead')" required maxlength="120" :placeholder="__('e.g. Mercy Wanjiru')" />
                            <x-ui.input :label="__('Communication lead contact')" name="communication_lead_contact" :value="old('communication_lead_contact')" required maxlength="80" :placeholder="__('e.g. +254 723 456 789')" />
                            <x-ui.input :label="__('Communication team size')" name="communication_team_size" type="number" :value="old('communication_team_size')" required min="0" :placeholder="__('e.g. 4')" />
                        </div>
                    </section>

                    <section class="space-y-6 border-t border-border pt-10">
                        <div>
                            <x-site.heading as="h2" size="sm">{{ __('Communication information') }}</x-site.heading>
                            <p class="mt-2 text-sm text-muted-foreground">{{ __('Tick what your church currently has in place.') }}</p>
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
                                    <span>{{ __($label) }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('communication_channels')
                            <p class="text-xs text-destructive" role="alert">{{ $message }}</p>
                        @enderror
                    </section>

                    <section class="space-y-6 border-t border-border pt-10">
                        <div>
                            <x-site.heading as="h2" size="sm">{{ __('Portal account') }}</x-site.heading>
                            <p class="mt-2 text-sm text-muted-foreground">{{ __('Create a password for the church portal (email above is your login).') }}</p>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-ui.input :label="__('Password')" name="password" type="password" required autocomplete="new-password" :placeholder="__('Create a strong password')" />
                            <x-ui.input :label="__('Confirm password')" name="password_confirmation" type="password" required autocomplete="new-password" :placeholder="__('Re-enter your password')" />
                        </div>
                    </section>

                    <x-security.consent-fields />

                    <div class="border-t border-border pt-8">
                        <button type="submit" class="min-h-12 w-full rounded-full bg-primary px-6 text-sm font-medium text-primary-foreground transition-transform hover:-translate-y-0.5 sm:w-auto sm:px-10">
                            {{ __('Register church') }}
                        </button>
                    </div>
                </form>
            </x-site.panel>
        </div>
    </x-site.section>
</x-layouts.site>
