@props([
    'title',
    'user',
    'groups',
    'description' => 'Church and platform communication workspace for ME2 Foundation.',
])

<x-layouts.dashboard
    :title="$title.' | ME2 Foundation'"
    :description="$description"
    :role="__('Communication')"
    :user-name="$user->name"
    :groups="$groups"
>
    {{ $slot }}
</x-layouts.dashboard>
