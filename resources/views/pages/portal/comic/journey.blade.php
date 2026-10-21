<x-layouts.dashboard
    :title="__('Implementation journey | ME2 Foundation')"
    :description="__('Where this church is in the CoMiC implementation journey.')"
    :role="$user->role->portalLabel()"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Implementation journey')"
        :description="$journey->overridden ? __(':name is in :phase (set by an administrator).', ['name' => $church->name, 'phase' => __($journey->phase)]) : __(':name is in :phase.', ['name' => $church->name, 'phase' => __($journey->phase)])"
    />

    <x-ui.card title="{{ __('Progress') }}">
        <x-dashboard.progress-row :label="__($journey->phase)" :value="$journey->progress_percent" />
        @php
            $tracker = isset($stages) && $stages->isNotEmpty()
                ? $stages->map(fn ($stage) => ['number' => $stage->phase_number, 'label' => $stage->name])
                : collect($phases)->map(fn ($phase) => ['number' => $phase->value, 'label' => $phase->label()]);
        @endphp
        <div class="mt-6">
            <x-comic.practice-cycle :current="$cycle ?? null" :show-status="true" />
        </div>
        <p class="mt-4 text-sm text-muted-foreground">
            {{ __('A completed assessment opens Diagnose. A saved report opens Design. Completing every intervention opens Build Capacity. A completed training enrolment opens Implement. A project, mentorship engagement, or an improved infrastructure grid opens Measure. Content metrics or a later assessment opens Improve. A second assessment opens Accelerate with Technology. Technology readiness or an AI adoption score shows that acceleration is underway. An administrator can set any step, and that choice stays until they change it.') }}
        </p>
        @if ($accelerated ?? false)
            <p class="mt-2 text-sm">{{ __('Technology readiness or AI adoption is recorded for this church.') }}</p>
        @endif
    </x-ui.card>

    @if ($canOverride && $overrideRoute)
        <x-ui.card :title="__('Set the phase')">
            <form method="POST" action="{{ $overrideRoute }}" class="flex flex-wrap items-end gap-3">
                @csrf
                @method('PUT')
                <x-ui.select name="phase" :label="__('Phase')">
                    @foreach ($tracker as $phase)
                        <option value="{{ $phase['number'] }}" @selected($journey->phase_number === $phase['number'])>{{ $phase['number'] }}. {{ $phase['label'] }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.button type="submit">{{ __('Save phase') }}</x-ui.button>
            </form>
        </x-ui.card>
    @endif
</x-layouts.dashboard>
