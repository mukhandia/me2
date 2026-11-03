<x-communication.layout :title="__('Sermon pack')" :user="$user" :groups="$groups">
    <x-ui.page-header
        :title="__('Sermon pack')"
        :description="__('Upload a transcript or an audio file. Speech-to-text runs only when a speech driver is enabled. Each result is an AI-generated draft.')"
    />

    <x-ui.card>
        <p class="text-sm">{{ __('AI assists communication. It is not a theological authority. A person reviews and approves every draft before it is published.') }}</p>
    </x-ui.card>

    <x-ui.card :title="__('Prepare a sermon pack')">
        <form method="POST" action="{{ route('communication.ai.sermons.store') }}" enctype="multipart/form-data" class="grid gap-4">
            @csrf
            @if ($churches->isNotEmpty())
                <x-ui.select name="church_id" :label="__('Church')" required>
                    <option value="">{{ __('Choose a church') }}</option>
                    @foreach ($churches as $church)
                        <option value="{{ $church->id }}" @selected((string) old('church_id') === (string) $church->id)>{{ $church->name }}</option>
                    @endforeach
                </x-ui.select>
            @endif
            <x-ui.textarea name="transcript" :label="__('Transcript or notes')" rows="8">{{ old('transcript') }}</x-ui.textarea>
            <x-ui.input name="audio" type="file" accept=".mp3,.m4a,.wav,audio/mpeg,audio/mp4,audio/wav" :label="__('Sermon audio')" :hint="__('MP3, M4A, or WAV. The file stays in private storage. Maximum :max kilobytes.', ['max' => number_format($maxKilobytes)])" />
            <x-ui.input name="language" :label="__('Language')" :value="old('language')" />
            <x-ui.button type="submit">{{ __('Create sermon pack') }}</x-ui.button>
        </form>
    </x-ui.card>
</x-communication.layout>
