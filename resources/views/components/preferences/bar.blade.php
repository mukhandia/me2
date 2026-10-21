@props(['id' => 'locale'])

<div class="flex flex-wrap items-center gap-2">
    <form method="POST" action="{{ route('preferences.low-data') }}">
        @csrf
        <input type="hidden" name="enabled" value="{{ ($lowDataMode ?? false) ? '0' : '1' }}">
        <button type="submit" class="inline-flex min-h-11 items-center rounded-full border border-border px-3 text-xs font-medium">
            {{ ($lowDataMode ?? false) ? __('security.low_data_on') : __('security.low_data_off') }}
        </button>
    </form>
    <form method="POST" action="{{ route('preferences.locale') }}" class="flex items-center gap-2">
        @csrf
        <label for="{{ $id }}" class="sr-only">{{ __('security.language') }}</label>
        <select id="{{ $id }}" name="locale" class="min-h-11 rounded-full border border-border bg-background px-3 text-sm">
            <option value="en" @selected(($currentLocale ?? app()->getLocale()) === 'en')>English</option>
            <option value="sw" @selected(($currentLocale ?? app()->getLocale()) === 'sw')>Kiswahili</option>
        </select>
        <button type="submit" class="inline-flex min-h-11 items-center rounded-full border border-border px-3 text-xs font-medium">{{ __('security.save') }}</button>
    </form>
</div>
