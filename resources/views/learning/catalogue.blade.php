<x-layouts.learning
    :title="__('CoMiC Learning Centre | ME2 Foundation')"
    :description="__('Courses in church communication, media, and digital ministry from the CoMiC Learning Centre.')"
>
    <x-site.page-hero :eyebrow="__('CoMiC / ME2 Foundation')" :title="__('Learning Centre')">
        <x-slot:intro>
            <p>{{ __('Study communication, media, and leadership for the church. Suggested training from an assessment opens here by category.') }}</p>
        </x-slot:intro>
    </x-site.page-hero>

    <x-site.section>
        @include('learning.partials.subnav')

        @if ($assessmentKey !== '')
            <p class="mb-6 text-sm text-muted-foreground">{{ __('Showing courses linked to assessment category') }} <strong>{{ $assessmentKey }}</strong>.</p>
        @endif

        @if ($categories->isNotEmpty())
            <div class="mb-8 flex flex-wrap gap-2">
                <a href="{{ route('learning.catalogue') }}" class="inline-flex min-h-11 items-center rounded-full border border-border px-4 py-2 text-sm {{ $categorySlug === '' && $assessmentKey === '' ? 'bg-primary text-primary-foreground' : '' }}">{{ __('All') }}</a>
                @foreach ($categories as $category)
                    <a href="{{ route('learning.catalogue', ['category' => $category->slug]) }}" class="rounded-full border border-border px-4 py-2 text-sm {{ $categorySlug === $category->slug ? 'bg-primary text-primary-foreground' : '' }}">{{ $category->name }}</a>
                @endforeach
            </div>
        @endif

        @if ($courses->isEmpty())
            <p>{{ __('No courses are open for registration in this view.') }}</p>
        @else
            <div class="grid gap-6 md:grid-cols-2">
                @foreach ($courses as $course)
                    <x-site.panel>
                        <p class="text-sm text-primary">{{ $course->category?->name ?? __('CoMiC') }}</p>
                        <h2 class="mt-2 text-2xl font-semibold"><a href="{{ route('learning.courses.show', $course) }}">{{ $course->title }}</a></h2>
                        <p class="mt-3 text-muted-foreground">{{ $course->summary }}</p>
                        <p class="mt-4 text-sm text-muted-foreground">
                            {{ $course->delivery_mode->label() }}
                            @if ($course->duration_hours) · {{ $course->duration_hours }} {{ __('hours') }} @endif
                            · {{ $course->enrollments_count }} {{ __('registered') }}
                        </p>
                        @if ($course->category?->assessment_category_key)
                            <p class="mt-2 text-sm">{{ __('Assessment link') }}: {{ $course->category->assessment_category_key }}</p>
                        @endif
                    </x-site.panel>
                @endforeach
            </div>
        @endif
    </x-site.section>
</x-layouts.learning>
