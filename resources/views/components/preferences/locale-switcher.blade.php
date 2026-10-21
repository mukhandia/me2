@props(['id' => 'locale', 'stacked' => false])

<form method="POST" action="{{ route('preferences.locale') }}" @class(['flex flex-col gap-2' => $stacked, 'flex items-center gap-2' => ! $stacked])>
    @csrf
    <label for="{{ $id }}" class="sr-only">{{ __('security.language') }}</label>
    <select id="{{ $id }}" name="locale" @class([
        'min-h-11 w-full rounded-full border border-border bg-background px-3 text-sm text-foreground focus-visible:border-ring' => $stacked,
        'min-h-11 rounded-full border border-border bg-background px-3 text-sm' => ! $stacked,
    ])>
        <option value="en" @selected(($currentLocale ?? app()->getLocale()) === 'en')>English</option>
        <option value="sw" @selected(($currentLocale ?? app()->getLocale()) === 'sw')>Kiswahili</option>
    </select>
    <button type="submit" @class([
        'inline-flex min-h-11 w-full items-center justify-center rounded-full bg-primary px-3 text-xs font-medium text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:border-ring' => $stacked,
        'inline-flex min-h-11 items-center rounded-full border border-border px-3 text-xs font-medium' => ! $stacked,
    ])>{{ __('security.save') }}</button>
</form>
