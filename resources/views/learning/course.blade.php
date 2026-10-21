<x-layouts.site
    title="{{ $course->title }} | CoMiC Learning Centre"
    description="{{ $course->summary ?? 'CoMiC Learning Centre course' }}"
>
    <x-site.section>
        @include('learning.partials.subnav')
        @include('learning.partials.alerts')

        <p class="text-sm font-medium text-primary">{{ $course->category?->name ?? 'CoMiC Learning Centre' }}</p>
        <h1 class="mt-2 text-4xl font-semibold">{{ $course->title }}</h1>
        <p class="mt-4 max-w-3xl text-lg text-muted-foreground">{{ $course->summary }}</p>
        <p class="mt-4 text-sm text-muted-foreground">
            {{ $course->delivery_mode->label() }}
            @if ($course->duration_hours) · {{ $course->duration_hours }} hours @endif
            · {{ $course->status->label() }}
            @if ($course->is_paid)
                · {{ __('Optional paid course') }}
            @endif
        </p>

        @if ($course->description)
            <div class="prose mt-8 max-w-3xl">
                <p>{{ $course->description }}</p>
            </div>
        @endif

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <x-site.panel>
                <h2 class="text-xl font-semibold">Lessons</h2>
                <ul class="mt-4 space-y-2 text-sm">
                    @forelse ($course->lessons as $lesson)
                        <li>
                            {{ $lesson->title }} · {{ $lesson->type->label() }}
                            @if ($lesson->is_required) · {{ __('Required') }} @endif
                            @if ($lesson->type === \App\Enums\Learning\LessonType::Video && blank($lesson->video_url))
                                · {{ __('Video placeholder') }}
                            @endif
                        </li>
                    @empty
                        <li>Lessons will be published shortly.</li>
                    @endforelse
                </ul>
            </x-site.panel>
            <x-site.panel>
                <h2 class="text-xl font-semibold">Completion</h2>
                <ul class="mt-4 space-y-2 text-sm">
                    <li>Lessons: {{ $course->lessons_required_percent }}% of required lessons</li>
                    <li>Quiz: {{ $course->require_quiz_pass ? 'Pass mark '.$course->quiz_pass_score.'%' : 'Not required' }}</li>
                    <li>Assignments: {{ $course->require_assignments ? 'Required' : 'Not required' }}</li>
                    <li>Attendance: {{ $course->require_attendance ? ($course->attendance_required_percent ?? 100).'%' : 'Not required' }}</li>
                </ul>
                @if ($course->trainers->isNotEmpty())
                    <p class="mt-4 text-sm">Trainers: {{ $course->trainers->pluck('name')->join(', ') }}</p>
                @endif
            </x-site.panel>
        </div>

        <div class="mt-8">
            @if ($enrollment)
                <x-site.action-link :href="route('learning.learn', $enrollment)">Continue learning</x-site.action-link>
            @elseif ($canRegister)
                <form method="POST" action="{{ route('learning.courses.register', $course) }}">
                    @csrf
                    <x-site.action-button>Register</x-site.action-button>
                </form>
            @elseif (auth()->guest())
                <x-site.action-link :href="route('login')">Sign in to register</x-site.action-link>
            @endif
        </div>
    </x-site.section>
</x-layouts.site>
