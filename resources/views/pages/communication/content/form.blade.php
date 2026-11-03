@php
    $editing = $item !== null;
@endphp

<x-communication.layout :title="$editing ? __('Edit content') : __('New content idea')" :user="$user" :groups="$groups">
    <x-ui.page-header :title="$editing ? __('Edit content') : __('New content idea')" :description="__('Start as an idea. The workflow moves it through draft, review, approval, scheduling, publishing, and analytics.')" />

    <x-ui.card :title="__('Content')">
        <form method="POST" action="{{ $editing ? route('communication.content.update', $item) : route('communication.content.store') }}" class="grid gap-4">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            <x-ui.input name="title" :label="__('Title')" :value="old('title', $item->title ?? '')" required />
            <x-ui.input name="channel" :label="__('Channel')" :value="old('channel', $item->channel ?? '')" required />
            <x-ui.input name="audience" :label="__('Audience')" :value="old('audience', $item->audience ?? '')" />
            <x-ui.textarea name="summary" :label="__('Summary')" rows="2">{{ old('summary', $item->summary ?? '') }}</x-ui.textarea>
            <x-ui.textarea name="body" :label="__('Body')" rows="6">{{ old('body', $item->body ?? '') }}</x-ui.textarea>
            <x-ui.input type="datetime-local" name="scheduled_for" :label="__('Proposed publish time')" :value="old('scheduled_for', isset($item) ? $item->scheduled_for?->format('Y-m-d\TH:i') : '')" />

            <x-ui.select name="communication_project_id" :label="__('Communication project')">
                <option value="">{{ __('No project') }}</option>
                @foreach ($projects as $project)
                    <option value="{{ $project->id }}" @selected((string) old('communication_project_id', $item->communication_project_id ?? '') === (string) $project->id)>
                        {{ $project->name }}
                    </option>
                @endforeach
            </x-ui.select>

            @if ($allowPlatform || $churches->count() > 1)
                <x-ui.select name="church_id" :label="__('Church')">
                    @if ($allowPlatform)
                        <option value="">{{ __('Platform') }}</option>
                    @endif
                    @foreach ($churches as $church)
                        <option value="{{ $church->id }}" @selected((string) old('church_id', $item->church_id ?? '') === (string) $church->id)>{{ $church->name }}</option>
                    @endforeach
                </x-ui.select>
            @endif

            <x-ui.input type="number" name="hub_id" :label="__('Hub link')" :value="old('hub_id', $item->hub_id ?? '')" />

            @if ($editing && $item->status === App\Communication\ContentStatus::Analytics)
                <x-ui.textarea name="analytics_notes" :label="__('Analytics notes')" rows="3">{{ old('analytics_notes', $item->analytics_notes) }}</x-ui.textarea>
            @endif

            <div class="flex flex-wrap gap-3">
                <x-ui.button type="submit">{{ $editing ? __('Save content') : __('Save idea') }}</x-ui.button>
                <x-ui.button href="{{ $editing ? route('communication.content.show', $item) : route('communication.content.index') }}" variant="outline">{{ __('Cancel') }}</x-ui.button>
            </div>
        </form>
    </x-ui.card>
</x-communication.layout>
