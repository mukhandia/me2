<x-layouts.dashboard
    title="Intervention rules | ME2 Foundation"
    description="Rules that turn assessment gaps and priorities into an intervention plan."
    role="Administrator"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header title="Intervention rules" description="A completed assessment builds a plan from gaps and priorities that match these rules. Use {category}, {level}, and {score} in the wording.">
        <x-ui.button :href="route('portal.admin.comic.framework')" variant="outline">Assessment settings</x-ui.button>
    </x-ui.page-header>

    <x-ui.card title="Add a rule">
        <form method="POST" action="{{ route('portal.admin.comic.interventions.rules.store') }}" class="grid gap-3 md:grid-cols-2">
            @csrf
            @include('pages.portal.comic.partials.intervention-rule-fields', ['rule' => null])
            <x-ui.button type="submit">Add rule</x-ui.button>
        </form>
    </x-ui.card>

    <x-ui.card title="Configured rules">
        <ul class="space-y-3 text-sm">
            @forelse ($rules as $rule)
                <li class="flex flex-wrap items-center justify-between gap-3">
                    <span>{{ $rule->category->name ?? 'Any category' }} · {{ $rule->source->label() }} · {{ $rule->min_score }}–{{ $rule->max_score }}</span>
                    <span class="flex gap-2">
                        <x-ui.button :href="route('portal.admin.comic.interventions.rules.edit', $rule)" size="sm" variant="outline">Edit</x-ui.button>
                    </span>
                </li>
            @empty
                <li class="text-muted-foreground">No intervention rules yet.</li>
            @endforelse
        </ul>
        <div class="mt-4">{{ $rules->links() }}</div>
    </x-ui.card>
</x-layouts.dashboard>
