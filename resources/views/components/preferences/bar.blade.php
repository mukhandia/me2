@props(['id' => 'locale', 'showLowData' => true, 'showLocale' => true])

<div class="flex flex-wrap items-center gap-2">
    @if ($showLowData)
        <x-preferences.low-data-toggle />
    @endif
    @if ($showLocale)
        <x-preferences.locale-switcher :id="$id" />
    @endif
</div>
