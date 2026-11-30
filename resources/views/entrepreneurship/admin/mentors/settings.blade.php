<x-layouts.dashboard
    :title="__('Mentorship settings').' | ME2 Foundation'"
    :description="__('Payment driver and booking policy.')"
    :role="__('Entrepreneurship')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header :title="__('Mentorship settings')" />

    @if (session('status'))
        <p class="mb-4 rounded-xl border border-border bg-card px-4 py-3 text-sm">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('portal.admin.entrepreneurship.mentors.settings.update') }}" class="space-y-5">
        @csrf
        @method('PUT')

        <x-ui.select name="payment_driver" :label="__('Payment driver')">
            <option value="fake" @selected(old('payment_driver', $settings['payment_driver'] ?? 'fake') === 'fake')">fake</option>
            <option value="manual" @selected(old('payment_driver', $settings['payment_driver'] ?? '') === 'manual')">manual</option>
        </x-ui.select>
        <x-ui.input name="currency" maxlength="3" :label="__('Default currency')" :value="old('currency', $settings['currency'] ?? 'USD')" required />
        <x-ui.input type="number" step="0.01" name="default_fee" :label="__('Default session fee')" :value="old('default_fee', $settings['default_fee'] ?? 0)" required />
        <x-ui.input type="number" name="default_duration_minutes" :label="__('Default duration (minutes)')" :value="old('default_duration_minutes', $settings['default_duration_minutes'] ?? 60)" required />
        <x-ui.input name="default_session_format" :label="__('Default session format')" :value="old('default_session_format', $settings['default_session_format'] ?? 'video')" required />
        <x-ui.textarea name="policy_text" :label="__('Policy shown before payment')" :value="old('policy_text', $settings['policy_text'] ?? '')" required />
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="policy_enabled" value="1" @checked(old('policy_enabled', $settings['policy_enabled'] ?? false))>
            <span>{{ __('Enable cancel/reschedule actions (only after ME2 policy approval)') }}</span>
        </label>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="allow_cancel" value="1" @checked(old('allow_cancel', $settings['allow_cancel'] ?? false))>
            <span>{{ __('Allow cancellation') }}</span>
        </label>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="allow_reschedule" value="1" @checked(old('allow_reschedule', $settings['allow_reschedule'] ?? false))>
            <span>{{ __('Allow reschedule') }}</span>
        </label>
        <x-ui.button type="submit">{{ __('Save settings') }}</x-ui.button>
    </form>
</x-layouts.dashboard>
