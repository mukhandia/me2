@php
    $editing = $item !== null;
@endphp

<x-communication.layout :title="$editing ? 'Edit content' : 'New content idea'" :user="$user" :groups="$groups">
    <x-ui.page-header :title="$editing ? 'Edit content' : 'New content idea'" description="Start as an idea. The workflow moves it through draft, review, approval, scheduling, publishing, and analytics." />

    <x-ui.card title="Content">
        <form method="POST" action="{{ $editing ? route('communication.content.update', $item) : route('communication.content.store') }}" class="grid gap-4">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            <x-ui.input name="title" label="Title" :value="old('title', $item->title ?? '')" required />
            <x-ui.input name="channel" label="Channel" :value="old('channel', $item->channel ?? '')" required />
            <x-ui.input name="audience" label="Audience" :value="old('audience', $item->audience ?? '')" />
            <x-ui.textarea name="summary" label="Summary" rows="2">{{ old('summary', $item->summary ?? '') }}</x-ui.textarea>
            <x-ui.textarea name="body" label="Body" rows="6">{{ old('body', $item->body ?? '') }}</x-ui.textarea>
            <x-ui.input type="datetime-local" name="scheduled_for" label="Proposed publish time" :value="old('scheduled_for', isset($item) ? $item->scheduled_for?->format('Y-m-d\TH:i') : '')" />

            <x-ui.select name="communication_project_id" label="Communication project">
                <option value="">No project</option>
                @foreach ($projects as $project)
                    <option value="{{ $project->id }}" @selected((string) old('communication_project_id', $item->communication_project_id ?? '') === (string) $project->id)>
                        {{ $project->name }}
                    </option>
                @endforeach
            </x-ui.select>

            @if ($allowPlatform || $churches->count() > 1)
                <x-ui.select name="church_id" label="Church">
                    @if ($allowPlatform)
                        <option value="">Platform</option>
                    @endif
                    @foreach ($churches as $church)
                        <option value="{{ $church->id }}" @selected((string) old('church_id', $item->church_id ?? '') === (string) $church->id)>{{ $church->name }}</option>
                    @endforeach
                </x-ui.select>
            @endif

            <x-ui.input type="number" name="hub_id" label="Hub link" :value="old('hub_id', $item->hub_id ?? '')" />

            @if ($editing && $item->status === App\Communication\ContentStatus::Analytics)
                <x-ui.textarea name="analytics_notes" label="Analytics notes" rows="3">{{ old('analytics_notes', $item->analytics_notes) }}</x-ui.textarea>
            @endif

            <div class="flex flex-wrap gap-3">
                <x-ui.button type="submit">{{ $editing ? 'Save content' : 'Save idea' }}</x-ui.button>
                <x-ui.button href="{{ $editing ? route('communication.content.show', $item) : route('communication.content.index') }}" variant="outline">Cancel</x-ui.button>
            </div>
        </form>
    </x-ui.card>
</x-communication.layout>
