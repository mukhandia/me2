<x-layouts.dashboard
    :title="__('Entrepreneurship website content').' | ME2 Foundation'"
    :description="__('Edit public Entrepreneurship page copy.')"
    :role="__('Entrepreneurship')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        :title="__('Website content')"
        :description="__('These blocks appear on the public Entrepreneurship page. Clearing a block restores the original wording.')"
    />

    @if (session('status'))
        <p class="rounded-xl border border-border bg-card px-4 py-3 text-sm">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('portal.admin.entrepreneurship.content.update') }}" class="space-y-4">
        @csrf
        @method('PUT')

        @foreach ($blocks as $block)
            <x-ui.card :title="__($block['label'])">
                <label class="block text-sm font-medium" for="block-{{ $block['key'] }}">
                    {{ __($block['label']) }}
                </label>
                <textarea
                    id="block-{{ $block['key'] }}"
                    name="blocks[{{ $block['key'] }}]"
                    rows="4"
                    class="mt-2 w-full rounded-xl border border-border bg-card px-3 py-2 text-sm"
                >{{ old('blocks.'.$block['key'], $block['body']) }}</textarea>
                @error('blocks.'.$block['key'])
                    <p class="mt-2 text-sm text-destructive">{{ $message }}</p>
                @enderror
            </x-ui.card>
        @endforeach

        <x-ui.button type="submit">{{ __('Save content') }}</x-ui.button>
    </form>
</x-layouts.dashboard>
