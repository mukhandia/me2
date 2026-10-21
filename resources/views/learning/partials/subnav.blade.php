<nav class="mb-8 flex flex-wrap gap-x-4 gap-y-2 text-sm" aria-label="Learning centre">
    <a class="font-medium text-primary" href="{{ route('learning.catalogue') }}">Catalogue</a>
    <a class="text-muted-foreground hover:text-primary" href="{{ route('events.index') }}">{{ __('Calendar') }}</a>
    <a class="text-muted-foreground hover:text-primary" href="{{ route('learning.verify') }}">Verify certificate</a>
    @auth
        <a class="text-muted-foreground hover:text-primary" href="{{ route('learning.my') }}">My learning</a>
        <a class="text-muted-foreground hover:text-primary" href="{{ route('learning.certificates.index') }}">Certificates</a>
        <a class="text-muted-foreground hover:text-primary" href="{{ route('comic.notifications.index') }}">{{ __('Notifications') }}</a>
        @if (\App\Support\Learning\LearningAccess::canManage(auth()->user()))
            <a class="text-muted-foreground hover:text-primary" href="{{ route('learning.admin.courses.index') }}">Manage courses</a>
            <a class="text-muted-foreground hover:text-primary" href="{{ route('learning.admin.trainers.index') }}">Trainers</a>
        @endif
    @endauth
</nav>
