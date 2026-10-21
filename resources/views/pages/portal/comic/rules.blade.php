<x-layouts.dashboard
    :title="__('CoMiC recommendation rules | ME2 Foundation')"
    :description="__('Map CoMiC interventions, training, infrastructure, and next steps to score ranges.')"
    :role="__('Administrator')"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header :title="__('Recommendation rules')" :description="__('Reports only include rules whose category or level and score range match. Wording should say what CoMiC delivers and where the church takes part.')">
        <x-ui.button :href="route('portal.admin.comic.framework')" variant="outline">{{ __('Framework settings') }}</x-ui.button>
    </x-ui.page-header>

    <x-ui.card :title="__('Add a rule')">
        <form method="POST" action="{{ route('portal.admin.comic.rules.store') }}" class="grid gap-3 md:grid-cols-2">
            @csrf
            @include('pages.portal.comic.partials.rule-fields', ['rule' => null])
            <x-ui.button type="submit">{{ __('Add rule') }}</x-ui.button>
        </form>
    </x-ui.card>

    <x-ui.card :title="__('Configured rules')">
        <form method="GET" class="mb-4 flex flex-wrap gap-2">
            <select name="kind" class="min-h-11 rounded-xl border border-input bg-card px-4 text-sm">
                <option value="">{{ __('All kinds') }}</option>
                @foreach ($kinds as $option)
                    <option value="{{ $option->value }}" @selected($kind === $option->value)>{{ $option->label() }}</option>
                @endforeach
            </select>
            <x-ui.button type="submit" variant="outline">{{ __('Filter') }}</x-ui.button>
        </form>
        <ul class="space-y-3 text-sm">
            @foreach ($rules as $rule)
                <li class="flex flex-wrap items-center justify-between gap-3">
                    <span>{{ $rule->title }} · {{ $rule->kind->label() }} · {{ $rule->min_score }}–{{ $rule->max_score }}</span>
                    <x-ui.button :href="route('portal.admin.comic.rules.edit', $rule)" size="sm" variant="outline">{{ __('Edit') }}</x-ui.button>
                </li>
            @endforeach
        </ul>
        <div class="mt-4">{{ $rules->links() }}</div>
    </x-ui.card>
</x-layouts.dashboard>
