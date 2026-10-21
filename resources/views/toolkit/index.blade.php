<x-geography.shell :title="__('Communication toolkit')" :user="$user" :groups="$groups">
    <x-ui.page-header
        :title="__('Communication toolkit')"
        :description="__('Templates, guidelines, and checklists. Administrators choose which items are files and which are forms a church saves online.')"
    />

    <div class="grid gap-4">
        @forelse ($items as $item)
            <x-ui.card>
                <h2 class="font-display text-xl">
                    <a href="{{ route('toolkit.show', $item) }}" class="hover:text-primary">{{ $item->name }}</a>
                </h2>
                <p class="mt-1 text-sm text-muted-foreground">
                    {{ $item->isInteractive() ? __('Interactive form') : __('Downloadable file') }}
                </p>
            </x-ui.card>
        @empty
            <x-ui.alert>{{ __('No toolkit items are available yet.') }}</x-ui.alert>
        @endforelse
    </div>
</x-geography.shell>
