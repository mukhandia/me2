@php
    $dimensions = old('dimensions', $config?->dimensions ?? []);
@endphp

<x-layouts.dashboard
    :title="__('Scoring configuration').' | ME2 Foundation'"
    :description="__('Configure assessment dimensions, weights, and labels.')"
    :role="__('Entrepreneurship')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Scoring configuration')"
        :description="__('Versions are retained. Auto-approve/reject stays disabled until ME2 supplies and approves thresholds.')"
    />

    @if (session('status'))
        <p class="mb-4 rounded-xl border border-border bg-card px-4 py-3 text-sm">{{ session('status') }}</p>
    @endif

    @if ($config)
        <p class="mb-4 text-sm text-muted-foreground">
            {{ __('Active version') }}: {{ $config->version }} · {{ $config->name }}
            · {{ __('Auto-decision') }}: {{ $config->auto_decision_enabled ? __('on') : __('off') }}
        </p>
    @endif

    <form method="POST" action="{{ route('portal.admin.entrepreneurship.scoring.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        <x-ui.input name="name" :label="__('Configuration name')" :value="old('name', $config?->name)" required />
        <x-ui.textarea
            name="threshold_notes"
            :label="__('Threshold notes (ME2 policy — informational until unlocked)')"
            :value="old('threshold_notes', data_get($config?->thresholds, 'notes'))"
        />

        @foreach ($dimensions as $index => $dimension)
            <x-ui.card :title="__('Dimension').' '.($index + 1)">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.input
                        :name="'dimensions['.$index.'][key]'"
                        :label="__('Key')"
                        :value="old('dimensions.'.$index.'.key', $dimension['key'] ?? '')"
                        required
                    />
                    <x-ui.input
                        :name="'dimensions['.$index.'][label]'"
                        :label="__('Label')"
                        :value="old('dimensions.'.$index.'.label', $dimension['label'] ?? '')"
                        required
                    />
                    <x-ui.input
                        type="number"
                        step="0.01"
                        min="0"
                        :name="'dimensions['.$index.'][weight]'"
                        :label="__('Weight')"
                        :value="old('dimensions.'.$index.'.weight', $dimension['weight'] ?? 1)"
                        required
                    />
                    <x-ui.input
                        :name="'dimensions['.$index.'][rating_labels]'"
                        :label="__('Rating labels (comma separated)')"
                        :value="old('dimensions.'.$index.'.rating_labels', isset($dimension['rating_labels']) ? implode(', ', $dimension['rating_labels']) : '')"
                        required
                    />
                    <x-ui.input
                        :name="'dimensions['.$index.'][rating_values]'"
                        :label="__('Rating values (comma separated numbers)')"
                        :value="old('dimensions.'.$index.'.rating_values', isset($dimension['rating_values']) ? implode(', ', $dimension['rating_values']) : '')"
                        required
                    />
                </div>
            </x-ui.card>
        @endforeach

        <x-ui.button type="submit">{{ __('Save new scoring version') }}</x-ui.button>
    </form>
</x-layouts.dashboard>
