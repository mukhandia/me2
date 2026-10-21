<form method="POST" action="{{ route('preferences.low-data') }}">
    @csrf
    <input type="hidden" name="enabled" value="{{ ($lowDataMode ?? false) ? '0' : '1' }}">
    <button type="submit" class="inline-flex min-h-11 items-center rounded-full border border-border px-3 text-xs font-medium focus-visible:border-ring">
        {{ ($lowDataMode ?? false) ? __('security.low_data_on') : __('security.low_data_off') }}
    </button>
</form>
