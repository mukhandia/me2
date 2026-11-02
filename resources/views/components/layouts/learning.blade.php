@props([
    'title',
    'description' => '',
    'active' => 'training',
])

@php
    $user = auth()->user();
    $useChurchShell = $user?->isChurch() === true;
@endphp

@if ($useChurchShell)
    <x-layouts.dashboard
        :title="$title"
        :description="$description !== '' ? $description : __('CoMiC Learning Centre inside the Church Dashboard.')"
        :role="$user->role->portalLabel()"
        :user-name="$user->name"
        :groups="\App\Support\Comic\ComicNavigation::church($active, $user)"
    >
        {{ $slot }}
    </x-layouts.dashboard>
@else
    <x-layouts.site :title="$title" :description="$description">
        {{ $slot }}
    </x-layouts.site>
@endif
