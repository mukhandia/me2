<x-ui.input name="code" :label="__('Code')" :value="old('code', $rule?->code ?? '')" required />
<x-ui.select name="source" :label="__('Applies to')">
    @foreach ($sources as $source)
        <option value="{{ $source->value }}" @selected(old('source', $rule?->source?->value ?? 'both') === $source->value)>{{ $source->label() }}</option>
    @endforeach
</x-ui.select>
<x-ui.select name="comic_category_id" :label="__('Category')">
    <option value="">{{ __('Any category') }}</option>
    @foreach ($categories as $category)
        <option value="{{ $category->id }}" @selected((string) old('comic_category_id', $rule?->comic_category_id ?? '') === (string) $category->id)>{{ $category->name }}</option>
    @endforeach
</x-ui.select>
<x-ui.select name="comic_level_id" :label="__('Level')">
    <option value="">{{ __('Any level') }}</option>
    @foreach ($levels as $level)
        <option value="{{ $level->id }}" @selected((string) old('comic_level_id', $rule?->comic_level_id ?? '') === (string) $level->id)>{{ $level->name }}</option>
    @endforeach
</x-ui.select>
<x-ui.input name="min_score" type="number" step="0.01" :label="__('Minimum score')" :value="old('min_score', $rule?->min_score ?? '')" />
<x-ui.input name="max_score" type="number" step="0.01" :label="__('Maximum score')" :value="old('max_score', $rule?->max_score ?? '')" />
<x-ui.input name="priority_level" :label="__('Priority level')" :value="old('priority_level', $rule?->priority_level ?? __('High'))" required />
<x-ui.input name="estimated_duration" :label="__('Estimated duration')" :value="old('estimated_duration', $rule?->estimated_duration ?? '')" required />
<x-ui.input name="review_after_days" type="number" :label="__('Review after (days)')" :value="old('review_after_days', $rule?->review_after_days ?? 90)" required />
<x-ui.input name="sort_order" type="number" :label="__('Sort order')" :value="old('sort_order', $rule?->sort_order ?? 0)" />
<x-ui.input name="responsible" :label="__('Responsible person or team')" :value="old('responsible', $rule?->responsible ?? '')" required />
<div class="md:col-span-2">
    <x-ui.textarea name="problem" :label="__('Problem identified')" required>{{ old('problem', $rule?->problem ?? '') }}</x-ui.textarea>
</div>
<div class="md:col-span-2">
    <x-ui.textarea name="objective" :label="__('Objective')" required>{{ old('objective', $rule?->objective ?? '') }}</x-ui.textarea>
</div>
<div class="md:col-span-2">
    <x-ui.textarea name="recommended_action" :label="__('Recommended action')" required>{{ old('recommended_action', $rule?->recommended_action ?? '') }}</x-ui.textarea>
</div>
<div class="md:col-span-2">
    <x-ui.textarea name="required_resources" :label="__('Required resources')" required>{{ old('required_resources', $rule?->required_resources ?? '') }}</x-ui.textarea>
</div>
<div class="md:col-span-2">
    <x-ui.textarea name="target_outcome" :label="__('Target outcome')" required>{{ old('target_outcome', $rule?->target_outcome ?? '') }}</x-ui.textarea>
</div>
<div>
    <input type="hidden" name="is_active" value="0">
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $rule?->is_active ?? true))>
        {{ __('Active') }}
    </label>
</div>
