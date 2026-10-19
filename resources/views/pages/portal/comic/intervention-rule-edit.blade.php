<x-layouts.dashboard
    title="Edit intervention rule | ME2 Foundation"
    description="Edit a rule that builds an intervention from an assessment gap or priority."
    role="Administrator"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header title="Edit intervention rule" :description="$rule->code">
        <x-ui.button :href="route('portal.admin.comic.interventions.rules.index')" variant="outline">All rules</x-ui.button>
    </x-ui.page-header>

    <x-ui.card title="Rule">
        <form method="POST" action="{{ route('portal.admin.comic.interventions.rules.update', $rule) }}" class="grid gap-3 md:grid-cols-2">
            @csrf
            @method('PUT')
            @include('pages.portal.comic.partials.intervention-rule-fields')
            <x-ui.button type="submit">Save rule</x-ui.button>
        </form>
        <form method="POST" action="{{ route('portal.admin.comic.interventions.rules.destroy', $rule) }}" class="mt-4">
            @csrf
            @method('DELETE')
            <x-ui.button type="submit" variant="outline">Remove rule</x-ui.button>
        </form>
    </x-ui.card>
</x-layouts.dashboard>
