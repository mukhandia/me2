<x-layouts.dashboard
    :title="__('Acceleration').' | ME2 Foundation'"
    :description="__('Edit CoMiC technology guidance.')"
    :role="__('CoMiC')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Acceleration technologies')"
        :description="__('Add a category or a technology. Published guidance appears on the public acceleration page.')"
    />

    @if (session('status'))
        <div class="mb-6"><x-ui.alert variant="success">{{ session('status') }}</x-ui.alert></div>
    @endif

    <div class="grid gap-8 lg:grid-cols-2">
        <x-ui.card :title="__('New category')">
            <form method="POST" action="{{ route('comic.acceleration.categories.store') }}" class="space-y-4">
                @csrf
                <x-ui.input :label="__('Name')" name="name" required />
                <x-ui.textarea :label="__('Summary')" name="summary" />
                <x-ui.input :label="__('Position')" name="position" type="number" value="0" min="0" />
                <label class="flex items-center gap-3 text-sm">
                    <input type="checkbox" name="is_active" value="1" checked>
                    {{ __('Active') }}
                </label>
                <x-ui.button type="submit">{{ __('Save category') }}</x-ui.button>
            </form>
        </x-ui.card>

        <x-ui.card :title="__('New technology')">
            <form method="POST" action="{{ route('comic.acceleration.technologies.store') }}" class="space-y-4">
                @csrf
                <x-ui.select :label="__('Category')" name="acceleration_category_id" required>
                    <option value="">{{ __('Select a category') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input :label="__('Name')" name="name" required />
                <x-ui.textarea :label="__('Summary')" name="summary" />
                <x-ui.textarea :label="__('Guidance')" name="body" />
                <x-ui.textarea :label="__('Applications, one per line')" name="applications" />
                <x-ui.input :label="__('Position')" name="position" type="number" value="0" min="0" />
                <label class="flex items-center gap-3 text-sm">
                    <input type="checkbox" name="is_published" value="1" checked>
                    {{ __('Published') }}
                </label>
                <x-ui.button type="submit">{{ __('Save technology') }}</x-ui.button>
            </form>
        </x-ui.card>
    </div>

    <div class="mt-10 space-y-8">
        @foreach ($categories as $category)
            <section class="rounded-2xl border border-border bg-card p-5">
                <h2 class="text-lg font-medium">{{ $category->name }}</h2>
                @if ($category->summary)
                    <p class="mt-1 text-sm text-muted-foreground">{{ $category->summary }}</p>
                @endif
                <ul class="mt-4 space-y-4">
                    @foreach ($category->technologies as $technology)
                        <li class="border-t border-border pt-4">
                            <form method="POST" action="{{ route('comic.acceleration.technologies.update', $technology) }}" class="space-y-3">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="acceleration_category_id" value="{{ $technology->acceleration_category_id }}">
                                <x-ui.input :label="__('Name')" name="name" :value="$technology->name" required />
                                <x-ui.textarea :label="__('Summary')" name="summary">{{ $technology->summary }}</x-ui.textarea>
                                <x-ui.textarea :label="__('Guidance')" name="body">{{ $technology->body }}</x-ui.textarea>
                                <x-ui.textarea :label="__('Applications, one per line')" name="applications">{{ implode("\n", $technology->applications ?? []) }}</x-ui.textarea>
                                <label class="flex items-center gap-3 text-sm">
                                    <input type="checkbox" name="is_published" value="1" @checked($technology->is_published)>
                                    {{ __('Published') }}
                                </label>
                                <x-ui.button type="submit" size="sm">{{ __('Update') }}</x-ui.button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
</x-layouts.dashboard>
