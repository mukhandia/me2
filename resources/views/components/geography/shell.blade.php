@props([
    'title',
    'user',
    'groups',
])

<x-layouts.dashboard
    :title="$title.' | ME2 Foundation'"
    :description="__('CoMiC geography, organisation structure, and regional learning hubs.')"
    :role="$user->role->portalLabel()"
    :user-name="$user->name"
    :groups="$groups"
>
    {{ $slot }}
</x-layouts.dashboard>
