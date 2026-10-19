<x-layouts.dashboard
    title="{{ $table->label }} | ME2 Foundation"
    description="Manage {{ strtolower($table->label) }} with live search, sorting, and pagination."
    role="Administrator"
    :user-name="$user->name"
    :groups="$groups"
>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="eyebrow text-primary">{{ $table->navGroup }}</p>
            <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">{{ $table->label }}</h1>
            @if ($table->readOnly)
                <p class="mt-2 max-w-2xl text-sm text-muted-foreground">Read-only audit trail. Records are immutable from this screen.</p>
            @endif
            @if ($table->key === 'children')
                <p class="mt-2 max-w-2xl text-sm text-muted-foreground">
                    Child status is managed via the
                    <a href="{{ route('portal.admin.intake') }}" class="underline underline-offset-2">Intake desk</a>
                    (and Matching for sponsorship activation). Status cannot be changed from this AJAX table.
                </p>
            @endif
        </div>
    </div>

    <x-ui.ajax-table
        :endpoint="$tableConfig['endpoint']"
        :columns="$tableConfig['columns']"
        :fields="$tableConfig['fields']"
        :label="$tableConfig['label']"
        :singular="$tableConfig['singular']"
        :read-only="$tableConfig['readOnly']"
        :can-create="$tableConfig['canCreate']"
        :can-update="$tableConfig['canUpdate']"
        :can-delete="$tableConfig['canDelete']"
        :default-sort="$tableConfig['defaultSort']"
        :default-direction="$tableConfig['defaultDirection']"
        :per-page="$tableConfig['perPage']"
    />
</x-layouts.dashboard>
