import { bootAdminAjaxTables } from './admin-ajax-table';

const bootDashboardNav = () => {
    const root = document.querySelector('[data-dashboard]');
    if (!root) {
        return;
    }

    const sidebar = root.querySelector('[data-dashboard-sidebar]');
    const backdrop = root.querySelector('[data-dashboard-backdrop]');
    const openBtn = root.querySelector('[data-dashboard-nav-open]');
    const closeBtns = root.querySelectorAll('[data-dashboard-nav-close]');
    const navLinks = root.querySelectorAll('[data-dashboard-nav-link]');
    const desktopQuery = window.matchMedia('(min-width: 1024px)');

    const setOpen = (open) => {
        const next = Boolean(open) && !desktopQuery.matches;

        if (next) {
            sidebar?.setAttribute('data-open', '');
            backdrop?.setAttribute('data-open', '');
        } else {
            sidebar?.removeAttribute('data-open');
            backdrop?.removeAttribute('data-open');
        }

        document.documentElement.classList.toggle('overflow-hidden', next);
        openBtn?.setAttribute('aria-expanded', next ? 'true' : 'false');
    };

    openBtn?.addEventListener('click', () => setOpen(true));
    closeBtns.forEach((btn) => btn.addEventListener('click', () => setOpen(false)));
    backdrop?.addEventListener('click', () => setOpen(false));
    navLinks.forEach((link) => {
        link.addEventListener('click', () => {
            if (!desktopQuery.matches) {
                setOpen(false);
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });

    const onBreakpointChange = () => setOpen(false);
    if (typeof desktopQuery.addEventListener === 'function') {
        desktopQuery.addEventListener('change', onBreakpointChange);
    } else if (typeof desktopQuery.addListener === 'function') {
        desktopQuery.addListener(onBreakpointChange);
    }
};

const bootPasswordToggles = () => {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const wrapper = button.closest('.relative');
        const input = wrapper?.querySelector('[data-password-input]');
        if (! input) {
            return;
        }

        const showIcon = button.querySelector('[data-password-icon="show"]');
        const hideIcon = button.querySelector('[data-password-icon="hide"]');

        button.addEventListener('click', () => {
            const revealing = input.type === 'password';
            input.type = revealing ? 'text' : 'password';
            button.setAttribute('aria-pressed', revealing ? 'true' : 'false');
            button.setAttribute('aria-label', revealing ? 'Hide password' : 'Show password');
            showIcon?.classList.toggle('hidden', revealing);
            showIcon?.classList.toggle('grid', ! revealing);
            hideIcon?.classList.toggle('hidden', ! revealing);
            hideIcon?.classList.toggle('grid', revealing);
        });
    });
};

document.addEventListener('DOMContentLoaded', () => {
    bootAdminAjaxTables();
    bootDashboardNav();
    bootPasswordToggles();

    const header = document.querySelector('[data-site-header]');
    const toggle = document.querySelector('[data-mobile-menu-toggle]');
    const menu = document.querySelector('[data-mobile-menu]');
    const iconOpen = toggle?.querySelector('[data-icon-open]');
    const iconClose = toggle?.querySelector('[data-icon-close]');

    // Keep server-rendered header theme (ink navy vs comic teal). Never flip to paper/white.
    if (header) {
        const theme = header.dataset.headerTheme === 'comic' ? 'comic' : 'ink';
        header.dataset.headerSurface = theme;
        header.dataset.navyHero = theme === 'comic' ? '0' : '1';
        header.classList.remove(
            'border-transparent',
            'border-border',
            'bg-background',
            'bg-background/92',
            'text-foreground',
            'backdrop-blur-xl',
            'border-ink-foreground/10',
            'bg-ink',
            'text-ink-foreground',
            'border-secondary-foreground/15',
            'bg-secondary',
            'text-secondary-foreground',
        );
        if (theme === 'comic') {
            header.classList.add('border-b', 'border-secondary-foreground/15', 'bg-secondary', 'text-secondary-foreground');
        } else {
            header.classList.add('border-b', 'border-ink-foreground/10', 'bg-ink', 'text-ink-foreground');
        }
    }

    toggle?.addEventListener('click', () => {
        const open = menu?.classList.toggle('hidden') === false;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        iconOpen?.classList.toggle('hidden', open);
        iconClose?.classList.toggle('hidden', !open);
    });

    const giveForm = document.querySelector('[data-give-form]');
    if (giveForm) {
        const frequencyInput = giveForm.querySelector('[data-give-frequency]');
        const amountInput = giveForm.querySelector('[data-give-amount]');

        const parseAmount = (value) => String(value || '').replace(/[,\s]/g, '');

        const setActive = (group, value) => {
            giveForm.querySelectorAll(`[data-give-group="${group}"]`).forEach((el) => {
                const active = el.dataset.giveValue === value;
                el.setAttribute('aria-pressed', active ? 'true' : 'false');
                if (group === 'frequency') {
                    el.classList.toggle('border-primary', active);
                    el.classList.toggle('bg-primary', active);
                    el.classList.toggle('text-primary-foreground', active);
                    el.classList.toggle('border-border', !active);
                    el.classList.toggle('bg-surface', !active);
                    el.classList.toggle('text-muted-foreground', !active);
                    if (active && frequencyInput) frequencyInput.value = value;
                } else {
                    el.classList.toggle('border-primary', active);
                    el.classList.toggle('bg-primary/5', active);
                    el.classList.toggle('text-foreground', active);
                    el.classList.toggle('border-border', !active);
                    el.classList.toggle('bg-surface', !active);
                    el.classList.toggle('text-muted-foreground', !active);
                    if (active && amountInput) amountInput.value = parseAmount(value);
                }
            });
        };

        giveForm.querySelectorAll('[data-give-group="frequency"]').forEach((btn) => {
            btn.addEventListener('click', () => setActive('frequency', btn.dataset.giveValue));
        });

        giveForm.querySelectorAll('[data-give-group="amount"]').forEach((btn) => {
            btn.addEventListener('click', () => {
                setActive('amount', btn.dataset.giveValue);
                const custom = giveForm.querySelector('#custom-amount');
                if (custom) custom.value = btn.dataset.giveValue;
            });
        });

        giveForm.querySelectorAll('input[name="fund"], input[name="cause"]').forEach((input) => {
            input.addEventListener('change', () => {
                giveForm.querySelectorAll('label[data-cause-label]').forEach((label) => {
                    const active = label.querySelector('input')?.checked;
                    label.classList.toggle('border-primary', active);
                    label.classList.toggle('bg-primary/5', active);
                    label.classList.toggle('text-foreground', active);
                    label.classList.toggle('border-border', !active);
                    label.classList.toggle('bg-surface', !active);
                    label.classList.toggle('text-muted-foreground', !active);
                });
            });
        });

        const custom = giveForm.querySelector('#custom-amount');
        custom?.addEventListener('input', () => {
            if (amountInput) amountInput.value = parseAmount(custom.value);
            giveForm.querySelectorAll('[data-give-group="amount"]').forEach((el) => {
                el.setAttribute('aria-pressed', 'false');
                el.classList.remove('border-primary', 'bg-primary/5', 'text-foreground');
                el.classList.add('border-border', 'bg-surface', 'text-muted-foreground');
            });
        });

        giveForm.addEventListener('submit', () => {
            if (amountInput && custom) {
                amountInput.value = parseAmount(custom.value || amountInput.value);
            }
        });
    }

    const poller = document.querySelector('[data-poll-status]');
    if (poller?.dataset.statusUrl) {
        const tick = async () => {
            try {
                const response = await fetch(poller.dataset.statusUrl, {
                    headers: { Accept: 'application/json' },
                });
                if (!response.ok) return;
                const data = await response.json();
                const statusEl = document.querySelector('[data-donation-status]');
                if (statusEl) {
                    statusEl.innerHTML = `Status: <strong>${data.status}</strong>`;
                }
                if (data.paid && poller.dataset.successUrl) {
                    window.location.href = poller.dataset.successUrl;
                }
            } catch (error) {
                // Ignore transient polling errors.
            }
        };
        tick();
        setInterval(tick, 4000);
    }
});
