@auth
    @php
        $unreadNotifications = auth()->user()->unreadNotifications()->count();
    @endphp
    <a
        href="{{ route('comic.notifications.index') }}"
        class="relative grid size-11 shrink-0 place-items-center rounded-xl border border-border bg-card text-foreground transition-colors hover:bg-muted group-data-[header-surface=ink]/header:border-ink-foreground/25 group-data-[header-surface=ink]/header:bg-ink-foreground/5 group-data-[header-surface=ink]/header:text-ink-foreground group-data-[header-surface=ink]/header:hover:bg-ink-foreground/15"
        aria-label="{{ __('Notifications') }}"
    >
        <x-icon name="bell" class="size-5" />
        @if ($unreadNotifications > 0)
            <span class="absolute -right-1 -top-1 grid min-h-5 min-w-5 place-items-center rounded-full bg-primary px-1 text-[0.65rem] font-medium text-primary-foreground">
                {{ $unreadNotifications > 9 ? '9+' : $unreadNotifications }}
            </span>
        @endif
    </a>
@endauth
