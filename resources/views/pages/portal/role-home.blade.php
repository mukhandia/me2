<x-layouts.dashboard
    :title="$roleLabel.' | ME2 Foundation'"
    :description="'Private '.$roleLabel.' workspace for ME2 Foundation.'"
    :role="$roleLabel"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header :title="$headline" :description="$summary" />

    <x-ui.card title="Workspace status">
        <x-ui.alert variant="info">
            This is a scoped home for your account. Module screens for this role will expand in later milestones without changing the private sign-in entry point.
        </x-ui.alert>

        <div class="mt-6 flex flex-wrap gap-3">
            <x-ui.badge variant="primary">{{ $roleLabel }}</x-ui.badge>
            <x-ui.badge>Authenticated</x-ui.badge>
        </div>
    </x-ui.card>
</x-layouts.dashboard>
