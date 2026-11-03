<x-layouts.dashboard
    :title="__('Edit recommendation rule | ME2 Foundation')"
    :description="__('Edit a CoMiC recommendation rule.')"
    :role="__('Administrator')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header :title="$rule->title" :description="__('This text is copied into reports whose scores fall in the range.')">
        <x-ui.button :href="route('portal.admin.comic.rules.index')" variant="outline">{{ __('All rules') }}</x-ui.button>
    </x-ui.page-header>

    <x-ui.card :title="__('Rule')">
        <form method="POST" action="{{ route('portal.admin.comic.rules.update', $rule) }}" class="grid gap-3 md:grid-cols-2">
            @csrf
            @method('PUT')
            @include('pages.portal.comic.partials.rule-fields')
            <x-ui.button type="submit">{{ __('Save rule') }}</x-ui.button>
        </form>
        <form method="POST" action="{{ route('portal.admin.comic.rules.destroy', $rule) }}" class="mt-4">
            @csrf
            @method('DELETE')
            <x-ui.button type="submit" variant="outline">{{ __('Delete rule') }}</x-ui.button>
        </form>
    </x-ui.card>
</x-layouts.dashboard>
