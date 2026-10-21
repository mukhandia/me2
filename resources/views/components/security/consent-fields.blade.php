<fieldset class="space-y-4 rounded-2xl border border-border p-4">
    <legend class="px-1 text-sm font-medium">{{ __('security.consent_legend') }}</legend>
    <label class="flex items-start gap-3 text-sm leading-relaxed">
        <input type="checkbox" name="privacy_consent" value="1" class="mt-1 size-5 shrink-0" @checked(old('privacy_consent')) required>
        <span>
            {{ __('security.privacy_consent') }}
            <a href="{{ route('legal.privacy') }}" class="text-primary underline">{{ __('security.privacy_policy') }}</a>
        </span>
    </label>
    @error('privacy_consent') <p class="text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
    <label class="flex items-start gap-3 text-sm leading-relaxed">
        <input type="checkbox" name="data_processing_consent" value="1" class="mt-1 size-5 shrink-0" @checked(old('data_processing_consent')) required>
        <span>
            {{ __('security.processing_consent') }}
            <a href="{{ route('legal.retention') }}" class="text-primary underline">{{ __('security.data_retention') }}</a>
        </span>
    </label>
    @error('data_processing_consent') <p class="text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
</fieldset>
