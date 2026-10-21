@php
    /** @var \App\Models\Church $church */
    /** @var array<string, string> $channelLabels */
    /** @var array<string, bool> $channels */
@endphp

<x-layouts.dashboard
    :title="__('Edit CoMiC Profile | ME2 Foundation')"
    :description="__('Update your Church CoMiC Profile as your ministry and communication capacity grow.')"
    :role="__('Church')"
    :user-name="$user->name"
    :groups="$groups"
>
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <p class="eyebrow text-primary">{{ __('Church CoMiC Profile') }}</p>
            <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">{{ __('Edit profile') }}</h1>
            <p class="mt-2 text-sm text-muted-foreground">
                {{ __('Keep :name’s details current as your church grows and changes.', ['name' => $church->name]) }}
            </p>
        </div>
        <a href="{{ route('portal.church.profile') }}" class="inline-flex min-h-11 items-center rounded-full border border-border px-5 text-sm font-medium text-foreground transition-colors hover:bg-surface">
            {{ __('Cancel') }}
        </a>
    </div>

    @if ($errors->any())
        <x-ui.alert variant="danger">{{ __('Please correct the highlighted fields and try again.') }}</x-ui.alert>
    @endif

    <x-dashboard.card :title="__('Update church details')">
        <form method="POST" action="{{ route('portal.church.profile.update') }}" class="space-y-10">
            @csrf
            @method('PUT')

            <section class="space-y-6">
                <div>
                    <h3 class="font-display text-xl">{{ __('Church information') }}</h3>
                    <p class="mt-1 text-sm text-muted-foreground">{{ __('Fields marked') }} <span class="text-destructive">*</span> {{ __('are required.') }}</p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <x-ui.input :label="__('Church name')" name="name" :value="old('name', $church->name)" required maxlength="160" />
                    </div>
                    <x-ui.input :label="__('Denomination / church family')" name="denomination" :value="old('denomination', $church->denomination)" required maxlength="120" />
                    <x-ui.input :label="__('Country')" name="country" :value="old('country', $church->country)" required maxlength="80" />
                    <x-ui.input :label="__('County')" name="county" :value="old('county', $church->county)" required maxlength="80" />
                    <x-ui.input :label="__('Region')" name="region" :value="old('region', $church->region)" required maxlength="80" />
                    <x-ui.input :label="__('Town')" name="town" :value="old('town', $church->town)" required maxlength="80" />
                    <div class="sm:col-span-2">
                        <x-ui.input :label="__('Physical location')" name="location" :value="old('location', $church->location)" required maxlength="255" />
                    </div>
                    <x-ui.input :label="__('Website')" name="website" type="url" :value="old('website', $church->website)" maxlength="255" :hint="__('Optional — not required')" placeholder="https://" />
                    <x-ui.input :label="__('Main email')" name="email" type="email" :value="old('email', $church->email)" required maxlength="255" :hint="__('Also used for portal login')" />
                    <x-ui.input :label="__('Telephone')" name="phone" :value="old('phone', $church->phone)" required maxlength="40" />
                    <x-ui.input :label="__('Number of congregations')" name="congregations_count" type="number" :value="old('congregations_count', $church->congregations_count)" required min="1" />
                    <x-ui.input :label="__('Approximate membership')" name="membership_approx" type="number" :value="old('membership_approx', $church->membership_approx)" required min="1" />
                    <x-ui.input :label="__('Main contact person')" name="contact_person" :value="old('contact_person', $church->contact_person)" required maxlength="120" />
                </div>
            </section>

            <section class="space-y-6 border-t border-border pt-8">
                <h3 class="font-display text-xl">{{ __('Leadership information') }}</h3>
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-ui.input :label="__('Senior / lead pastor')" name="senior_pastor" :value="old('senior_pastor', $church->senior_pastor)" required maxlength="120" />
                    <x-ui.input :label="__('Pastor contact details')" name="senior_pastor_contact" :value="old('senior_pastor_contact', $church->senior_pastor_contact)" required maxlength="80" />
                    <x-ui.input :label="__('Communication lead')" name="communication_lead" :value="old('communication_lead', $church->communication_lead)" required maxlength="120" />
                    <x-ui.input :label="__('Communication lead contact')" name="communication_lead_contact" :value="old('communication_lead_contact', $church->communication_lead_contact)" required maxlength="80" />
                    <x-ui.input :label="__('Communication team size')" name="communication_team_size" type="number" :value="old('communication_team_size', $church->communication_team_size)" required min="0" />
                </div>
            </section>

            <section class="space-y-6 border-t border-border pt-8">
                <div>
                    <h3 class="font-display text-xl">{{ __('Communication information') }}</h3>
                    <p class="mt-1 text-sm text-muted-foreground">{{ __('Tick what your church currently has in place.') }}</p>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ($channelLabels as $key => $label)
                        <label class="flex min-h-11 cursor-pointer items-center gap-3 rounded-xl border border-border bg-surface px-4 py-3 text-sm">
                            <input
                                type="checkbox"
                                name="communication_channels[{{ $key }}]"
                                value="1"
                                class="size-4 rounded border-border text-primary focus:ring-ring/25"
                                @checked((bool) old("communication_channels.{$key}", $channels[$key] ?? false))
                            >
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </section>

            <div class="flex flex-wrap gap-3 border-t border-border pt-8">
                <button type="submit" class="min-h-11 rounded-full bg-primary px-6 text-sm font-medium text-primary-foreground transition-transform hover:-translate-y-0.5">
                    {{ __('Save changes') }}
                </button>
                <a href="{{ route('portal.church.profile') }}" class="inline-flex min-h-11 items-center rounded-full border border-border px-6 text-sm font-medium">
                    {{ __('Cancel') }}
                </a>
            </div>
        </form>
    </x-dashboard.card>
</x-layouts.dashboard>
