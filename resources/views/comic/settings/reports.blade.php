<x-layouts.dashboard
    :title="(__('CoMiC report settings')).__(' | ME2 Foundation')"
    description="{{ __('Enable CoMiC report levels and titles.') }}"
    :role="__('CoMiC')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Report definitions')"
        :description="__('Reports stay anonymized. A disabled level is hidden from people who would otherwise be allowed to open it.')"
    />

    @if (session('status'))
        <p class="rounded-xl border border-border bg-card px-4 py-3 text-sm">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('comic.settings.reports.update') }}" class="space-y-4">
        @csrf
        @method('PUT')
        @foreach ($levels as $level)
            <x-ui.card :title="__($level['label'])">
                <label class="flex items-center gap-2 text-sm font-medium">
                    <input type="checkbox" name="reports[{{ $level['value'] }}][enabled]" value="1" class="size-4" @checked(old('reports.'.$level['value'].'.enabled', $level['enabled']))>
                    <span>{{ __('Include this report') }}</span>
                </label>
                <div class="mt-4">
                    <x-ui.input
                        :label="__('Title')"
                        :name="'reports['.$level['value'].'][title]'"
                        :value="old('reports.'.$level['value'].'.title', $level['title'])"
                        :hint="__('Leave blank to use the standard title.')"
                    />
                </div>
            </x-ui.card>
        @endforeach
        <x-ui.button type="submit">{{ __('Save report settings') }}</x-ui.button>
    </form>
</x-layouts.dashboard>
