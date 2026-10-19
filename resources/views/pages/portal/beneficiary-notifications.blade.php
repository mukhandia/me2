<x-layouts.dashboard
    title="Notifications | ME2 Foundation"
    description="Support updates and account messages."
    role="Beneficiary"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header title="Notifications" description="Progress updates and support messages for your case." />

    <x-dashboard.card title="Inbox">
        <ul class="space-y-4">
            @forelse ($notifications as $notification)
                <li class="flex items-start justify-between gap-4 border-b border-border/60 pb-4">
                    <div>
                        <p class="text-sm">{{ $notification->data['message'] ?? $notification->type }}</p>
                        <p class="mt-1 text-xs text-muted-foreground">{{ $notification->created_at->diffForHumans() }}</p>
                        @if (! empty($notification->data['url']))
                            <a href="{{ $notification->data['url'] }}" class="mt-2 inline-block text-sm text-primary underline">View</a>
                        @endif
                    </div>
                    @if (is_null($notification->read_at))
                        <form method="POST" action="{{ route('portal.beneficiary.notifications.read', $notification->id) }}">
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
