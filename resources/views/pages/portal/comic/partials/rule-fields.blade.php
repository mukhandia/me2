<x-ui.select name="kind" label="Kind">
    @foreach ($kinds as $option)
        <option value="{{ $option->value }}" @selected(old('kind', $rule->kind->value ?? '') === $option->value)>{{ $option->label() }}</option>
    @endforeach
</x-ui.select>
<x-ui.select name="comic_level_id" label="Level (optional)">
    <option value="">Any level</option>
    @foreach ($levels as $level)
        <option value="{{ $level->id }}" @selected((string) old('comic_level_id', $rule->comic_level_id ?? '') === (string) $level->id)>{{ $level->name }}</option>
    @endforeach
</x-ui.select>
<x-ui.select name="comic_category_id" label="Category (optional)">
    <option value="">Any category</option>
    @foreach ($categories as $category)
        <option value="{{ $category->id }}" @selected((string) old('comic_category_id', $rule->comic_category_id ?? '') === (string) $category->id)>{{ $category->name }}</option>
    @endforeach
</x-ui.select>
<x-ui.input name="title" label="Title" :value="old('title', $rule->title ?? '')" required />
<x-ui.input name="min_score" type="number" step="0.01" label="Minimum score" :value="old('min_score', $rule->min_score ?? 0)" required />
<x-ui.input name="max_score" type="number" step="0.01" label="Maximum score" :value="old('max_score', $rule->max_score ?? 5)" required />
<x-ui.input name="sort_order" type="number" label="Order" :value="old('sort_order', $rule->sort_order ?? 0)" required />
<label class="block space-y-2 text-sm">
    <span>What CoMiC delivers</span>
    <textarea name="body" rows="4" class="min-h-24 w-full rounded-xl border border-input bg-card px-4 py-3 text-sm" required>{{ old('body', $rule->body ?? '') }}</textarea>
</label>
<label class="block space-y-2 text-sm">
    <span>Where the church takes part</span>
    <textarea name="participation" rows="3" class="min-h-24 w-full rounded-xl border border-input bg-card px-4 py-3 text-sm" required>{{ old('participation', $rule->participation ?? '') }}</textarea>
</label>
<input type="hidden" name="is_active" value="0">
<label class="flex items-center gap-2 text-sm">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $rule->is_active ?? true))>
    Active
</label>
