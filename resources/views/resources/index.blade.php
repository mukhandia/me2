<x-geography.shell :title="__('Resource library')" :user="$user" :groups="$groups">
    <x-ui.page-header
        :title="__('Resource library')"
        :description="__('Search CoMiC resources by keyword, category, type, and tag. Downloads follow the access set for each resource.')"
    />

    <x-ui.card :title="__('Search and filter')">
        <form method="GET" action="{{ route('resources.index') }}" class="grid gap-4 md:grid-cols-4">
            <x-ui.input :label="__('Search')" name="q" :value="$filters['q']" />
            <x-ui.select :label="__('Category')" name="category">
                <option value="">{{ __('All categories') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($filters['category'] == $category->id)>{{ $category->name }}</option>
                @endforeach
            </x-ui.select>
            <x-ui.select :label="__('Type')" name="type">
                <option value="">{{ __('All types') }}</option>
                @foreach ($types as $value => $label)
                    <option value="{{ $value }}" @selected($filters['type'] === $value)>{{ $label }}</option>
                @endforeach
            </x-ui.select>
            <x-ui.input :label="__('Tag')" name="tag" :value="$filters['tag']" />
            <div class="md:col-span-4">
                <x-ui.button type="submit">{{ __('Apply') }}</x-ui.button>
            </div>
        </form>
    </x-ui.card>

    @if ($canManage)
        <x-ui.card :title="__('Add a category')">
            <form method="POST" action="{{ route('resources.categories.store') }}" class="flex flex-wrap items-end gap-3">
                @csrf
                <div class="w-full min-w-0 flex-1 sm:min-w-[16rem]">
                    <x-ui.input :label="__('Name')" name="name" required />
                </div>
                <x-ui.button type="submit">{{ __('Save category') }}</x-ui.button>
            </form>
        </x-ui.card>

        <x-ui.card :title="__('Add a resource')">
            <form method="POST" action="{{ route('resources.store') }}" enctype="multipart/form-data" class="grid gap-4 md:grid-cols-2">
                @csrf
                <x-ui.input :label="__('Title')" name="title" required />
                <x-ui.select :label="__('Category')" name="library_category_id" required>
                    <option value="">{{ __('Select a category') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select :label="__('Type')" name="type" required>
                    @foreach ($types as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select :label="__('Access')" name="access_mode" required>
                    @foreach (config('resources.access_modes') as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input :label="__('Tags')" name="tags" :hint="__('Comma-separated.')" />
                <x-ui.input :label="__('External URL')" name="external_url" type="url" />
                <x-ui.input :label="__('File')" name="file" type="file" />
                <div class="md:col-span-2">
                    <x-ui.textarea :label="__('Summary')" name="summary" />
                </div>
                <input type="hidden" name="is_published" value="1">
                <div class="md:col-span-2">
                    <x-ui.button type="submit">{{ __('Save resource') }}</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    @endif

    <div class="grid gap-4">
        @forelse ($resources as $resource)
            <x-ui.card>
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-display text-xl">
                            <a href="{{ route('resources.show', $resource) }}" class="hover:text-primary">{{ $resource->title }}</a>
                        </h2>
                        <p class="mt-1 text-sm text-muted-foreground">
                            {{ $resource->category?->name }} · {{ $types[$resource->type] ?? $resource->type }}
                        </p>
                        @if ($resource->summary)
                            <p class="mt-2 text-sm">{{ $resource->summary }}</p>
                        @endif
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($resource->tags as $tag)
                            <x-ui.badge>{{ $tag->name }}</x-ui.badge>
                        @endforeach
                    </div>
                </div>
            </x-ui.card>
        @empty
            <x-ui.alert>{{ __('No resources match this search.') }}</x-ui.alert>
        @endforelse
    </div>

    {{ $resources->links() }}
</x-geography.shell>
