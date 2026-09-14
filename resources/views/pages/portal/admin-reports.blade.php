<x-layouts.dashboard
    title="Reports — ME2 Foundation"
    description="Live reports for donations and monitoring & evaluation."
    role="Administrator"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        title="Reporting engine"
        description="Open a report to view live totals and indicators from the database."
    />

    <div class="grid gap-6 lg:grid-cols-2">
        @forelse ($reports as $report)
            <x-ui.card :title="$report->name()">
                <p class="text-sm text-muted-foreground">{{ $report->description() }}</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <x-ui.badge variant="muted">{{ $report->key() }}</x-ui.badge>
                    @foreach ($report->allowedRoles() as $role)
                        <x-ui.badge variant="secondary">{{ $role }}</x-ui.badge>
                    @endforeach
                </div>
                <div class="mt-5">
                    <x-ui.button
                        :href="route('portal.admin.reports.show', $report->key())"
                        variant="primary"
                        size="sm"
                    >
                        View report
                    </x-ui.button>
                </div>
            </x-ui.card>
        @empty
            <x-ui.alert>No reports registered yet.</x-ui.alert>
        @endforelse
    </div>
</x-layouts.dashboard>
