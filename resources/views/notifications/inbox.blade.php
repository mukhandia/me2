<x-layouts.site :title="__('Notifications').' | CoMiC'" :description="__('In-platform notifications.')">
    <x-site.section>
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-semibold">{{ __('Notifications') }}</h1>
                <p class="mt-2 text-sm text-muted-foreground">{{ __('Messages about training, certificates, events, and announcements.') }}</p>
            </div>
            <div class="flex flex-wrap gap-3 text-sm">
                <a class="text-primary" href="{{ route('comic.notifications.settings') }}">{{ __('Settings') }}</a>
                @if (\App\Http\Controllers\Notifications\NotificationTemplateController::canManage(auth()->user()))
                    <a class="text-primary" href="{{ route('comic.notifications.templates') }}">{{ __('Templates') }}</a>
                @endif
            </div>
        </div>

        @if (session('status'))
            <p class="mt-4 rounded-xl bg-secondary/12 px-4 py-3 text-sm">{{ session('status') }}</p>
        @endif

        @if ($notifications->contains(fn ($notification) => $notification->read_at === null))
            <form method="POST" action="{{ route('comic.notifications.read-all') }}" class="mt-6">
                @csrf
                <button class="text-sm text-primary underline" type="submit">{{ __('Mark all as read') }}</button>
            </form>
        @endif

        <ul class="mt-6 space-y-4">
            @forelse ($notifications as $notification)
                <li class="rounded-2xl border border-border bg-card p-5 {{ $notification->read_at ? 'opacity-70' : '' }}">
                    <p class="font-medium">{{ $notification->data['title'] ?? $notification->data['message'] ?? class_basename($notification->type) }}</p>
                    @if (! empty($notification->data['message']) && ($notification->data['message'] ?? null) !== ($notification->data['title'] ?? null))
                        <p class="mt-2 text-sm text-muted-foreground">{{ $notification->data['message'] }}</p>
                    @endif
                    <p class="mt-2 text-xs text-muted-foreground">{{ $notification->created_at?->diffForHumans() }}</p>
                    <div class="mt-3 flex flex-wrap gap-4 text-sm">
                        @if (! empty($notification->data['url']))
                            <a class="text-primary underline" href="{{ $notification->data['url'] }}">{{ __('Open') }}</a>
                        @endif
                        @if ($notification->read_at === null)
                            <form method="POST" action="{{ route('comic.notifications.read', $notification->id) }}">
                                @csrf
                                <button class="text-primary underline" type="submit">{{ __('Mark as read') }}</button>
                            </form>
                        @endif
                    </div>
                </li>
            @empty
                <li class="text-sm text-muted-foreground">{{ __('No notifications yet.') }}</li>
            @endforelse
        </ul>

        <div class="mt-6">{{ $notifications->links() }}</div>
    </x-site.section>
</x-layouts.site>
