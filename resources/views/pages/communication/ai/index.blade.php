<x-communication.layout :title="__('CoMiC AI Assistant')" :user="$user" :groups="$groups">
    <x-ui.page-header
        :title="__('CoMiC AI Assistant')"
        :description="__('Every result is labelled AI-generated and saved as a draft. A person reviews and approves it before anything is published, including theological, pastoral, public, and crisis communication.')"
    />

    <x-ui.card>
        <p class="text-sm">{{ __('AI assists communication. It is not a theological authority. A person reviews and approves every draft before it is published.') }}</p>
        <div class="mt-4">
            <x-ui.button href="{{ route('communication.ai.sermons.create') }}">{{ __('Prepare a sermon pack') }}</x-ui.button>
        </div>
    </x-ui.card>

    <x-ui.card :title="__('Ask for a draft')">
        <form method="POST" action="{{ route('communication.ai.store') }}" class="grid gap-4">
            @csrf
            <x-ui.select name="task" :label="__('Task')" required>
                @foreach ($tasks as $task)
                    <option value="{{ $task->value }}" @selected(old('task') === $task->value)>{{ $task->label() }}</option>
                @endforeach
            </x-ui.select>
            @if ($churches->isNotEmpty())
                <x-ui.select name="church_id" :label="__('Church')">
                    <option value="">{{ __('Platform or no church') }}</option>
                    @foreach ($churches as $church)
                        <option value="{{ $church->id }}" @selected((string) old('church_id') === (string) $church->id)>{{ $church->name }}</option>
                    @endforeach
                </x-ui.select>
            @endif
            <x-ui.input name="language" :label="__('Language for translation')" :value="old('language')" />
            <x-ui.textarea name="input" :label="__('Notes, transcript, or report text')" rows="10" required>{{ old('input') }}</x-ui.textarea>
            <x-ui.button type="submit">{{ __('Generate draft') }}</x-ui.button>
        </form>
    </x-ui.card>
</x-communication.layout>
