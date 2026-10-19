<x-layouts.dashboard
    title="{{ $level->name }} | CoMiC assessment"
    description="Edit a CoMiC level, its categories, and its questions."
    role="Administrator"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header :title="$level->name" description="Weights change how this level and its categories contribute to the CoMiC score.">
        <x-ui.button :href="route('portal.admin.comic.framework')" variant="outline">All settings</x-ui.button>
    </x-ui.page-header>

    @if ($errors->any())
        <x-ui.alert variant="danger">{{ $errors->first() }}</x-ui.alert>
    @endif

    <x-ui.card title="Level">
        <form method="POST" action="{{ route('portal.admin.comic.levels.update', $level) }}" class="grid gap-3 md:grid-cols-2">
            @csrf
            @method('PUT')
            <x-ui.input name="name" label="Name" :value="$level->name" required />
            <x-ui.input name="slug" label="Slug" :value="$level->slug" />
            <x-ui.input name="weight" type="number" step="0.01" label="Weight" :value="$level->weight" required />
            <x-ui.input name="sort_order" type="number" label="Order" :value="$level->sort_order" required />
            <x-ui.input name="description" label="Description" :value="$level->description" />
            <input type="hidden" name="is_active" value="0">
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($level->is_active)> Active</label>
            <x-ui.button type="submit">Save level</x-ui.button>
        </form>
    </x-ui.card>

    @foreach ($level->categories as $category)
        <x-ui.card :title="$category->name">
            <form method="POST" action="{{ route('portal.admin.comic.categories.update', $category) }}" class="grid gap-3 md:grid-cols-2">
                @csrf
                @method('PUT')
                <input type="hidden" name="comic_level_id" value="{{ $level->id }}">
                <x-ui.input name="name" label="Name" :value="$category->name" required />
                <x-ui.input name="slug" label="Slug" :value="$category->slug" />
                <x-ui.input name="weight" type="number" step="0.01" label="Weight" :value="$category->weight" required />
                <x-ui.input name="sort_order" type="number" label="Order" :value="$category->sort_order" required />
                <x-ui.input name="description" label="Description" :value="$category->description" />
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($category->is_active)> Active</label>
                <input type="hidden" name="is_technology_readiness" value="0">
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_technology_readiness" value="1" @checked($category->is_technology_readiness)> Technology readiness measure</label>
                <x-ui.button type="submit" size="sm">Save category</x-ui.button>
            </form>

            <div class="mt-6 space-y-4">
                @foreach ($category->questions as $question)
                    <form method="POST" action="{{ route('portal.admin.comic.questions.update', $question) }}" class="grid gap-3 rounded-xl border border-border p-4">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="comic_category_id" value="{{ $category->id }}">
                        <x-ui.input name="prompt" label="Question" :value="$question->prompt" required />
                        <x-ui.input name="help_text" label="Help text" :value="$question->help_text" />
                        <div class="grid gap-3 md:grid-cols-2">
                            <x-ui.input name="weight" type="number" step="0.01" label="Weight" :value="$question->weight" required />
                            <x-ui.input name="sort_order" type="number" label="Order" :value="$question->sort_order" required />
                        </div>
                        <input type="hidden" name="is_active" value="0">
                        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($question->is_active)> Active</label>
                        <x-ui.button type="submit" size="sm" variant="outline">Save question</x-ui.button>
                    </form>
                @endforeach
            </div>

            <form method="POST" action="{{ route('portal.admin.comic.questions.store') }}" class="mt-4 grid gap-3">
                @csrf
                <input type="hidden" name="comic_category_id" value="{{ $category->id }}">
                <x-ui.input name="prompt" label="New question" required />
                <div class="grid gap-3 md:grid-cols-2">
                    <x-ui.input name="weight" type="number" step="0.01" label="Weight" value="1" required />
                    <x-ui.input name="sort_order" type="number" label="Order" value="0" required />
                </div>
                <input type="hidden" name="is_active" value="1">
                <x-ui.button type="submit" variant="outline">Add question</x-ui.button>
            </form>
        </x-ui.card>
    @endforeach

    <x-ui.card title="Add category">
        <form method="POST" action="{{ route('portal.admin.comic.categories.store') }}" class="grid gap-3 md:grid-cols-2">
            @csrf
            <input type="hidden" name="comic_level_id" value="{{ $level->id }}">
            <x-ui.input name="name" label="Name" required />
            <x-ui.input name="slug" label="Slug" />
            <x-ui.input name="weight" type="number" step="0.01" label="Weight" value="1" required />
            <x-ui.input name="sort_order" type="number" label="Order" value="0" required />
            <x-ui.input name="description" label="Description" />
            <input type="hidden" name="is_active" value="1">
            <input type="hidden" name="is_technology_readiness" value="0">
            <x-ui.button type="submit">Add category</x-ui.button>
        </form>
    </x-ui.card>
</x-layouts.dashboard>
