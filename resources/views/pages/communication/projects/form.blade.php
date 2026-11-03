@php
    $editing = $project !== null;
    $source = $project ?? $template;
@endphp

<x-communication.layout :title="$editing ? __('Edit project') : __('New project')" :user="$user" :groups="$groups">
    <x-ui.page-header
        :title="$editing ? 'Edit '.$project->name : 'New communication project'"
        :description="__('Capture the objective, audience, message, channels, content plan, team, timeline, budget, indicators, and results.')"
    />

    @if (! $editing && $templates->isNotEmpty())
        <div class="flex flex-wrap gap-2">
            @foreach ($templates as $option)
                <x-ui.button href="{{ route('communication.projects.create', ['template' => $option->slug]) }}" variant="outline" size="sm">{{ $option->name }}</x-ui.button>
            @endforeach
        </div>
    @endif

    <x-ui.card :title="$editing ? __('Project details') : __('Project details')">
        <form method="POST" action="{{ $editing ? route('communication.projects.update', $project) : route('communication.projects.store') }}" class="grid gap-4">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            @if ($template && ! $editing)
                <input type="hidden" name="template_id" value="{{ $template->id }}">
            @endif

            <x-ui.input name="name" :label="__('Project name')" :value="old('name', $source->name ?? '')" required />
            <x-ui.textarea name="campaign_objective" :label="__('Campaign objective')" rows="3">{{ old('campaign_objective', $source->campaign_objective ?? '') }}</x-ui.textarea>
            <x-ui.textarea name="target_audience" :label="__('Target audience')" rows="2">{{ old('target_audience', $source->target_audience ?? '') }}</x-ui.textarea>
            <x-ui.textarea name="key_message" :label="__('Key message')" rows="2">{{ old('key_message', $source->key_message ?? '') }}</x-ui.textarea>

            <fieldset class="space-y-2">
                <legend class="text-sm font-medium">{{ __('Communication channels') }}</legend>
                @php
                    $selectedChannels = old('communication_channels', $source->communication_channels ?? []);
                @endphp
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach (App\Communication\Channels::options() as $channel)
                        <label class="flex min-h-11 items-center gap-2 text-sm">
                            <input type="checkbox" name="communication_channels[]" value="{{ $channel }}" @checked(in_array($channel, $selectedChannels, true))>
                            {{ $channel }}
                        </label>
                    @endforeach
                </div>
                <x-ui.input name="additional_channels" :label="__('Other channels')" :hint="__('Separate extra channels with commas.')" :value="old('additional_channels')" />
                @error('communication_channels')
                    <p class="text-xs text-destructive" role="alert">{{ $message }}</p>
                @enderror
            </fieldset>

            <x-ui.textarea name="content_plan" :label="__('Content plan')" rows="5">{{ old('content_plan', $source->content_plan ?? '') }}</x-ui.textarea>
            <x-ui.textarea name="responsible_team" :label="__('Responsible team')" rows="2">{{ old('responsible_team', $source->responsible_team ?? '') }}</x-ui.textarea>

            <div class="grid gap-4 sm:grid-cols-2">
                <x-ui.input type="date" name="timeline_start" :label="__('Timeline start')" :value="old('timeline_start', isset($project) ? $project->timeline_start?->toDateString() : '')" />
                <x-ui.input type="date" name="timeline_end" :label="__('Timeline end')" :value="old('timeline_end', isset($project) ? $project->timeline_end?->toDateString() : '')" />
            </div>
            <x-ui.textarea name="timeline_notes" :label="__('Timeline notes')" rows="2">{{ old('timeline_notes', $source->timeline_notes ?? '') }}</x-ui.textarea>

            <div class="grid gap-4 sm:grid-cols-2">
                <x-ui.input type="number" name="budget_amount" :label="__('Budget amount')" min="0" step="0.01" :value="old('budget_amount', $project->budget_amount ?? '')" />
                <x-ui.input name="budget_currency" :label="__('Currency')" maxlength="3" :value="old('budget_currency', $project->budget_currency ?? __('KES'))" />
            </div>
            <x-ui.textarea name="budget_notes" :label="__('Budget notes')" rows="2">{{ old('budget_notes', $source->budget_notes ?? '') }}</x-ui.textarea>

            <x-ui.textarea name="performance_indicators_text" :label="__('Performance indicators')" :hint="__('One indicator on each line.')" rows="4">{{ old('performance_indicators_text', implode("\n", old('performance_indicators', $source->performance_indicators ?? []))) }}</x-ui.textarea>
            <x-ui.textarea name="results" :label="__('Results')" rows="3">{{ old('results', $project->results ?? '') }}</x-ui.textarea>

            <x-ui.select name="status" :label="__('Status')">
                @foreach (App\Communication\ProjectStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected(old('status', $project->status->value ?? 'planning') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </x-ui.select>

            @if ($allowPlatform || $churches->count() > 1)
                <x-ui.select name="church_id" :label="__('Church')">
                    @if ($allowPlatform)
                        <option value="">{{ __('Platform') }}</option>
                    @endif
                    @foreach ($churches as $church)
                        <option value="{{ $church->id }}" @selected((string) old('church_id', $project->church_id ?? '') === (string) $church->id)>{{ $church->name }}</option>
                    @endforeach
                </x-ui.select>
            @endif

            @if (App\Communication\HubLocator::model())
                <x-ui.input type="number" name="hub_id" :label="__('Hub')" :value="old('hub_id', $project->hub_id ?? '')" />
            @else
                <x-ui.input type="number" name="hub_id" :label="__('Hub link')" :hint="__('Optional. Used when a hub is linked to this project.')" :value="old('hub_id', $project->hub_id ?? '')" />
            @endif

            <div class="flex flex-wrap gap-3">
                <x-ui.button type="submit">{{ $editing ? __('Save project') : __('Create project') }}</x-ui.button>
                <x-ui.button href="{{ route('communication.projects.index') }}" variant="outline">{{ __('Cancel') }}</x-ui.button>
            </div>
        </form>
    </x-ui.card>
</x-communication.layout>
