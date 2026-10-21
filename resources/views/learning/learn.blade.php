<x-layouts.site title="{{ $enrollment->course->title }} | {{ __('Learning') }}" :description="__('Online lesson for :course.', ['course' => $enrollment->course->title])">
    <x-site.section>
        @include('learning.partials.subnav')
        @include('learning.partials.alerts')

        <p class="text-sm text-muted-foreground">{{ $enrollment->status->label() }} · {{ $enrollment->progress_percent }}{{ __('% complete') }}</p>
        <h1 class="mt-2 text-3xl font-semibold">{{ $enrollment->course->title }}</h1>

        @if ($enrollment->certificate)
            <p class="mt-4"><a class="text-primary" href="{{ route('learning.certificates.show', $enrollment->certificate) }}">{{ __('Certificate') }} {{ $enrollment->certificate->certificate_number }}</a></p>
        @endif

        <div class="mt-8 grid gap-8 lg:grid-cols-[16rem_minmax(0,1fr)]">
            <aside>
                <h2 class="text-sm font-medium uppercase tracking-wide text-muted-foreground">{{ __('Lessons') }}</h2>
                <ul class="mt-3 space-y-2 text-sm">
                    @foreach ($enrollment->course->lessons as $item)
                        <li>
                            <a href="{{ route('learning.learn', ['enrollment' => $enrollment, 'lesson' => $item->id]) }}" class="{{ $lesson && $lesson->id === $item->id ? 'font-medium text-primary' : '' }}">
                                {{ $item->title }}
                            </a>
                            @if (in_array($item->id, $completedLessonIds, true))
                                <span class="text-muted-foreground">{{ __('· Done') }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>

                @if ($enrollment->course->quizzes->isNotEmpty())
                    <h2 class="mt-6 text-sm font-medium uppercase tracking-wide text-muted-foreground">{{ __('Quizzes') }}</h2>
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach ($enrollment->course->quizzes as $quiz)
                            <li><a href="{{ route('learning.quizzes.show', [$enrollment, $quiz]) }}">{{ $quiz->title }}</a></li>
                        @endforeach
                    </ul>
                @endif

                @if ($enrollment->course->assignments->isNotEmpty())
                    <h2 class="mt-6 text-sm font-medium uppercase tracking-wide text-muted-foreground">{{ __('Assignments') }}</h2>
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach ($enrollment->course->assignments as $assignment)
                            <li><a href="{{ route('learning.assignments.show', [$enrollment, $assignment]) }}">{{ $assignment->title }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </aside>

            <x-site.panel>
                @if ($lesson)
                    <p class="text-sm text-primary">{{ $lesson->type->label() }}</p>
                    <h2 class="mt-2 text-2xl font-semibold">{{ $lesson->title }}</h2>

                    @if ($lowDataMode ?? false)
                        <p class="mt-6 text-sm text-muted-foreground" data-heavy>
                            {{ __('security.video_hidden') }}
                            @if ($lesson->video_url)
                                <a class="text-primary underline" href="{{ $lesson->video_url }}">{{ __('security.open_video') }}</a>
                            @endif
                        </p>
                    @elseif ($embed = $lesson->videoEmbedUrl())
                        <div class="mt-6 aspect-video" data-heavy>
                            <iframe class="h-full w-full rounded-xl" src="{{ $embed }}" title="{{ $lesson->title }}" allowfullscreen loading="lazy"></iframe>
                        </div>
                    @elseif ($lesson->video_url)
                        <video class="mt-6 w-full rounded-xl" controls src="{{ $lesson->video_url }}" data-heavy>
                            <a href="{{ $lesson->video_url }}">{{ __('Watch the lesson video') }}</a>
                        </video>
                    @elseif ($lesson->type === \App\Enums\Learning\LessonType::Video)
                        <p class="mt-6 rounded-xl border border-dashed border-border px-4 py-3 text-sm text-muted-foreground">{{ __('Video placeholder. An administrator can add a video URL for this lesson.') }}</p>
                    @endif

                    @if ($lesson->body)
                        <div class="mt-6 max-w-3xl whitespace-pre-line">{{ $lesson->body }}</div>
                    @endif

                    @if ($lesson->resources->isNotEmpty())
                        <h3 class="mt-6 font-medium">{{ __('PDF resources') }}</h3>
                        <ul class="mt-2 space-y-2 text-sm">
                            @foreach ($lesson->resources as $resource)
                                <li><a class="text-primary" href="{{ route('learning.resources.show', [$enrollment, $resource]) }}">{{ $resource->title }}</a></li>
                            @endforeach
                        </ul>
                    @endif

                    <p class="mt-6"><a class="text-primary" href="{{ route('feedback.courses.create', $enrollment->course) }}">{{ __('Give feedback on this course') }}</a></p>
                    <form class="mt-8" method="POST" action="{{ route('learning.lessons.complete', [$enrollment, $lesson]) }}">
                        @csrf
                        <x-site.action-button>{{ __('Mark lesson complete') }}</x-site.action-button>
                    </form>
                @else
                    <p>{{ __('This course does not have a lesson yet.') }}</p>
                @endif
            </x-site.panel>
        </div>
    </x-site.section>
</x-layouts.site>
