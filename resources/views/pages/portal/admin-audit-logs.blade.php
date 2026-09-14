<x-layouts.dashboard
    title="Audit Logs | ME2 Foundation"
    description="Portal activity audit trail."
    role="Administrator"
    :user-name="$user->name"
    :groups="$groups"
>
    <div>
        <p class="eyebrow text-primary">System</p>
        <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">Audit logs</h1>
    </div>

    <x-dashboard.card title="Recent actions">
        <div class="-mx-4 overflow-x-auto overscroll-x-contain px-4 sm:-mx-6 sm:px-6">
            <table class="w-full min-w-[40rem] border-collapse text-sm">
                <thead>
                    <tr class="border-b border-border text-left">
                        @foreach (['Timestamp', 'Actor', 'Action', 'Result'] as $column)
                            <th scope="col" class="pb-3 pr-4 font-medium text-muted-foreground">{{ $column }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr class="border-b border-border/60">
                            <td class="py-3.5 pr-4">{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td class="py-3.5 pr-4">{{ $log->actor_name }}</td>
                            <td class="py-3.5 pr-4">{{ $log->action }}</td>
                            <td class="py-3.5 pr-4">
                                <x-dashboard.pill :tone="$log->result === 'success' ? 'good' : 'warn'">{{ ucfirst($log->result) }}</x-dashboard.pill>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $logs->links() }}</div>
    </x-dashboard.card>
</x-layouts.dashboard>
