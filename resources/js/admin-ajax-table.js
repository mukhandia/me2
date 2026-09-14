function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
}

function debounce(fn, wait = 300) {
    let timer;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), wait);
    };
}

function escapeHtml(value) {
    return String(value ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}

/** Mirrors Blade `x-ui.label`: visible label above the control, associated via for/id. */
const FIELD_LABEL_CLASS = 'block text-sm font-medium text-foreground';

function fieldLabelHtml(inputId, label) {
    return `<label for="${escapeHtml(inputId)}" class="${FIELD_LABEL_CLASS}">${escapeHtml(label)}</label>`;
}

function cellContent(column, row) {
    const value = row[column.key];

    if (column.key === 'download_url' && value) {
        return `<a href="${escapeHtml(value)}" class="font-medium text-primary hover:underline">Download</a>`;
    }

    if (value === null || value === undefined || value === '') {
        return '—';
    }

    return escapeHtml(value);
}

function initAjaxTable(root) {
    const config = JSON.parse(root.dataset.config || '{}');
    const state = {
        page: 1,
        sort: config.defaultSort || 'id',
        direction: config.defaultDirection || 'asc',
        search: '',
        editingId: null,
        deletingId: null,
        loading: false,
    };

    const els = {
        search: root.querySelector('[data-ajax-search]'),
        status: root.querySelector('[data-ajax-status]'),
        alert: root.querySelector('[data-ajax-alert]'),
        head: root.querySelector('[data-ajax-head]'),
        body: root.querySelector('[data-ajax-body]'),
        meta: root.querySelector('[data-ajax-meta]'),
        prev: root.querySelector('[data-ajax-prev]'),
        next: root.querySelector('[data-ajax-next]'),
        create: root.querySelector('[data-ajax-create]'),
        modal: root.querySelector('[data-ajax-modal]'),
        modalTitle: root.querySelector('[data-ajax-modal-title]'),
        form: root.querySelector('[data-ajax-form]'),
        fields: root.querySelector('[data-ajax-fields]'),
        formError: root.querySelector('[data-ajax-form-error]'),
        confirm: root.querySelector('[data-ajax-confirm]'),
        confirmText: root.querySelector('[data-ajax-confirm-text]'),
        confirmOk: root.querySelector('[data-ajax-confirm-ok]'),
        confirmCancel: root.querySelector('[data-ajax-confirm-cancel]'),
    };

    function showAlert(message, variant = 'success') {
        if (!els.alert) return;
        const variants = {
            success: 'border-secondary/25 bg-secondary/10 text-foreground',
            danger: 'border-destructive/25 bg-destructive/10 text-destructive',
            info: 'border-primary/20 bg-primary/8 text-foreground',
        };
        els.alert.hidden = false;
        els.alert.className = `rounded-xl border px-4 py-3 text-sm ${variants[variant] || variants.info}`;
        els.alert.textContent = message;
        clearTimeout(showAlert._timer);
        showAlert._timer = setTimeout(() => {
            els.alert.hidden = true;
        }, 4000);
    }

    function renderHead() {
        const sortable = config.columns.map((column) => {
            const isSortable = column.sortable !== false && column.key !== 'download_url';
            const active = state.sort === column.key;
            const arrow = active ? (state.direction === 'asc' ? ' ↑' : ' ↓') : '';
            if (!isSortable) {
                return `<th scope="col" class="px-5 py-3 font-medium text-muted-foreground">${escapeHtml(column.label)}</th>`;
            }
            return `<th scope="col" class="px-5 py-3 font-medium text-muted-foreground">
                <button type="button" data-sort="${escapeHtml(column.key)}" class="inline-flex items-center gap-1 hover:text-foreground">
                    ${escapeHtml(column.label)}${arrow}
                </button>
            </th>`;
        });

        const actions = (config.canUpdate || config.canDelete)
            ? '<th scope="col" class="px-5 py-3 text-right font-medium text-muted-foreground">Actions</th>'
            : '';

        els.head.innerHTML = sortable.join('') + actions;
    }

    function renderRows(rows) {
        if (!rows.length) {
            const cols = config.columns.length + ((config.canUpdate || config.canDelete) ? 1 : 0);
            els.body.innerHTML = `<tr><td colspan="${cols}" class="px-5 py-10 text-center text-muted-foreground">No records found.</td></tr>`;
            return;
        }

        els.body.innerHTML = rows.map((row) => {
            const cells = config.columns.map((column) => (
                `<td class="px-5 py-3.5 align-top">${cellContent(column, row)}</td>`
            )).join('');

            let actions = '';
            if (config.canUpdate || config.canDelete) {
                const buttons = [];
                if (config.canUpdate) {
                    buttons.push(`<button type="button" data-edit="${escapeHtml(row.id)}" class="rounded-full border border-border px-3 py-1.5 text-xs hover:bg-muted">Edit</button>`);
                }
                if (config.canDelete) {
                    buttons.push(`<button type="button" data-delete="${escapeHtml(row.id)}" class="rounded-full border border-destructive/30 px-3 py-1.5 text-xs text-destructive hover:bg-destructive/10">Delete</button>`);
                }
                actions = `<td class="px-5 py-3.5 text-right"><div class="flex flex-wrap justify-end gap-2">${buttons.join('')}</div></td>`;
            }

            return `<tr class="hover:bg-muted/30">${cells}${actions}</tr>`;
        }).join('');
    }

    async function load() {
        state.loading = true;
        els.status.textContent = 'Loading…';

        const params = new URLSearchParams({
            page: String(state.page),
            per_page: String(config.perPage || 15),
            sort: state.sort,
            direction: state.direction,
        });
        if (state.search) params.set('search', state.search);

        try {
            const response = await fetch(`${config.endpoint}?${params.toString()}`, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
            });

            if (!response.ok) {
                throw new Error('Failed to load records.');
            }

            const payload = await response.json();
            renderRows(payload.data || []);
            const meta = payload.meta || {};
            els.meta.textContent = meta.total
                ? `Showing ${meta.from ?? 0}–${meta.to ?? 0} of ${meta.total}`
                : 'No results';
            els.prev.disabled = !payload.links?.prev;
            els.next.disabled = !payload.links?.next;
            els.status.textContent = '';
            renderHead();
        } catch (error) {
            els.status.textContent = '';
            showAlert(error.message || 'Unable to load records.', 'danger');
        } finally {
            state.loading = false;
        }
    }

    function visibleFields(mode) {
        return (config.fields || []).filter((field) => {
            if (mode === 'create' && field.updateOnly) return false;
            if (mode === 'edit' && field.createOnly) return false;
            return true;
        });
    }

    function relationFieldMarkup(field, mode, row) {
        const value = row ? (row[field.name] ?? '') : '';
        const labelKey = field.selectedLabelKey || `${field.name}_label`;
        const selectedLabel = row ? (row[labelKey] || '') : '';
        const inputId = `field-${field.name}-${mode}`;
        // escapeHtml (not encodeURIComponent): getAttribute must return parseable JSON for role/unassigned filters.
        const params = escapeHtml(JSON.stringify(field.relationParams || {}));

        return `<div class="space-y-2" data-relation-field data-name="${escapeHtml(field.name)}" data-endpoint="${escapeHtml(field.optionsEndpoint || '')}" data-params="${params}">
            ${fieldLabelHtml(inputId, field.label)}
            <input type="hidden" name="${escapeHtml(field.name)}" value="${escapeHtml(value)}" data-relation-value ${field.required ? 'data-relation-required="1"' : ''}>
            <input id="${inputId}" type="search" value="${escapeHtml(selectedLabel)}" placeholder="Search…" autocomplete="off"
                data-relation-search class="min-h-11 w-full rounded-full border border-border bg-background px-5 text-sm placeholder:text-muted-foreground">
            <div data-relation-results hidden class="max-h-48 overflow-y-auto rounded-2xl border border-border bg-card shadow-soft"></div>
            <p data-relation-empty class="hidden text-xs text-muted-foreground"></p>
            ${!field.required ? `<button type="button" data-relation-clear class="text-xs text-muted-foreground hover:text-foreground">Clear selection</button>` : ''}
        </div>`;
    }

    function bindRelationFields(container) {
        container.querySelectorAll('[data-relation-field]').forEach((wrap) => {
            const search = wrap.querySelector('[data-relation-search]');
            const hidden = wrap.querySelector('[data-relation-value]');
            const results = wrap.querySelector('[data-relation-results]');
            const empty = wrap.querySelector('[data-relation-empty]');
            const clear = wrap.querySelector('[data-relation-clear]');
            const endpoint = wrap.getAttribute('data-endpoint');
            let params = {};
            try {
                params = JSON.parse(wrap.getAttribute('data-params') || '{}');
            } catch {
                params = {};
            }

            async function loadOptions(query = '') {
                if (!endpoint) return;
                const url = new URL(endpoint, window.location.origin);
                Object.entries(params).forEach(([key, value]) => {
                    if (value !== null && value !== undefined && value !== '') {
                        url.searchParams.set(key, String(value));
                    }
                });
                if (query) url.searchParams.set('q', query);
                if (hidden.value) url.searchParams.set('include', String(hidden.value));

                results.hidden = false;
                results.innerHTML = `<p class="px-4 py-3 text-sm text-muted-foreground">Searching…</p>`;
                empty.classList.add('hidden');

                try {
                    const response = await fetch(url.toString(), {
                        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin',
                    });
                    const payload = await response.json();
                    const options = payload.data || [];
                    if (!options.length) {
                        results.innerHTML = '';
                        results.hidden = true;
                        empty.textContent = payload.meta?.empty_message || 'No matching records.';
                        empty.classList.remove('hidden');
                        return;
                    }

                    results.innerHTML = options.map((option) => (
                        `<button type="button" data-option-id="${escapeHtml(option.id)}" data-option-label="${escapeHtml(option.label)}"
                            class="block w-full px-4 py-2.5 text-left text-sm hover:bg-muted">${escapeHtml(option.label)}</button>`
                    )).join('');
                } catch {
                    results.innerHTML = `<p class="px-4 py-3 text-sm text-destructive">Unable to load options.</p>`;
                }
            }

            const debouncedLoad = debounce((value) => loadOptions(value), 250);

            search?.addEventListener('focus', () => {
                loadOptions(search.value.trim());
            });
            search?.addEventListener('input', () => {
                if (hidden.value && search.value !== search.dataset.selectedLabel) {
                    hidden.value = '';
                }
                debouncedLoad(search.value.trim());
            });
            results?.addEventListener('click', (event) => {
                const button = event.target.closest('[data-option-id]');
                if (!button) return;
                hidden.value = button.getAttribute('data-option-id') || '';
                const label = button.getAttribute('data-option-label') || '';
                search.value = label;
                search.dataset.selectedLabel = label;
                results.hidden = true;
                empty.classList.add('hidden');
            });
            clear?.addEventListener('click', () => {
                hidden.value = '';
                search.value = '';
                search.dataset.selectedLabel = '';
                results.hidden = true;
                empty.classList.add('hidden');
            });

            if (search?.value) {
                search.dataset.selectedLabel = search.value;
            }
        });
    }

    function openModal(mode, row = null) {
        state.editingId = mode === 'edit' ? row.id : null;
        els.modalTitle.textContent = mode === 'edit' ? `Edit ${config.singular}` : `Add ${config.singular}`;
        els.formError.classList.add('hidden');
        els.formError.textContent = '';

        els.fields.innerHTML = visibleFields(mode).map((field) => {
            const value = row ? (row[field.name] ?? '') : '';
            const required = field.required ? 'required' : '';
            const inputId = `field-${field.name}-${mode}`;
            const placeholder = field.placeholder || '';

            if (field.type === 'relation') {
                return relationFieldMarkup(field, mode, row);
            }

            if (field.type === 'textarea') {
                return `<div class="space-y-2">
                    ${fieldLabelHtml(inputId, field.label)}
                    <textarea id="${inputId}" name="${escapeHtml(field.name)}" rows="4" ${required}
                        placeholder="${escapeHtml(placeholder)}"
                        class="w-full rounded-2xl border border-border bg-background px-4 py-3 text-sm placeholder:text-muted-foreground">${escapeHtml(value)}</textarea>
                </div>`;
            }

            if (field.type === 'select') {
                const options = (field.options || []).map((option) => (
                    `<option value="${escapeHtml(option.value)}" ${String(value) === String(option.value) ? 'selected' : ''}>${escapeHtml(option.label)}</option>`
                )).join('');
                return `<div class="space-y-2">
                    ${fieldLabelHtml(inputId, field.label)}
                    <select id="${inputId}" name="${escapeHtml(field.name)}" ${required}
                        class="min-h-11 w-full rounded-full border border-border bg-background px-5 text-sm">${options}</select>
                </div>`;
            }

            if (field.type === 'radio' && Array.isArray(field.options)) {
                const radios = field.options.map((option, index) => {
                    const optionId = `${inputId}-${index}`;
                    const checked = String(value) === String(option.value) ? 'checked' : '';
                    return `<label for="${optionId}" class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-full border border-border px-4 text-sm has-[:checked]:border-primary">
                        <input id="${optionId}" type="radio" name="${escapeHtml(field.name)}" value="${escapeHtml(option.value)}" ${checked} ${required}
                            class="size-4 accent-primary">
                        <span>${escapeHtml(option.label)}</span>
                    </label>`;
                }).join('');
                return `<fieldset class="space-y-2">
                    <legend class="${FIELD_LABEL_CLASS}">${escapeHtml(field.label)}</legend>
                    <div class="flex flex-wrap gap-2">${radios}</div>
                </fieldset>`;
            }

            if (field.type === 'checkbox') {
                const checked = value === true || value === 1 || value === '1' || value === 'on' ? 'checked' : '';
                return `<div class="flex items-center gap-3">
                    <input id="${inputId}" name="${escapeHtml(field.name)}" type="checkbox" value="1" ${checked}
                        class="size-4 rounded border-border accent-primary">
                    <label for="${inputId}" class="${FIELD_LABEL_CLASS}">${escapeHtml(field.label)}</label>
                </div>`;
            }

            return `<div class="space-y-2">
                ${fieldLabelHtml(inputId, field.label)}
                <input id="${inputId}" name="${escapeHtml(field.name)}" type="${escapeHtml(field.type || 'text')}"
                    value="${escapeHtml(value)}" ${required} placeholder="${escapeHtml(placeholder)}"
                    class="min-h-11 w-full rounded-full border border-border bg-background px-5 text-sm placeholder:text-muted-foreground">
            </div>`;
        }).join('');

        bindRelationFields(els.fields);
        els.modal.hidden = false;
    }

    function closeModal() {
        els.modal.hidden = true;
        state.editingId = null;
    }

    function closeConfirm() {
        els.confirm.hidden = true;
        state.deletingId = null;
    }

    async function submitForm(event) {
        event.preventDefault();
        const formData = new FormData(els.form);
        const payload = Object.fromEntries(formData.entries());
        const missingRelation = [...els.form.querySelectorAll('[data-relation-required="1"]')]
            .find((input) => !input.value);
        if (missingRelation) {
            els.formError.textContent = 'Please select a value for each required picker.';
            els.formError.classList.remove('hidden');
            return;
        }
        const isEdit = state.editingId !== null;
        const url = isEdit ? `${config.endpoint}/${state.editingId}` : config.endpoint;
        const method = isEdit ? 'PUT' : 'POST';

        els.formError.classList.add('hidden');

        try {
            const response = await fetch(url, {
                method,
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
                body: JSON.stringify(payload),
            });

            const body = await response.json().catch(() => ({}));

            if (!response.ok) {
                const errors = body.errors
                    ? Object.values(body.errors).flat().join(' ')
                    : (body.message || 'Unable to save.');
                els.formError.textContent = errors;
                els.formError.classList.remove('hidden');
                return;
            }

            closeModal();
            showAlert(body.message || 'Saved.');
            await load();
        } catch {
            els.formError.textContent = 'Network error while saving.';
            els.formError.classList.remove('hidden');
        }
    }

    async function destroyRecord() {
        if (!state.deletingId) return;
        try {
            const response = await fetch(`${config.endpoint}/${state.deletingId}`, {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
            });
            const body = await response.json().catch(() => ({}));
            if (!response.ok) {
                showAlert(body.message || 'Unable to delete.', 'danger');
            } else {
                showAlert(body.message || 'Deleted.');
                await load();
            }
        } catch {
            showAlert('Network error while deleting.', 'danger');
        } finally {
            closeConfirm();
        }
    }

    renderHead();

    els.search?.addEventListener('input', debounce((event) => {
        state.search = event.target.value.trim();
        state.page = 1;
        load();
    }, 350));

    els.prev?.addEventListener('click', () => {
        if (state.page > 1) {
            state.page -= 1;
            load();
        }
    });

    els.next?.addEventListener('click', () => {
        state.page += 1;
        load();
    });

    els.head?.addEventListener('click', (event) => {
        const button = event.target.closest('[data-sort]');
        if (!button) return;
        const key = button.getAttribute('data-sort');
        if (state.sort === key) {
            state.direction = state.direction === 'asc' ? 'desc' : 'asc';
        } else {
            state.sort = key;
            state.direction = 'asc';
        }
        state.page = 1;
        load();
    });

    els.body?.addEventListener('click', (event) => {
        const edit = event.target.closest('[data-edit]');
        const del = event.target.closest('[data-delete]');
        if (edit) {
            const id = edit.getAttribute('data-edit');
            fetch(`${config.endpoint}/${id}`, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            })
                .then((response) => response.json())
                .then((payload) => openModal('edit', payload.data))
                .catch(() => showAlert('Unable to open record.', 'danger'));
            return;
        }
        if (del) {
            state.deletingId = del.getAttribute('data-delete');
            els.confirmText.textContent = `Delete this ${String(config.singular || 'record').toLowerCase()}? This cannot be undone from the list.`;
            els.confirm.hidden = false;
        }
    });

    els.create?.addEventListener('click', () => openModal('create'));
    root.querySelectorAll('[data-ajax-modal-close]').forEach((button) => {
        button.addEventListener('click', closeModal);
    });
    els.modal?.addEventListener('click', (event) => {
        if (event.target === els.modal) closeModal();
    });
    els.form?.addEventListener('submit', submitForm);
    els.confirmCancel?.addEventListener('click', closeConfirm);
    els.confirmOk?.addEventListener('click', destroyRecord);
    els.confirm?.addEventListener('click', (event) => {
        if (event.target === els.confirm) closeConfirm();
    });

    load();
}

export function bootAdminAjaxTables() {
    document.querySelectorAll('[data-ajax-table]').forEach(initAjaxTable);
}
