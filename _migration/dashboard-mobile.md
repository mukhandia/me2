# Dashboard mobile responsiveness

## Pattern

Authenticated portal shells use a shared off-canvas drawer:

- **&lt; lg:** hamburger in the sticky top bar opens a fixed left drawer (`data-dashboard-sidebar`) with backdrop overlay (`data-dashboard-backdrop`).
- Drawer closes on close button, backdrop tap, Escape, nav link click, or resize to desktop.
- **≥ lg:** sidebar is static (`lg:static lg:translate-x-0`); hamburger/backdrop are hidden.

Shared layout: `resources/views/components/layouts/dashboard.blade.php`  
Behaviour: `bootDashboardNav()` in `resources/js/app.js`

## Breakpoints (summary)

| Surface | &lt;640px | sm | lg / xl |
|---|---|---|---|
| Nav | Drawer | Drawer | Persistent sidebar |
| KPI grids | 1 col | 2 cols | 4 cols (where used) |
| Content grids | Stack | Stack / 2 | 3-col sections |
| Tables | Horizontal scroll | Horizontal scroll | Full width |
| AJAX modals | Full-screen sheet | Centered dialog | Centered dialog |
| Page chrome | `px-4` | `px-6` | `px-8` |

## Known narrow-screen quirks

- Wide admin AJAX tables still scroll horizontally (by design); filters/actions stack full-width.
- Dense education inline-edit rows remain table-based; usable via scroll, not card-stacked.
- Very long KPI currency strings may wrap; values use display type at `text-3xl` on mobile.
