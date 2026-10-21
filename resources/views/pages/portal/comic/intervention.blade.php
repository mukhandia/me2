<x-layouts.dashboard
    :title="__('Intervention | ME2 Foundation')"
    :description="__('Track one CoMiC intervention.')"
    :role="$user->role->portalLabel()"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header :title="$intervention->name" :description="$intervention->church->name ?? __('Church')">
        <x-ui.button :href="$backRoute" variant="outline">{{ __('Back to the plan') }}</x-ui.button>
    </x-ui.page-header>

    <x-ui.card :title="__('Intervention')">
        @if ($canEdit)
            <form method="POST" action="{{ route($updateRoute, $intervention) }}" class="grid gap-3 md:grid-cols-2">
                @csrf
                @method('PUT')
                <div class="md:col-span-2">
                    <x-ui.textarea name="problem" :label="__('Problem identified')" required>{{ old('problem', $intervention->problem) }}</x-ui.textarea>
                </div>
                <div class="md:col-span-2">
                    <x-ui.textarea name="objective" :label="__('Objective')" required>{{ old('objective', $intervention->objective) }}</x-ui.textarea>
                </div>
                <div class="md:col-span-2">
                    <x-ui.textarea name="recommended_action" :label="__('Recommended action')" required>{{ old('recommended_action', $intervention->recommended_action) }}</x-ui.textarea>
                </div>
                <x-ui.input name="responsible" :label="__('Responsible person or team')" :value="old('responsible', $intervention->responsible)" required />
                <x-ui.input name="estimated_duration" :label="__('Estimated duration')" :value="old('estimated_duration', $intervention->estimated_duration)" required />
                <div class="md:col-span-2">
                    <x-ui.textarea name="required_resources" :label="__('Required resources')" required>{{ old('required_resources', $intervention->required_resources) }}</x-ui.textarea>
                </div>
                <x-ui.input name="priority_level" :label="__('Priority level')" :value="old('priority_level', $intervention->priority_level)" required />
                <x-ui.select name="status" :label="__('Progress status')">
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(old('status', $intervention->status->value) === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </x-ui.select>
                <div class="md:col-span-2">
                    <x-ui.textarea name="target_outcome" :label="__('Target outcome')" required>{{ old('target_outcome', $intervention->target_outcome) }}</x-ui.textarea>
                </div>
                <x-ui.input name="review_date" type="date" :label="__('Review date')" :value="old('review_date', optional($intervention->review_date)->format('Y-m-d'))" />
                <div class="md:col-span-2">
                    <x-ui.button type="submit">{{ __('Save intervention') }}</x-ui.button>
                </div>
            </form>
        @else
            <dl class="grid gap-3 text-sm md:grid-cols-2">
                <div><dt class="text-muted-foreground">{{ __('Problem') }}</dt><dd>{{ $intervention->problem }}</dd></div>
                <div><dt class="text-muted-foreground">{{ __('Objective') }}</dt><dd>{{ $intervention->objective }}</dd></div>
                <div><dt class="text-muted-foreground">{{ __('Action') }}</dt><dd>{{ $intervention->recommended_action }}</dd></div>
                <div><dt class="text-muted-foreground">{{ __('Responsible') }}</dt><dd>{{ $intervention->responsible }}</dd></div>
                <div><dt class="text-muted-foreground">{{ __('Resources') }}</dt><dd>{{ $intervention->required_resources }}</dd></div>
                <div><dt class="text-muted-foreground">{{ __('Duration') }}</dt><dd>{{ $intervention->estimated_duration }}</dd></div>
                <div><dt class="text-muted-foreground">{{ __('Priority') }}</dt><dd>{{ $intervention->priority_level }}</dd></div>
                <div><dt class="text-muted-foreground">{{ __('Status') }}</dt><dd>{{ $intervention->status->label() }}</dd></div>
                <div><dt class="text-muted-foreground">{{ __('Outcome') }}</dt><dd>{{ $intervention->target_outcome }}</dd></div>
                <div><dt class="text-muted-foreground">{{ __('Review date') }}</dt><dd>{{ optional($intervention->review_date)->format('d M Y') ?? '—' }}</dd></div>
            </dl>
        @endif
    </x-ui.card>
</x-layouts.dashboard>
