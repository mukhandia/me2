@php
    $mandatory = old('mandatory_fields', $settings['mandatory_fields'] ?? []);
    $supportOptions = old('support_type_options', implode("\n", $settings['support_type_options'] ?? $defaultSupportOptions));
    $allowedMimes = old('allowed_mimes', implode(', ', $settings['allowed_mimes'] ?? []));
@endphp

<x-layouts.dashboard
    :title="__('Application settings').' | ME2 Foundation'"
    :description="__('Configure entrepreneurship application form and privacy settings.')"
    :role="__('Entrepreneurship')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Application settings')"
        :description="__('Mandatory fields, support types, attachment rules, privacy notice, retention and edit windows.')"
    />

    @if (session('status'))
        <p class="rounded-xl border border-border bg-card px-4 py-3 text-sm">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('portal.admin.entrepreneurship.settings.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        <x-ui.card :title="__('Mandatory fields')">
            <div class="grid gap-3 sm:grid-cols-2">
                @foreach ($catalogFields as $key => $field)
                    <label class="flex items-start gap-2 text-sm">
                        <input
                            type="checkbox"
                            name="mandatory_fields[]"
                            value="{{ $key }}"
                            class="mt-1"
                            @checked(in_array($key, $mandatory, true))
                        >
                        <span>{{ __($field['label']) }} <span class="text-muted-foreground">({{ $key }})</span></span>
                    </label>
                @endforeach
            </div>
        </x-ui.card>

        <x-ui.card :title="__('Support types & amount field')">
            <label class="block text-sm font-medium" for="support_type_options">{{ __('Support type options') }}</label>
            <textarea
                id="support_type_options"
                name="support_type_options"
                rows="6"
                class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm"
            >{{ $supportOptions }}</textarea>
            <p class="mt-2 text-xs text-muted-foreground">{{ __('One option per line (or comma-separated).') }}</p>
            @error('support_type_options')
                <p class="mt-2 text-sm text-destructive">{{ $message }}</p>
            @enderror

            <label class="mt-4 flex items-center gap-2 text-sm">
                <input type="checkbox" name="amount_field_enabled" value="1" @checked(old('amount_field_enabled', $settings['amount_field_enabled'] ?? false))>
                {{ __('Enable amount requested field on the public application form') }}
            </label>
        </x-ui.card>

        <x-ui.card :title="__('Attachment rules')">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium" for="max_attachments">{{ __('Max attachments') }}</label>
                    <input
                        id="max_attachments"
                        type="number"
                        name="max_attachments"
                        min="0"
                        value="{{ old('max_attachments', $settings['max_attachments'] ?? 3) }}"
                        class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm"
                    >
                    @error('max_attachments')
                        <p class="mt-2 text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium" for="max_attachment_kb">{{ __('Max attachment size (KB)') }}</label>
                    <input
                        id="max_attachment_kb"
                        type="number"
                        name="max_attachment_kb"
                        min="1"
                        value="{{ old('max_attachment_kb', $settings['max_attachment_kb'] ?? 5120) }}"
                        class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm"
                    >
                    @error('max_attachment_kb')
                        <p class="mt-2 text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <label class="mt-4 block text-sm font-medium" for="allowed_mimes">{{ __('Allowed MIME extensions') }}</label>
            <input
                id="allowed_mimes"
                type="text"
                name="allowed_mimes"
                value="{{ $allowedMimes }}"
                class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm"
            >
            @error('allowed_mimes')
                <p class="mt-2 text-sm text-destructive">{{ $message }}</p>
            @enderror
        </x-ui.card>

        <x-ui.card :title="__('Privacy & retention')">
            <label class="block text-sm font-medium" for="privacy_notice">{{ __('Privacy notice') }}</label>
            <textarea
                id="privacy_notice"
                name="privacy_notice"
                rows="5"
                class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm"
            >{{ old('privacy_notice', $settings['privacy_notice'] ?? '') }}</textarea>
            @error('privacy_notice')
                <p class="mt-2 text-sm text-destructive">{{ $message }}</p>
            @enderror

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium" for="retention_days">{{ __('Retention days') }}</label>
                    <input
                        id="retention_days"
                        type="number"
                        name="retention_days"
                        min="1"
                        value="{{ old('retention_days', $settings['retention_days'] ?? '') }}"
                        class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm"
                    >
                    <p class="mt-2 text-xs text-muted-foreground">{{ __('Leave blank until ME2 confirms a retention policy.') }}</p>
                    @error('retention_days')
                        <p class="mt-2 text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium" for="edit_window_hours">{{ __('Edit window (hours)') }}</label>
                    <input
                        id="edit_window_hours"
                        type="number"
                        name="edit_window_hours"
                        min="0"
                        value="{{ old('edit_window_hours', $settings['edit_window_hours'] ?? 72) }}"
                        class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm"
                    >
                    @error('edit_window_hours')
                        <p class="mt-2 text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </x-ui.card>

        <x-ui.button type="submit">{{ __('Save settings') }}</x-ui.button>
    </form>
</x-layouts.dashboard>
