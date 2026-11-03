<x-layouts.site
    :title="__('Join the CoMiC Network').' | ME2 Foundation'"
    :description="__('Apply to join the CoMiC network as a trainer, mentor, or communication specialist.')"
    robots="noindex"
>
    <div class="mx-auto w-full max-w-2xl px-4 py-12 sm:px-6 sm:py-16">
        <h1 class="font-display text-4xl text-foreground">{{ __('Join the CoMiC Network') }}</h1>
        <p class="mt-3 text-sm leading-relaxed text-muted-foreground">
            {{ __('Tell us your profession, expertise, and where you can support churches. A CoMiC administrator reviews every application before an expert profile becomes active.') }}
        </p>

        @if (session('status'))
            <p class="mt-6 rounded-2xl bg-secondary/12 px-4 py-3 text-sm text-secondary">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('comic.join.store') }}" class="mt-8 space-y-5">
            @csrf
            <x-ui.input :label="__('Your name')" name="name" :value="old('name')" required autocomplete="name" />
            <x-ui.input :label="__('Email')" name="email" type="email" :value="old('email')" required autocomplete="email" />
            <x-ui.select :label="__('Profession')" name="profession" required>
                <option value="">{{ __('Select a profession') }}</option>
                @foreach ($professions as $profession)
                    <option value="{{ $profession->value }}" @selected(old('profession') === $profession->value)>{{ $profession->label() }}</option>
                @endforeach
            </x-ui.select>
            <x-ui.textarea :label="__('Expertise')" name="expertise" required>{{ old('expertise') }}</x-ui.textarea>
            <x-ui.textarea :label="__('Experience')" name="experience" required>{{ old('experience') }}</x-ui.textarea>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-geography.dependent-selects
                    :countries="$countries"
                    :regions="$regions"
                    :counties="$counties"
                    :include-denomination="false"
                />
            </div>

            <x-ui.select :label="__('Availability')" name="availability" required>
                <option value="">{{ __('Select availability') }}</option>
                @foreach ($availability as $value => $label)
                    <option value="{{ $value }}" @selected(old('availability') === $value)>{{ __($label) }}</option>
                @endforeach
            </x-ui.select>

            <fieldset class="space-y-3">
                <legend class="text-sm font-medium text-foreground">{{ __('Areas you can support') }}</legend>
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach ($supportAreas as $value => $label)
                        <label class="flex min-h-11 items-center gap-3 rounded-xl border border-border px-3 text-sm">
                            <input type="checkbox" name="support_areas[]" value="{{ $value }}" @checked(in_array($value, old('support_areas', []), true))>
                            <span>{{ __($label) }}</span>
                        </label>
                    @endforeach
                </div>
                @error('support_areas')
                    <p class="text-xs text-destructive" role="alert">{{ $message }}</p>
                @enderror
            </fieldset>

            <x-ui.input :label="__('Church or organisation')" name="church_name" :value="old('church_name')" />
            <x-ui.textarea :label="__('Anything else we should know?')" name="message">{{ old('message') }}</x-ui.textarea>
            <x-security.consent-fields />
            <x-ui.button type="submit">{{ __('Submit application') }}</x-ui.button>
        </form>
    </div>
</x-layouts.site>
