<x-communication.layout :title="__('Sermon pack')" :user="$user" :groups="$groups">
    <x-ui.page-header
        :title="$pack->title"
        :description="$pack->church?->name"
    />

    <x-ui.card>
        <p class="text-sm">{{ __('AI assists communication. It is not a theological authority. A person reviews and approves every draft before it is published.') }}</p>
        @if ($pack->audio_path)
            <div class="mt-4">
                <x-ui.button href="{{ route('communication.ai.sermons.audio', $pack) }}">{{ __('Download sermon audio') }}</x-ui.button>
            </div>
        @endif
    </x-ui.card>

    <x-ui.card :title="__('Drafts for review')">
        <ul class="space-y-2 text-sm">
            @foreach ($pack->items as $item)
                <li>
                    <a class="text-primary" href="{{ route('communication.content.show', $item) }}">{{ $item->title }}</a>
                    <span class="text-muted-foreground">· {{ __('AI-generated') }} · {{ $item->status->label() }}</span>
                </li>
            @endforeach
        </ul>
    </x-ui.card>
</x-communication.layout>
