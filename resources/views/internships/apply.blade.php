<x-layouts.site
    :title="__('CoMiC Internships').' | ME2 Foundation'"
    :description="__('Apply for a CoMiC internship in church communications, media, and digital ministry.')"
>
    <div class="mx-auto w-full max-w-2xl px-4 py-12 sm:px-6 sm:py-16">
        <h1 class="font-display text-4xl text-foreground">{{ __('CoMiC Internships') }}</h1>
        <p class="mt-3 text-sm leading-relaxed text-muted-foreground">
            {{ __('Apply to gain practical experience strengthening church communication. Tell us about your background, availability, and what you hope to learn.') }}
        </p>

        @if (session('status'))
            <p class="mt-6 rounded-2xl bg-secondary/12 px-4 py-3 text-sm text-secondary">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('comic.internships.store') }}" class="mt-8 space-y-8">
            @csrf

            <section class="space-y-5">
                <h2 class="font-display text-2xl text-foreground">{{ __('Personal details') }}</h2>
                <x-ui.input :label="__('Full name')" name="full_name" :value="old('full_name')" required />
                <x-ui.input :label="__('Email')" name="email" type="email" :value="old('email')" required />
                <x-ui.input :label="__('Phone')" name="phone" :value="old('phone')" />
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-ui.input :label="__('City')" name="city" :value="old('city')" />
                    <x-ui.input :label="__('Country')" name="country" :value="old('country')" />
                </div>
            </section>

            <section class="space-y-5">
                <h2 class="font-display text-2xl text-foreground">{{ __('Education') }}</h2>
                <x-ui.select :label="__('Current education status')" name="education_status" required>
                    <option value="">{{ __('Select your status') }}</option>
                    @foreach ($educationStatuses as $status)
                        <option value="{{ $status->value }}" @selected(old('education_status') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input :label="__('School, college, or university')" name="institution" :value="old('institution')" />
                <x-ui.input :label="__('Field of study')" name="field_of_study" :value="old('field_of_study')" />
            </section>

            <section class="space-y-5">
                <h2 class="font-display text-2xl text-foreground">{{ __('Internship preferences') }}</h2>
                <x-ui.select :label="__('Area of interest')" name="area_of_interest" required>
                    <option value="">{{ __('Select an area') }}</option>
                    @foreach ($tracks as $track)
                        <option value="{{ $track->value }}" @selected(old('area_of_interest') === $track->value)>{{ $track->label() }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select :label="__('Availability')" name="availability" required>
                    <option value="">{{ __('Select availability') }}</option>
                    @foreach ($availability as $option)
                        <option value="{{ $option->value }}" @selected(old('availability') === $option->value)>{{ $option->label() }}</option>
                    @endforeach
                </x-ui.select>
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-ui.input :label="__('Preferred start')" name="preferred_start" :value="old('preferred_start')" :placeholder="__('e.g. June 2026')" />
                    <x-ui.input :label="__('Hours per week')" name="hours_per_week" type="number" :value="old('hours_per_week')" min="1" max="40" />
                </div>
                <x-ui.input :label="__('Church affiliation (optional)')" name="church_affiliation" :value="old('church_affiliation')" />
            </section>

            <section class="space-y-5">
                <h2 class="font-display text-2xl text-foreground">{{ __('Your application') }}</h2>
                <x-ui.textarea :label="__('Why do you want a CoMiC internship?')" name="motivation" required rows="5">{{ old('motivation') }}</x-ui.textarea>
                <x-ui.textarea :label="__('What skills or experience would you bring?')" name="skills_experience" required rows="5">{{ old('skills_experience') }}</x-ui.textarea>
                <x-ui.textarea :label="__('What do you hope to learn spiritually and professionally?')" name="learning_goals" required rows="5">{{ old('learning_goals') }}</x-ui.textarea>
            </section>

            <section class="space-y-5">
                <h2 class="font-display text-2xl text-foreground">{{ __('Reference (optional)') }}</h2>
                <p class="text-sm text-muted-foreground">{{ __('A pastor, lecturer, employer, or mentor who can speak to your character and readiness.') }}</p>
                <x-ui.input :label="__('Reference name')" name="reference_name" :value="old('reference_name')" />
                <x-ui.input :label="__('Reference email')" name="reference_email" type="email" :value="old('reference_email')" />
                <x-ui.input :label="__('Relationship to you')" name="reference_relationship" :value="old('reference_relationship')" />
            </section>

            <label class="flex items-start gap-3 text-sm text-foreground">
                <input
                    type="checkbox"
                    name="consent"
                    value="1"
                    class="mt-1 size-4 rounded border-input text-primary focus-visible:ring-ring"
                    @checked(old('consent'))
                    required
                >
                <span>{{ __('I confirm that the information I have provided is accurate and I consent to ME2 Foundation contacting me about this internship application.') }}</span>
            </label>
            @error('consent')
                <p class="text-sm text-destructive">{{ $message }}</p>
            @enderror

            <x-ui.button type="submit">{{ __('Submit internship application') }}</x-ui.button>
        </form>
    </div>
</x-layouts.site>
