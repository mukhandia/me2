<x-layouts.site title="Manage courses | CoMiC Learning Centre" description="Create, edit, and archive CoMiC Learning Centre courses.">
    <x-site.section>
        @include('learning.partials.subnav')
        @include('learning.partials.alerts')
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h1 class="text-3xl font-semibold">Courses</h1>
            <x-site.action-link :href="route('learning.admin.courses.create')">New course</x-site.action-link>
        </div>
        <div class="mt-8 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-border text-muted-foreground">
                        <th class="py-3 pr-4">Title</th>
                        <th class="py-3 pr-4">Status</th>
                        <th class="py-3 pr-4">Registered</th>
                        <th class="py-3 pr-4">Completed</th>
                        <th class="py-3">Assessment</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($courses as $course)
                        <tr class="border-b border-border">
                            <td class="py-3 pr-4"><a class="text-primary" href="{{ route('learning.admin.courses.edit', $course) }}">{{ $course->title }}</a></td>
                            <td class="py-3 pr-4">{{ $course->status->label() }}</td>
                            <td class="py-3 pr-4">{{ $course->enrollments_count }}</td>
                            <td class="py-3 pr-4">{{ $course->completed_enrollments_count }}</td>
                            <td class="py-3">{{ $course->category?->assessment_category_key ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-site.section>
</x-layouts.site>
