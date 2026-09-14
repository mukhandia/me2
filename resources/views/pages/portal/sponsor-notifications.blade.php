<x-layouts.dashboard
    title="Notifications — ME2 Foundation"
    description="Sponsorship and account notifications."
    role="Sponsor"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header title="Notifications" description="Progress updates and account messages." />

    <x-dashboard.card title="Inbox">
        <ul class="space-y-4">
            @forelse ($notifications as $notification)
                <li class="flex items-start justify-between gap-4 border-b border-border/60 pb-4">
                    <div>
                        <p class="text-sm">{{ $notification->data['message'] ?? $notification->type }}</p>
                        <p class="mt-1 text-xs text-muted-foreground">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                    @if (is_null($notification->read_at))
                        <form method="POST" action="{{ route('portal.sponsor.notifications.read', $notification->id) }}">
                            @csrf
                            <button class="text-sm text-primary underline">Mark read</button>
                        </form>
                    @endif
                </li>
            @empty
                <li class="text-sm text-muted-foreground">No notifications yet.</li>
            @endforelse
        </ul>
        <div class="mt-4">{{ $notifications->links() }}</div>
    </x-dashboard.card>
</x-layouts.dashboard>
