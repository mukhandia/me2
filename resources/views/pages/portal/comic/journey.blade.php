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

    <x-ui.card title="Progress">
        <x-dashboard.progress-row :label="$journey->phase" :value="$journey->progress_percent" />
        <ol class="mt-6 grid gap-3 md:grid-cols-3">
            @foreach ($phases as $phase)
                @php
                    $state = $phase->value < $journey->phase_number ? 'done' : ($phase->value === $journey->phase_number ? 'current' : 'ahead');
                @endphp
                <li @class([
                    'rounded-xl border p-4',
                    'border-secondary bg-secondary/10' => $state === 'current',
                    'border-border' => $state !== 'current',
                ])>
                    <p class="text-xs text-muted-foreground">Phase {{ $phase->value }}</p>
                    <p class="mt-1 text-sm font-medium">{{ $phase->label() }}</p>
                    <p class="mt-2 text-xs text-muted-foreground">
                        @if ($state === 'done')
                            Completed
                        @elseif ($state === 'current')
                            Current phase
                        @else
                            Not yet
                        @endif
                    </p>
                </li>
            @endforeach
        </ol>
        <p class="mt-4 text-sm text-muted-foreground">
            Completing the Communication Status Assessment moves the church into Intervention Design. Completing every intervention moves it into Capacity Building. An administrator can set any phase, and that choice stays until they change it.
        </p>
    </x-ui.card>

    @if ($canOverride && $overrideRoute)
        <x-ui.card title="Set the phase">
            <form method="POST" action="{{ $overrideRoute }}" class="flex flex-wrap items-end gap-3">
                @csrf
                @method('PUT')
                <x-ui.select name="phase" label="Phase">
                    @foreach ($phases as $phase)
                        <option value="{{ $phase->value }}" @selected($journey->phase_number === $phase->value)>{{ $phase->value }}. {{ $phase->label() }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.button type="submit">Save phase</x-ui.button>
            </form>
        </x-ui.card>
    @endif
</x-layouts.dashboard>
