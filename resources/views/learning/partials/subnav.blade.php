<nav class="mb-8 flex flex-wrap gap-x-4 gap-y-2 text-sm" aria-label="{{ __('Learning centre') }}">
    <a class="inline-flex min-h-11 items-center font-medium text-primary" href="{{ route('learning.catalogue') }}">{{ __('Catalogue') }}</a>
    <a class="inline-flex min-h-11 items-center text-muted-foreground hover:text-primary" href="{{ route('events.index') }}">{{ __('Calendar') }}</a>
    <a class="inline-flex min-h-11 items-center text-muted-foreground hover:text-primary" href="{{ route('learning.verify') }}">{{ __('Verify certificate') }}</a>
    @auth
        <a class="inline-flex min-h-11 items-center text-muted-foreground hover:text-primary" href="{{ route('learning.my') }}">{{ __('My learning') }}</a>
        <a class="inline-flex min-h-11 items-center text-muted-foreground hover:text-primary" href="{{ route('learning.certificates.index') }}">{{ __('Certificates') }}</a>
        <a class="inline-flex min-h-11 items-center text-muted-foreground hover:text-primary" href="{{ route('comic.notifications.index') }}">{{ __('Notifications') }}</a>
        @if (\App\Support\Learning\LearningAccess::canManage(auth()->user()))
            <a class="inline-flex min-h-11 items-center text-muted-foreground hover:text-primary" href="{{ route('learning.admin.courses.index') }}">{{ __('Manage courses') }}</a>
            <a class="inline-flex min-h-11 items-center text-muted-foreground hover:text-primary" href="{{ route('learning.admin.trainers.index') }}">{{ __('Trainers') }}</a>
        @endif
    @endauth
</nav>
