# Admin AJAX tables

Modern admin data management for every major ME2 domain table. Pages live under `/portal/admin/tables/{resource}` and talk to JSON endpoints under `/portal/admin/api/{resource}` without full page reloads.

## How to open

1. Sign in at `/signin` as `admin@me2foundation.org` (seeded admin).
2. Open **Administrative Dashboard**.
3. Use the sidebar groups (**People**, **Programmes**, **Giving**, **Content**, **Monitoring**, **System**) to open any table.

Legacy shortcuts still work (`/portal/admin/children`, `/donations`, `/volunteers`, `/news`, `/audit-logs`, `/sponsors`) and render the same AJAX UI.

## Shared pattern

| Layer | Location |
| --- | --- |
| Table registry | `app/Support/Admin/AdminTables.php` |
| Definition DTO | `app/Support/Admin/AdminTableDefinition.php` |
| Controller | `app/Http/Controllers/Portal/Admin/AdminAjaxResourceController.php` |
| Validation | `app/Http/Requests/Portal/Admin/AdminAjaxResourceRequest.php` |
| Blade page | `resources/views/pages/portal/admin-ajax-table.blade.php` |
| Component | `resources/views/components/ui/ajax-table.blade.php` |
| JS module | `resources/js/admin-ajax-table.js` (imported from `app.js`) |

Query params on list endpoints: `search`, `sort`, `direction`, `page`, `per_page`.

JSON shape:

```json
{
  "data": [],
  "meta": { "current_page": 1, "last_page": 1, "per_page": 15, "total": 0 },
  "links": { "first": "...", "last": "...", "prev": null, "next": null }
}
```

CSRF: dashboard layout exposes `<meta name="csrf-token">`; the JS module sends `X-CSRF-TOKEN` on mutating requests.

## Resources covered

| Resource key | Model | Mutations |
| --- | --- | --- |
| `users` | User | CRUD (cannot delete/demote self) |
| `children` | Child | CRUD |
| `sponsors` | Sponsor | CRUD |
| `donors` | Donor | CRUD |
| `churches` | Church | CRUD |
| `partners` | PartnerOrganization | CRUD |
| `youth` | EntrepreneurshipParticipant | CRUD |
| `sponsorships` | Sponsorship | CRUD |
| `donations` | Donation | CRUD |
| `volunteers` | Volunteer | CRUD |
| `programmes` | Programme | CRUD |
| `news` | NewsPost | CRUD |
| `communications` | Communication | CRUD |
| `academic-scores` | AcademicScore | CRUD |
| `education-supports` | EducationSupport | CRUD |
| `school-enrollments` | SchoolEnrollment | CRUD |
| `school-fee-supports` | SchoolFeeSupport | CRUD |
| `welfare-supports` | WelfareSupportRecord | CRUD |
| `health-supports` | HealthSupportRecord | CRUD |
| `counselling-records` | CounsellingRecord | CRUD |
| `academic-monitoring` | AcademicMonitoringEntry | CRUD |
| `termly-evaluations` | TermlyEvaluation | CRUD |
| `me-indicators` | MeIndicator | CRUD |
| `safeguarding` | SafeguardingRecord | CRUD (admin-only) |
| `documents` | Document | list / update metadata / delete (no AJAX create; downloads stay on authorized route) |
| `audit-logs` | AuditLog | **read-only** (immutable trail) |

## Relation pickers

Foreign keys (`user_id`, `child_id`, …) use searchable **relation** fields instead of raw numeric inputs.

| Layer | Notes |
| --- | --- |
| Field type | `type: relation` in `AdminTables` (`relation`, `relationParams`, `selectedLabelKey`) |
| Client | `AdminTableDefinition::toClientConfig()` resolves `optionsEndpoint` |
| JS | `admin-ajax-table.js` loads options, shows `Name <email> · Role` / child labels on edit |
| Options API | `GET /portal/admin/api/options/users?role=sponsor&unassigned=sponsors&q=` and `…/options/children?q=` |
| Validation | `EligibleProfileUser` enforces role match + one-to-one profile linking; DB already has unique `user_id` on profile tables |

Eligibility: profile forms list only users with the matching role who are not already linked (`unassigned`), while still including the currently selected user when editing. Donations accept donor or sponsor users. Sponsorships / communications require sponsor-role users.

Admin UX: open Add/Edit → focus the picker → search by name/email → select a labelled option. Empty state copy explains when no eligible users exist.

## Intentionally restricted

- **Audit logs** — list/search/sort/paginate only; create/update/delete return HTTP 405.
- **Documents** — no AJAX file upload/create; private `path`/`disk` are never returned in JSON; download uses `portal.documents.download`.
- **Guests / non-admins** — `auth.private` + `role:admin` continue to **404** (no public role leak).

Auditable models still write audit rows on create/update/delete via the existing `Auditable` trait.
