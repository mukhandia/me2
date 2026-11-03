<x-layouts.dashboard
    :title="($study->exists ? __('Edit case study') : __('New case study')).' | ME2 Foundation'"
    :description="__('Case study fields and consent.')"
    :role="__('CoMiC')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header :title="$study->exists ? __('Edit case study') : __('New case study')" />

    <form method="POST" action="{{ $study->exists ? route('comic.case-studies.update', $study) : route('comic.case-studies.store') }}" class="mx-auto max-w-3xl space-y-5">
        @csrf
        @if ($study->exists)
            @method('PUT')
        @endif

        <x-ui.input :label="__('Title')" name="title" :value="old('title', $study->title)" required />
        <x-ui.select :label="__('Linked church')" name="church_id">
            <option value="">{{ __('No linked church') }}</option>
            @foreach ($churches as $church)
                <option value="{{ $church->id }}" @selected((string) old('church_id', $study->church_id) === (string) $church->id)>{{ $church->name }}</option>
            @endforeach
        </x-ui.select>
        <x-ui.textarea :label="__('Church profile')" name="church_profile" required>{{ old('church_profile', $study->church_profile) }}</x-ui.textarea>
        <x-ui.textarea :label="__('Initial challenge')" name="initial_challenge" required>{{ old('initial_challenge', $study->initial_challenge) }}</x-ui.textarea>
        <x-ui.textarea :label="__('Assessment')" name="assessment" required>{{ old('assessment', $study->assessment) }}</x-ui.textarea>
        <x-ui.textarea :label="__('Intervention')" name="intervention" required>{{ old('intervention', $study->intervention) }}</x-ui.textarea>
        <x-ui.textarea :label="__('Implementation')" name="implementation" required>{{ old('implementation', $study->implementation) }}</x-ui.textarea>
        <x-ui.textarea :label="__('Results')" name="results" required>{{ old('results', $study->results) }}</x-ui.textarea>
        <x-ui.textarea :label="__('Lessons learned')" name="lessons_learned" required>{{ old('lessons_learned', $study->lessons_learned) }}</x-ui.textarea>
        <x-ui.textarea :label="__('Testimonial')" name="testimonial">{{ old('testimonial', $study->testimonial) }}</x-ui.textarea>
        <x-ui.textarea :label="__('Before indicators')" name="before_indicators">{{ old('before_indicators', $study->before_indicators) }}</x-ui.textarea>
        <x-ui.textarea :label="__('After indicators')" name="after_indicators">{{ old('after_indicators', $study->after_indicators) }}</x-ui.textarea>

        <fieldset class="space-y-4 rounded-2xl border border-border p-4">
            <legend class="px-1 text-sm font-medium">{{ __('Consent record') }}</legend>
            <label class="flex items-center gap-3 text-sm">
                <input type="checkbox" name="consent_granted" value="1" @checked(old('consent_granted', $study->consent_granted))>
                {{ __('Consent has been given to publish identifiable information') }}
            </label>
            <x-ui.input :label="__('Consent given by')" name="consent_holder" :value="old('consent_holder', $study->consent_holder)" />
            <x-ui.input :label="__('Role of the person giving consent')" name="consent_role" :value="old('consent_role', $study->consent_role)" />
            <x-ui.textarea :label="__('Consent notes')" name="consent_notes">{{ old('consent_notes', $study->consent_notes) }}</x-ui.textarea>
        </fieldset>

        <label class="flex items-center gap-3 text-sm">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $study->is_published))>
            {{ __('Publish this case study') }}
        </label>
        @error('is_published')
            <p class="text-xs text-destructive" role="alert">{{ $message }}</p>
        @enderror

        <div class="flex flex-wrap gap-3">
            <x-ui.button type="submit">{{ __('Save case study') }}</x-ui.button>
            <x-ui.button :href="route('comic.case-studies.manage')" variant="outline">{{ __('Cancel') }}</x-ui.button>
        </div>
    </form>

    @if ($study->exists)
        <form method="POST" action="{{ route('comic.case-studies.destroy', $study) }}" class="mx-auto mt-8 max-w-3xl">
            @csrf
            @method('DELETE')
            <x-ui.button type="submit" variant="destructive">{{ __('Delete case study') }}</x-ui.button>
        </form>
    @endif
</x-layouts.dashboard>
