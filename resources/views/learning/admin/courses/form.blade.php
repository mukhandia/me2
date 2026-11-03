@php
    $editing = $course->exists;
    $input = 'mt-2 min-h-12 w-full rounded-xl border border-border bg-surface px-4';
@endphp

<x-layouts.learning :title="($editing ? __('Edit course') : __('New course')).__(' | CoMiC Learning Centre')" :description="__('Course editor for the CoMiC Learning Centre.')">
    <x-site.section>
        @include('learning.partials.subnav')
        @include('learning.partials.alerts')
        <h1 class="text-3xl font-semibold">{{ $editing ? __('Edit course') : __('New course') }}</h1>

        <form method="POST" action="{{ $editing ? route('learning.admin.courses.update', $course) : route('learning.admin.courses.store') }}" class="mt-8 grid max-w-3xl gap-5">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            <div>
                <label for="title" class="text-sm font-medium">{{ __('Title') }}</label>
                <input id="title" name="title" required maxlength="180" value="{{ old('title', $course->title) }}" class="{{ $input }}">
            </div>
            <div>
                <label for="summary" class="text-sm font-medium">{{ __('Summary') }}</label>
                <textarea id="summary" name="summary" rows="2" maxlength="500" class="{{ $input }} py-3">{{ old('summary', $course->summary) }}</textarea>
            </div>
            <div>
                <label for="description" class="text-sm font-medium">{{ __('Description') }}</label>
                <textarea id="description" name="description" rows="5" class="{{ $input }} py-3">{{ old('description', $course->description) }}</textarea>
            </div>
            <div>
                <label for="programme_label" class="text-sm font-medium">{{ __('Programme') }}</label>
                <input id="programme_label" name="programme_label" maxlength="180" value="{{ old('programme_label', $course->programme_label) }}" class="{{ $input }}">
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="delivery_mode" class="text-sm font-medium">{{ __('Delivery') }}</label>
                    <select id="delivery_mode" name="delivery_mode" class="{{ $input }}">
                        @foreach (\App\Enums\Learning\DeliveryMode::cases() as $mode)
                            <option value="{{ $mode->value }}" @selected(old('delivery_mode', $course->delivery_mode?->value ?? 'online') === $mode->value)>{{ $mode->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" class="text-sm font-medium">{{ __('Status') }}</label>
                    <select id="status" name="status" class="{{ $input }}">
                        @foreach (['draft' => 'Draft', 'published' => 'Published'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $course->status?->value === 'archived' ? 'published' : ($course->status?->value ?? 'draft')) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="price_amount" class="text-sm font-medium">{{ __('Paid course price') }}</label>
                    <input id="price_amount" name="price_amount" type="number" min="0" value="{{ old('price_amount', $course->price_amount ?? 0) }}" class="{{ $input }}">
                    <label class="mt-3 flex items-center gap-2 text-sm">
                        <input type="checkbox" name="is_paid" value="1" @checked(old('is_paid', $course->is_paid ?? false))>
                        {{ __('This is an optional paid course. Leave the price at 0 until it is confirmed.') }}
                    </label>
                </div>
                <div>
                    <label for="duration_hours" class="text-sm font-medium">{{ __('Duration (hours)') }}</label>
                    <input id="duration_hours" name="duration_hours" type="number" min="1" max="500" value="{{ old('duration_hours', $course->duration_hours) }}" class="{{ $input }}">
                </div>
                <div>
                    <label for="category_id" class="text-sm font-medium">{{ __('Category') }}</label>
                    <select id="category_id" name="category_id" class="{{ $input }}">
                        <option value="">{{ __('None') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $course->category_id) === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="new_category_name" class="text-sm font-medium">{{ __('Or new category') }}</label>
                    <input id="new_category_name" name="new_category_name" value="{{ old('new_category_name') }}" class="{{ $input }}">
                </div>
                <div>
                    <label for="new_assessment_category_key" class="text-sm font-medium">{{ __('Assessment category key') }}</label>
                    <input id="new_assessment_category_key" name="new_assessment_category_key" value="{{ old('new_assessment_category_key') }}" pattern="[a-z0-9_-]*" class="{{ $input }}">
                </div>
            </div>
            <fieldset>
                <legend class="text-sm font-medium">{{ __('Tags') }}</legend>
                <div class="mt-3 grid gap-2">
                    @foreach ($tags as $tag)
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(collect(old('tags', $editing ? $course->tags->pluck('id')->all() : []))->contains($tag->id))>
                            {{ $tag->name }} @if ($tag->assessment_category_key) ({{ $tag->assessment_category_key }}) @endif
                        </label>
                    @endforeach
                </div>
            </fieldset>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="new_tag_name" class="text-sm font-medium">{{ __('New tag') }}</label>
                    <input id="new_tag_name" name="new_tag_name" value="{{ old('new_tag_name') }}" class="{{ $input }}">
                </div>
                <div>
                    <label for="new_tag_assessment_category_key" class="text-sm font-medium">{{ __('Tag assessment key') }}</label>
                    <input id="new_tag_assessment_category_key" name="new_tag_assessment_category_key" value="{{ old('new_tag_assessment_category_key') }}" pattern="[a-z0-9_-]*" class="{{ $input }}">
                </div>
            </div>

            <fieldset class="grid gap-4 rounded-2xl border border-border p-4">
                <legend class="px-2 text-sm font-medium">{{ __('Completion requirements') }}</legend>
                <div>
                    <label for="lessons_required_percent" class="text-sm font-medium">{{ __('Required lessons (%)') }}</label>
                    <input id="lessons_required_percent" name="lessons_required_percent" type="number" min="0" max="100" required value="{{ old('lessons_required_percent', $course->lessons_required_percent ?? 100) }}" class="{{ $input }}">
                </div>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="require_quiz_pass" value="1" @checked(old('require_quiz_pass', $course->require_quiz_pass))> {{ __('Require a passing quiz') }}</label>
                <div>
                    <label for="quiz_pass_score" class="text-sm font-medium">{{ __('Default quiz pass score') }}</label>
                    <input id="quiz_pass_score" name="quiz_pass_score" type="number" min="1" max="100" required value="{{ old('quiz_pass_score', $course->quiz_pass_score ?? 70) }}" class="{{ $input }}">
                </div>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="require_assignments" value="1" @checked(old('require_assignments', $course->require_assignments))> {{ __('Require graded assignments') }}</label>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="require_attendance" value="1" @checked(old('require_attendance', $course->require_attendance))> {{ __('Require attendance') }}</label>
                <div>
                    <label for="attendance_required_percent" class="text-sm font-medium">{{ __('Attendance (%)') }}</label>
                    <input id="attendance_required_percent" name="attendance_required_percent" type="number" min="0" max="100" value="{{ old('attendance_required_percent', $course->attendance_required_percent) }}" class="{{ $input }}">
                </div>
            </fieldset>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="church_id" class="text-sm font-medium">{{ __('Church id (optional)') }}</label>
                    <input id="church_id" name="church_id" type="number" min="1" value="{{ old('church_id', $course->church_id) }}" class="{{ $input }}">
                </div>
                <div>
                    <label for="hub_id" class="text-sm font-medium">{{ __('Regional hub id (optional)') }}</label>
                    <input id="hub_id" name="hub_id" type="number" min="1" value="{{ old('hub_id', $course->hub_id) }}" class="{{ $input }}">
                </div>
            </div>

            <div>
                <x-site.action-button>{{ $editing ? __('Update course') : __('Create course') }}</x-site.action-button>
            </div>
        </form>

        @if ($editing)
            <div class="mt-6 flex flex-wrap gap-3">
                @if ($course->status->value !== 'archived')
                    <form method="POST" action="{{ route('learning.admin.courses.archive', $course) }}">
                        @csrf
                        <x-site.action-button variant="outline">{{ __('Archive course') }}</x-site.action-button>
                    </form>
                @else
                    <form method="POST" action="{{ route('learning.admin.courses.restore', $course) }}">
                        @csrf
                        <x-site.action-button variant="outline">{{ __('Restore course') }}</x-site.action-button>
                    </form>
                @endif
                <x-site.action-link variant="outline" :href="route('learning.attendance.show', $course)">{{ __('Attendance') }}</x-site.action-link>
            </div>

            <div class="mt-12 grid gap-10 lg:grid-cols-2">
                <section>
                    <h2 class="text-xl font-semibold">{{ __('Lessons') }}</h2>
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach ($course->lessons as $lesson)
                            <li>{{ $lesson->title }} � {{ $lesson->type->label() }}</li>
                        @endforeach
                    </ul>
                    <form method="POST" action="{{ route('learning.admin.lessons.store', $course) }}" enctype="multipart/form-data" class="mt-4 grid gap-3">
                        @csrf
                        <input name="title" required placeholder="{{ __('Lesson title') }}" class="{{ $input }}">
                        <select name="type" class="{{ $input }}">
                            @foreach (\App\Enums\Learning\LessonType::cases() as $type)
                                <option value="{{ $type->value }}">{{ $type->label() }}</option>
                            @endforeach
                        </select>
                        <input name="video_url" placeholder="{{ __('Video URL, leave blank for a placeholder') }}" class="{{ $input }}">
                        <textarea name="body" rows="3" placeholder="{{ __('Lesson notes') }}" class="{{ $input }} py-3"></textarea>
                        <input type="hidden" name="is_required" value="0">
                        <label class="text-sm"><input type="checkbox" name="is_required" value="1" checked> {{ __('Required') }}</label>
                        <input name="resource_title" placeholder="{{ __('PDF title') }}" class="{{ $input }}">
                        <input type="file" name="resource_file" accept="application/pdf">
                        <x-site.action-button variant="secondary">{{ __('Add lesson') }}</x-site.action-button>
                    </form>
                </section>

                <section>
                    <h2 class="text-xl font-semibold">{{ __('Quizzes') }}</h2>
                    @foreach ($course->quizzes as $quiz)
                        <div class="mt-4 rounded-2xl border border-border p-4">
                            <p class="font-medium">{{ $quiz->title }} {{ __('� pass') }} {{ $quiz->pass_score }}%</p>
                            <ul class="mt-2 list-disc pl-5 text-sm">
                                @foreach ($quiz->questions as $question)
                                    <li>{{ $question->prompt }}</li>
                                @endforeach
                            </ul>
                            <form method="POST" action="{{ route('learning.admin.questions.store', $quiz) }}" class="mt-3 grid gap-2">
                                @csrf
                                <textarea name="prompt" required placeholder="{{ __('Question') }}" class="{{ $input }} py-3"></textarea>
                                <textarea name="options" required placeholder="{{ __('One option per line') }}" class="{{ $input }} py-3"></textarea>
                                <input name="correct_option" type="number" min="1" value="1" required class="{{ $input }}" aria-label="{{ __('Correct option number') }}">
                                <x-site.action-button variant="secondary">{{ __('Add question') }}</x-site.action-button>
                            </form>
                        </div>
                    @endforeach
                    <form method="POST" action="{{ route('learning.admin.quizzes.store', $course) }}" class="mt-4 grid gap-3">
                        @csrf
                        <input name="title" required placeholder="{{ __('Quiz title') }}" value="Knowledge check" class="{{ $input }}">
                        <input name="pass_score" type="number" min="1" max="100" value="{{ $course->quiz_pass_score }}" required class="{{ $input }}">
                        <input type="hidden" name="is_required" value="0">
                        <label class="text-sm"><input type="checkbox" name="is_required" value="1" checked> {{ __('Required') }}</label>
                        <x-site.action-button variant="secondary">{{ __('Add quiz') }}</x-site.action-button>
                    </form>
                </section>

                <section>
                    <h2 class="text-xl font-semibold">{{ __('Assignments') }}</h2>
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach ($course->assignments as $assignment)
                            <li>{{ $assignment->title }} {{ __('� max') }} {{ $assignment->max_score }}</li>
                        @endforeach
                    </ul>
                    <form method="POST" action="{{ route('learning.admin.assignments.store', $course) }}" class="mt-4 grid gap-3">
                        @csrf
                        <input name="title" required placeholder="{{ __('Assignment title') }}" class="{{ $input }}">
                        <textarea name="instructions" rows="3" placeholder="{{ __('Instructions') }}" class="{{ $input }} py-3"></textarea>
                        <input name="max_score" type="number" min="1" value="100" required class="{{ $input }}">
                        <input type="hidden" name="is_required" value="0">
                        <label class="text-sm"><input type="checkbox" name="is_required" value="1" checked> {{ __('Required') }}</label>
                        <x-site.action-button variant="secondary">{{ __('Add assignment') }}</x-site.action-button>
                    </form>

                    @isset($submissions)
                        <h3 class="mt-6 font-medium">{{ __('Submissions') }}</h3>
                        @foreach ($submissions as $submission)
                            <form method="POST" action="{{ route('learning.submissions.grade', $submission) }}" class="mt-3 flex flex-wrap items-end gap-3 text-sm">
                                @csrf
                                <div>
                                    <p>{{ $submission->enrollment->user->name }} � {{ $submission->assignment->title }}</p>
                                    <p class="text-muted-foreground">{{ \Illuminate\Support\Str::limit($submission->body, 120) }}</p>
                                </div>
                                <input name="score" type="number" min="0" max="{{ $submission->assignment->max_score }}" value="{{ $submission->score }}" required class="{{ $input }} w-28" aria-label="{{ __('Score') }}">
                                <x-site.action-button variant="outline">{{ __('Grade') }}</x-site.action-button>
                            </form>
                        @endforeach
                    @endisset
                </section>

                <section>
                    <h2 class="text-xl font-semibold">{{ __('Trainers') }}</h2>
                    <form method="POST" action="{{ route('learning.admin.courses.trainers', $course) }}" class="mt-4 grid gap-2">
                        @csrf
                        @method('PUT')
                        @foreach ($trainers as $trainer)
                            <label class="flex items-center gap-2 text-sm">
                                <input type="checkbox" name="trainer_ids[]" value="{{ $trainer->id }}" @checked($course->trainers->contains('id', $trainer->id))>
                                {{ $trainer->name }} @unless ($trainer->is_active) {{ __('(inactive)') }} @endunless
                            </label>
                        @endforeach
                        <x-site.action-button variant="secondary">{{ __('Save trainers') }}</x-site.action-button>
                    </form>
                </section>
            </div>
        @endif
    </x-site.section>
</x-layouts.learning>
