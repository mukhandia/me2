<x-layouts.dashboard
    :title="($report['title']).__(' | CoMiC')"
    :description="__('Scoped CoMiC report.')"
    :role="__('CoMiC')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header :title="$report['title']" :description="$report['note']" />

    <div class="flex flex-wrap gap-3">
        @if ($user->can(\App\Comic\Access\ComicPermission::REPORTS_EXPORT))
            <x-ui.button href="{{ route('comic.reports.xlsx', $level->value) }}" variant="outline" size="sm">{{ __('Download Excel') }}</x-ui.button>
            <x-ui.button href="{{ route('comic.reports.csv', $level->value) }}" variant="outline" size="sm">{{ __('Download CSV') }}</x-ui.button>
            <x-ui.button href="{{ route('comic.reports.pdf', $level->value) }}" variant="outline" size="sm">{{ __('Download PDF') }}</x-ui.button>
        @endif
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        @foreach ($report['summary'] as $item)
            <x-dashboard.kpi-card :label="$item['label']" :value="$item['value']" icon="chart-bar" />
        @endforeach
    </div>

    @if ($report['series'] !== [])
        <x-dashboard.card :title="__('Comparison')">
            <x-dashboard.bar-chart :data="$report['series']" :caption="__('Scores use the CoMiC 1 to 5 scale.')" />
        </x-dashboard.card>
    @endif

    <x-ui.card :title="__('Figures')">
        @if ($report['rows'] === [])
            <p class="text-sm text-muted-foreground">{{ __('No rows in this scope.') }}</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-muted-foreground">
                        <tr>
                            @foreach (array_keys($report['rows'][0]) as $header)
                                <th class="py-2 pr-3 font-medium">{{ __($header) }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($report['rows'] as $row)
                            <tr class="border-t border-border">
                                @foreach ($row as $value)
                                    <td class="py-3 pr-3">{{ $value }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-ui.card>
</x-layouts.dashboard>
