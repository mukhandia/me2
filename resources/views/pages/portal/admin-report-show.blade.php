@php
    $partial = match ($report->key()) {
        'donations-summary' => 'pages.portal.reports.donations-summary',
        'me-indicators-snapshot' => 'pages.portal.reports.me-indicators-snapshot',
        default => null,
    };
@endphp

<x-layouts.dashboard
    title="{{ $report->name() }} — ME2 Foundation"
    description="{{ $report->description() }}"
    role="Administrator"
    :user-name="$user->name"
    :groups="$groups"
>
    <div class="flex flex-col gap-4 sm:flex-row sm:flex-wrap sm:items-start sm:justify-between">
        <x-ui.page-header
            :title="$report->name()"
            :description="$report->description()"
            class="min-w-0 flex-1"
        />
        <x-ui.button
            :href="route('portal.admin.reports')"
            variant="outline"
            size="sm"
            class="w-full sm:w-auto"
        >
            All reports
        </x-ui.button>
    </div>

    @if ($partial)
        @include($partial, ['data' => $data])
    @else
        <x-ui.alert>This report does not have a view yet.</x-ui.alert>
    @endif
</x-layouts.dashboard>
