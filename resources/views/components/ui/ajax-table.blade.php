@props([
    'endpoint',
    'columns' => [],
    'fields' => [],
    'label' => 'Records',
    'singular' => 'Record',
    'readOnly' => false,
    'canCreate' => true,
    'canUpdate' => true,
    'canDelete' => true,
    'defaultSort' => 'id',
    'defaultDirection' => 'asc',
    'perPage' => 15,
])

@php
    $config = [
        'endpoint' => $endpoint,
        'columns' => $columns,
        'fields' => $fields,
        'label' => $label,
        'singular' => $singular,
        'readOnly' => (bool) $readOnly,
        'canCreate' => (bool) $canCreate && ! $readOnly,
        'canUpdate' => (bool) $canUpdate && ! $readOnly,
        'canDelete' => (bool) $canDelete && ! $readOnly,
        'defaultSort' => $defaultSort,
        'defaultDirection' => $defaultDirection,
        'perPage' => (int) $perPage,
    ];
@endphp

<div
    data-ajax-table
    data-config='@json($config)'
    class="space-y-4"
>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="relative min-w-0 w-full flex-1 sm:max-w-sm">
            <label class="sr-only" for="ajax-table-search-{{ md5($endpoint) }}">Search {{ $label }}</label>
            <input
                id="ajax-table-search-{{ md5($endpoint) }}"
                type="search"
                data-ajax-search
                placeholder="Search {{ strtolower($label) }}…"
                class="min-h-11 w-full rounded-full border border-border bg-card px-5 text-sm shadow-soft placeholder:text-muted-foreground focus-visible:border-ring"
            >
        </div>
        <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row sm:flex-wrap sm:items-center">
            <p data-ajax-status class="text-sm text-muted-foreground" aria-live="polite"></p>
            @if ($canCreate && ! $readOnly)
                <button type="button" data-ajax-create class="inline-flex min-h-11 w-full items-center justify-center rounded-full bg-primary px-5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90 sm:w-auto">
                    Add {{ strtolower($singular) }}
                </button>
            @endif
        </div>
    </div>

    <div data-ajax-alert hidden class="rounded-xl border px-4 py-3 text-sm" role="status"></div>

    <div class="overflow-hidden rounded-2xl border border-border bg-card shadow-soft">
        <div class="overflow-x-auto overscroll-x-contain [-webkit-overflow-scrolling:touch]">
            <table class="w-full min-w-[40rem] border-collapse text-sm">
                <thead>
                    <tr class="border-b border-border text-left" data-ajax-head></tr>
                </thead>
                <tbody data-ajax-body class="divide-y divide-border/60">
                    <tr>
                        <td colspan="{{ count($columns) + 1 }}" class="px-5 py-10 text-center text-muted-foreground">Loading…</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="flex flex-col gap-3 border-t border-border px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <p data-ajax-meta class="text-sm text-muted-foreground">—</p>
            <div class="grid grid-cols-2 gap-2 sm:flex sm:items-center">
                <button type="button" data-ajax-prev class="min-h-11 rounded-full border border-border px-4 text-sm disabled:opacity-40" disabled>Previous</button>
                <button type="button" data-ajax-next class="min-h-11 rounded-full border border-border px-4 text-sm disabled:opacity-40" disabled>Next</button>
            </div>
        </div>
    </div>

    <div data-ajax-modal hidden class="fixed inset-0 z-50 flex items-stretch justify-center bg-ink/40 p-0 sm:items-center sm:p-4" role="dialog" aria-modal="true">
        <div class="flex h-full max-h-none w-full max-w-lg flex-col overflow-hidden rounded-none border-0 border-border bg-card shadow-soft sm:h-auto sm:max-h-[90dvh] sm:rounded-2xl sm:border">
            <div class="flex shrink-0 items-center justify-between border-b border-border px-4 py-4 sm:px-5">
                <h2 data-ajax-modal-title class="font-display text-xl">Edit</h2>
                <button type="button" data-ajax-modal-close class="grid size-11 place-items-center rounded-full text-sm text-muted-foreground hover:bg-muted" aria-label="Close">
                    <x-icon name="x" class="size-5" />
                </button>
            </div>
            <form data-ajax-form class="flex min-h-0 flex-1 flex-col">
                <div class="flex-1 space-y-4 overflow-y-auto overscroll-contain px-4 py-5 sm:px-5">
                    <div data-ajax-fields class="space-y-4"></div>
                    <div data-ajax-form-error class="hidden rounded-xl border border-destructive/25 bg-destructive/10 px-4 py-3 text-sm text-destructive"></div>
                </div>
                <div class="flex shrink-0 flex-col-reverse gap-2 border-t border-border px-4 py-4 sm:flex-row sm:justify-end sm:px-5">
                    <button type="button" data-ajax-modal-close class="min-h-11 rounded-full border border-border px-5 text-sm">Cancel</button>
                    <button type="submit" data-ajax-submit class="min-h-11 rounded-full bg-primary px-5 text-sm font-medium text-primary-foreground">Save</button>
                </div>
            </form>
        </div>
    </div>

    <div data-ajax-confirm hidden class="fixed inset-0 z-50 flex items-end justify-center bg-ink/40 p-4 sm:items-center" role="dialog" aria-modal="true">
        <div class="w-full max-w-md rounded-2xl border border-border bg-card p-5 shadow-soft sm:p-6">
            <h2 class="font-display text-xl">Confirm delete</h2>
            <p data-ajax-confirm-text class="mt-2 text-sm text-muted-foreground">Delete this record?</p>
            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button type="button" data-ajax-confirm-cancel class="min-h-11 rounded-full border border-border px-5 text-sm">Cancel</button>
                <button type="button" data-ajax-confirm-ok class="min-h-11 rounded-full bg-destructive px-5 text-sm font-medium text-destructive-foreground">Delete</button>
            </div>
        </div>
    </div>
</div>
