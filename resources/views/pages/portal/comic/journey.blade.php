<x-layouts.dashboard
    title="Implementation journey | ME2 Foundation"
    description="Where this church is in the CoMiC implementation journey."
    :role="$user->role->portalLabel()"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        title="Implementation journey"
        :description="$church->name.' is in '.$journey->phase.($journey->overridden ? ' (set by an administrator).' : '.')"
    />

    <x-ui.card title="{{ __('Progress') }}">
        <x-dashboard.progress-row :label="$journey->phase" :value="$journey->progress_percent" />
        <div class="mt-6">
            <x-comic.practice-cycle :current="$cycle ?? null" />
        </div>
        @php
            $tracker = isset($stages) && $stages->isNotEmpty()
                ? $stages->map(fn ($stage) => ['number' => $stage->phase_number, 'label' => $stage->name])
                : collect($phases)->map(fn ($phase) => ['number' => $phase->value, 'label' => $phase->label()]);
        @endphp
        <ol class="mt-6 grid gap-3 md:grid-cols-3">
            @foreach ($tracker as $phase)
                @php
                    $state = $phase['number'] < $journey->phase_number ? 'done' : ($phase['number'] === $journey->phase_number ? 'current' : 'ahead');
                @endphp
                <li @class([
                    'rounded-xl border p-4',
                    'border-secondary bg-secondary/10' => $state === 'current',
                    'border-border' => $state !== 'current',
                ])>
                    <p class="text-xs text-muted-foreground">{{ __('Phase :number', ['number' => $phase['number']]) }}</p>
                    <p class="mt-1 text-sm font-medium">{{ $phase['label'] }}</p>
                    <p class="mt-2 text-xs text-muted-foreground">
                        @if ($state === 'done')
                            {{ __('Completed') }}
                        @elseif ($state === 'current')
                            {{ __('Current phase') }}
                        @else
                            {{ __('Not yet') }}
                        @endif
                    </p>
                </li>
            @endforeach
        </ol>
        <p class="mt-4 text-sm text-muted-foreground">
            {{ __('A completed assessment opens Intervention Design. Completing every intervention opens Capacity Building, a completed training enrolment opens Infrastructure Development, an improved infrastructure grid opens Implementation Support, and a project or mentorship engagement opens Continuous Improvement. A second assessment is the reassessment for that last phase. An administrator can set any phase, and that choice stays until they change it.') }}
        </p>
    </x-ui.card>

    @if ($canOverride && $overrideRoute)
        <x-ui.card title="Set the phase">
            <form method="POST" action="{{ $overrideRoute }}" class="flex flex-wrap items-end gap-3">
                @csrf
                @method('PUT')
                <x-ui.select name="phase" label="Phase">
                    @foreach ($tracker as $phase)
                        <option value="{{ $phase['number'] }}" @selected($journey->phase_number === $phase['number'])>{{ $phase['number'] }}. {{ $phase['label'] }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.button type="submit">Save phase</x-ui.button>
            </form>
        </x-ui.card>
    @endif
</x-layouts.dashboard>
