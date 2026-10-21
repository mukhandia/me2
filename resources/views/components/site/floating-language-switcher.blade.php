{{--
    Floating language switcher: docked to the right edge, vertically centred.
    Rendered once from the site layout (below modals at z-50, above page content).
    Reuses the exact locale form (route, CSRF, option values) via the shared switcher.
--}}
<div
    class="fixed right-0 top-1/2 z-40 w-28 -translate-y-1/2 sm:w-36"
    role="region"
    aria-label="{{ __('security.language') }}"
    data-floating-language-switcher
>
    <div class="rounded-l-2xl border border-r-0 border-border bg-card/95 p-2.5 shadow-lift backdrop-blur sm:p-3">
        <p class="mb-2 flex items-center gap-1.5 text-[0.6875rem] font-semibold uppercase tracking-[0.14em] text-muted-foreground">
            <x-icon name="languages" class="size-3.5 shrink-0" />
            <span class="truncate">{{ __('security.language') }}</span>
        </p>
        <x-preferences.locale-switcher id="floating-locale" stacked />
    </div>
</div>
