<x-layouts.dashboard
    title="CoMiC assessment settings | ME2 Foundation"
    description="Configure levels, categories, questions, scale, weights, and thresholds."
    role="Administrator"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        title="CoMiC assessment settings"
        description="Scoring uses these levels, weights, scale labels, and thresholds. Changes apply to assessments completed after they are saved."
    >
        <div class="flex flex-wrap gap-2 pt-3">
            <x-ui.button :href="route('portal.admin.comic.rules.index')" variant="outline">Recommendation rules</x-ui.button>
            <x-ui.button :href="route('portal.admin.comic.interventions.rules.index')" variant="outline">Intervention rules</x-ui.button>
            <x-ui.button :href="route('portal.admin.comic.assessments.index')" variant="outline">Church assessments</x-ui.button>
        </div>
    </x-ui.page-header>

    @if ($errors->any())
        <x-ui.alert variant="danger">{{ $errors->first() }}</x-ui.alert>
    @endif

    <x-ui.card title="Score thresholds">
        <form method="POST" action="{{ route('portal.admin.comic.thresholds.update') }}" class="space-y-4">
            @csrf
            @method('PUT')
            @foreach ($thresholds as $threshold)
                <div class="grid gap-3 border-b border-border pb-4 md:grid-cols-4">
                    <x-ui.input :name="'thresholds['.$threshold->key->value.'][label]'" label="Label" :value="$threshold->label" />
                    <x-ui.select :name="'thresholds['.$threshold->key->value.'][comparison]'" label="Comparison">
                        @foreach ($comparisons as $comparison)
                            <option value="{{ $comparison->value }}" @selected($threshold->comparison === $comparison)>{{ $comparison->label() }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.input :name="'thresholds['.$threshold->key->value.'][score]'" type="number" step="0.01" label="Score" :value="$threshold->score" />
                    <x-ui.input :name="'thresholds['.$threshold->key->value.'][description]'" label="Description" :value="$threshold->description" />
                </div>
            @endforeach
            <x-ui.button type="submit">Save thresholds</x-ui.button>
        </form>
    </x-ui.card>

    <x-ui.card title="Scale">
        <div class="space-y-4">
            @foreach ($scale as $option)
                <form method="POST" action="{{ route('portal.admin.comic.scale.update', $option) }}" class="grid gap-3 border-b border-border pb-4 md:grid-cols-5">
                    @csrf
                    @method('PUT')
                    <x-ui.input name="value" type="number" step="0.01" label="Value" :value="$option->value" />
                    <x-ui.input name="label" label="Label" :value="$option->label" />
                    <x-ui.input name="description" label="Description" :value="$option->description" />
                    <x-ui.input name="sort_order" type="number" label="Order" :value="$option->sort_order" />
                    <div class="flex items-end gap-2">
                        <x-ui.button type="submit" size="sm" variant="outline">Save</x-ui.button>
                    </div>
                </form>
                <form method="POST" action="{{ route('portal.admin.comic.scale.destroy', $option) }}" class="-mt-2 mb-4">
                    @csrf
                    @method('DELETE')
                    <x-ui.button type="submit" size="sm" variant="ghost">Remove {{ $option->label }}</x-ui.button>
                </form>
            @endforeach
        </div>
        <form method="POST" action="{{ route('portal.admin.comic.scale.store') }}" class="mt-4 grid gap-3 md:grid-cols-4">
            @csrf
            <x-ui.input name="value" type="number" step="0.01" label="Value" />
            <x-ui.input name="label" label="Label" />
            <x-ui.input name="description" label="Description" />
            <x-ui.input name="sort_order" type="number" label="Order" value="0" />
            <x-ui.button type="submit">Add scale option</x-ui.button>
        </form>
    </x-ui.card>

    <x-ui.card title="Levels">
        <ul class="space-y-3 text-sm">
            @foreach ($levels as $level)
                <li class="flex flex-wrap items-center justify-between gap-3">
                    <span>{{ $level->name }} · weight {{ $level->weight }} · {{ $level->categories_count }} categories</span>
                    <x-ui.button :href="route('portal.admin.comic.levels.show', $level)" size="sm" variant="outline">Edit</x-ui.button>
                </li>
            @endforeach
        </ul>
        <form method="POST" action="{{ route('portal.admin.comic.levels.store') }}" class="mt-6 grid gap-3 md:grid-cols-2">
            @csrf
            <x-ui.input name="name" label="New level name" required />
            <x-ui.input name="slug" label="Slug" />
            <x-ui.input name="weight" type="number" step="0.01" label="Weight" value="1" required />
            <x-ui.input name="sort_order" type="number" label="Order" value="0" required />
            <input type="hidden" name="is_active" value="1">
            <x-ui.button type="submit">Add level</x-ui.button>
        </form>
    </x-ui.card>
</x-layouts.dashboard>
