<x-layouts.learning :title="__('My learning | CoMiC Learning Centre')" :description="__('Your CoMiC Learning Centre registrations and progress.')">
    <x-site.section>
        @include('learning.partials.subnav')
        @include('learning.partials.alerts')
        <h1 class="text-3xl font-semibold">{{ __('My learning') }}</h1>

        <div class="mt-8 grid gap-4">
            @forelse ($enrollments as $enrollment)
                <x-site.panel>
                    <h2 class="text-xl font-semibold"><a href="{{ route('learning.learn', $enrollment) }}">{{ $enrollment->course->title }}</a></h2>
                    <p class="mt-2 text-sm text-muted-foreground">{{ $enrollment->status->label() }} · {{ $enrollment->progress_percent }}{{ __('% progress') }}</p>
                    @if ($enrollment->certificate)
                        <p class="mt-3"><a class="text-primary" href="{{ route('learning.certificates.show', $enrollment->certificate) }}">{{ __('View certificate') }} {{ $enrollment->certificate->certificate_number }}</a></p>
                    @endif
                </x-site.panel>
            @empty
                <p>{{ __('You have not registered for a course yet.') }}</p>
            @endforelse
        </div>
    </x-site.section>
</x-layouts.learning>
