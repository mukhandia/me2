<x-layouts.dashboard
    title="{{ __('Revenue') }} | ME2 Foundation"
    description="{{ __('CoMiC paid service totals.') }}"
    role="CoMiC"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header :title="__('Revenue')" :description="__('Collected payments by service, month, and region. Grants are tracked separately and are not income.')" />
    <p class="text-3xl font-semibold">{{ $report['currency'] }} {{ number_format($report['total']) }}</p>
    @foreach (['by_offering' => __('By service'), 'by_month' => __('By month'), 'by_region' => __('By region')] as $key => $heading)
        <h2 class="mt-8 text-xl font-semibold">{{ $heading }}</h2>
        <table class="mt-3 w-full text-sm">
            <tbody>
                @forelse ($report[$key] as $row)
                    <tr class="border-b border-border">
                        <td class="py-2">{{ $row['label'] }}</td>
                        <td class="py-2">{{ $row['orders'] }}</td>
                        <td class="py-2">{{ number_format($row['amount']) }}</td>
                    </tr>
                @empty
                    <tr><td class="py-2 text-muted-foreground">{{ __('No collected payments yet.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    @endforeach
    <h2 class="mt-8 text-xl font-semibold">{{ __('Grants and partnerships') }}</h2>
    <ul class="mt-3 space-y-2 text-sm">
        @forelse ($report['grants'] as $grant)
            <li>{{ $grant['partner'] }} · {{ $grant['title'] }} · {{ $grant['currency'] }} {{ number_format($grant['amount']) }}</li>
        @empty
            <li class="text-muted-foreground">{{ __('No grants recorded.') }}</li>
        @endforelse
    </ul>
</x-layouts.dashboard>
