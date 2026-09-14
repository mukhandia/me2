@php
    $hasIndicators = ($data['count'] ?? 0) > 0;
@endphp

<div class="grid gap-4 sm:grid-cols-2 sm:gap-6">
    <x-dashboard.kpi-card
        label="Active indicators"
        :value="(string) ($data['count'] ?? 0)"
        delta="Status = active"
        icon="clipboard-list"
    />
</div>

@if (! $hasIndicators)
    <x-ui.alert class="mt-6">No active M&amp;E indicators yet.</x-ui.alert>
@else
    <x-ui.card title="Indicator values" class="mt-6">
        <div class="overflow-x-auto overscroll-x-contain [-webkit-overflow-scrolling:touch]">
            <table class="w-full min-w-[48rem] text-left text-sm">
                <thead>
                    <tr class="border-b border-border text-muted-foreground">
                        <th class="pb-3 pr-4 font-medium">Code</th>
                        <th class="pb-3 pr-4 font-medium">Name</th>
                        <th class="pb-3 pr-4 font-medium">Pillar</th>
                        <th class="pb-3 pr-4 font-medium">Current</th>
                        <th class="pb-3 pr-4 font-medium">Target</th>
                        <th class="pb-3 font-medium">Updated</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data['indicators'] as $indicator)
                        <tr class="border-b border-border/70">
                            <td class="py-3 pr-4 font-medium">{{ $indicator['code'] }}</td>
                            <td class="py-3 pr-4">{{ $indicator['name'] }}</td>
                            <td class="py-3 pr-4">{{ $indicator['pillar'] }}</td>
                            <td class="py-3 pr-4">
                                @if ($indicator['current_value'] === null)
                                    —
                                @else
                                    {{ number_format((float) $indicator['current_value'], 2) }}{{ $indicator['unit'] ? ' '.$indicator['unit'] : '' }}
                                @endif
                            </td>
                            <td class="py-3 pr-4">
                                @if ($indicator['target_value'] === null)
                                    —
                                @else
                                    {{ number_format((float) $indicator['target_value'], 2) }}{{ $indicator['unit'] ? ' '.$indicator['unit'] : '' }}
                                @endif
                            </td>
                            <td class="py-3">
                                {{ $indicator['updated_at'] ? \Illuminate\Support\Carbon::parse($indicator['updated_at'])->format('d M Y') : '—' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-ui.card>
@endif
