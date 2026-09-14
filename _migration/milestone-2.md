# Milestone 2 — Front-end foundation, database & access control

## Design system (`resources/views/components/ui/`)

Reusable Blade + Tailwind components aligned to ME2 brand tokens in `resources/css/app.css`:

| Component | Usage |
|-----------|--------|
| `x-ui.button` | Primary/secondary/outline/ghost/destructive CTAs (`variant`, `href`, `size`) |
| `x-ui.input` | Labelled text inputs with error/hint |
| `x-ui.label` | Form labels |
| `x-ui.textarea` | Multi-line fields |
| `x-ui.select` | Select fields |
| `x-ui.card` | Section cards with optional header/footer slots |
| `x-ui.alert` | Inline status messages |
| `x-ui.badge` | Compact status chips |
| `x-ui.nav-link` | Sidebar/nav link styling |
| `x-ui.page-header` | Dashboard page title + description |

Existing portal chrome remains `x-layouts.dashboard` and `x-dashboard.*`. Prefer `x-ui.*` for new forms and stubs.

## Private access

- Public-ish entry: **`/signin`** only (not linked from marketing).
- Guests hitting `/portal*` receive **404**.
- After login, server-side redirect uses `User::homeRouteName()` by role.

## Seven roles

`admin`, `sponsor`, `donor`, `beneficiary`, `youth_participant`, `church`, `partner_organization`

Permissions live on `App\Enums\UserRole::permissions()` / `User::allows()`. Route groups use `role:` middleware (404 on mismatch).

## Demo credentials (team only — never on public Blade)

Password for all: `password`

| Role | Email |
|------|--------|
| Administrator | admin@me2foundation.org |
| Sponsor | grace@example.com |
| Donor | donor@example.com |
| Beneficiary | beneficiary@example.com |
| Youth Participant | youth@example.com |
| Church | church@example.com |
| Partner Organization | partner@example.com |

## Schema notes

- `children` remains education beneficiaries (soft deletes + optional `user_id`).
- Profile tables: `sponsors`, `donors`, `churches`, `partner_organizations`, `entrepreneurship_participants`.
- `me_indicators`, `safeguarding_records`, `documents`.
- `audit_logs` expanded with event, morph subject, old/new JSON, IP, UA.

## Audit logging

Models using `App\Models\Concerns\Auditable` are observed for create/update/delete via `AuditableObserver` → `AuditLogger`.

## Documents

Store on `private` disk (or private S3). Download only via `portal.documents.download` + `DocumentPolicy`.

## Reporting stub

`App\Reporting\*` — `Report` contract, `AbstractReport`, `ReportRegistry`, sample reports. Admin index: `/portal/admin/reports`.

## Admin AJAX tables

See `_migration/admin-ajax-tables.md`. Shared registry + `<x-ui.ajax-table>` + `/portal/admin/api/{resource}` covers all major domain tables with search/sort/paginate and CRUD (audit logs read-only; documents metadata only).

## Env docs

See `docs/environments.md`.
