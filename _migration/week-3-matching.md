# Week 3 — Matching (Intake → Approval → Sponsorship)

## Status machines

### Child intake / matching (`children.status`)

| Status | Meaning |
|--------|---------|
| `scouted` | Community scouting record created |
| `needs_assessment` | Needs-assessment captured |
| `profiled` | Child profiling complete |
| `in_review` | Intake review / approval queue |
| `approved` | In beneficiary matching pool (sponsor-visible when `public_slug` set) |
| `rejected` | Not approved for matching |
| `matched` | Active sponsorship in place |

Legacy aliases still accepted in admin AJAX forms: `awaiting_match` ≈ approved, `under_review` ≈ in_review. Fresh installs migrate those values to the new names.

Transitions are enforced by `App\Services\Intake\IntakeWorkflow`.

### Sponsorship agreements (`sponsorships.status`)

| Status | Meaning |
|--------|---------|
| `pending` | Application / proposed match awaiting staff activation |
| `active` | Live sponsorship (child becomes `matched`) |
| `completed` | Successfully concluded |
| `cancelled` | Withdrawn / declined |

Matching rules live in `App\Services\Matching\SponsorshipMatching`:

- Child must be `approved` (or legacy `awaiting_match`) and free of other open sponsorships
- Sponsor must have remaining capacity (`sponsors.max_active_sponsorships`)
- Preferences (`preferred_location`, `preferred_programme`, `preferred_grade`) influence suggestion scoring only
- One open sponsorship per child; capacity prevents sponsor over-commitment

## Key URLs

### Public

| URL | Purpose |
|-----|---------|
| `/` | Homepage with featured approved opportunities |
| `/who-we-are` | Mission, vision, Faith / Skill / Strategy |
| `/pillars/*` | Pillar pages with How We Create Impact + Who Can Get Involved |
| `/sponsorship` | Programme page + approved opportunity cards |
| `/sponsorship/children` | Sponsor-friendly opportunity list |
| `/sponsorship/children/{slug}` | Public profile + application form |
| `POST /sponsorship/children/{slug}/apply` | Create pending sponsorship application |

### Admin (private `/portal/admin/*`, role `admin`)

| URL | Purpose |
|-----|---------|
| `/portal/admin/intake` | Intake pipeline + community scout form |
| `/portal/admin/intake/{child}` | Profiling, needs assessment, status transitions |
| `/portal/admin/matching` | Approved pool, suggestions, agreement actions |
| `/portal/admin/children` | Legacy/AJAX children table (concurrent admin work) |
| `/portal/admin/tables/{resource}` | AJAX CRUD tables |

## Client dependencies

- **Photos**: `photo_path` defaults to `images/sponsorship.jpg`. Real learner photos are **client-supplied**.
- **Consent**: `photo_consent` must be true before a real photo is treated as publishable. Without consent, public pages always show the placeholder and a consent note.
- **Stories**: Prefer `public_story` for sponsor-facing copy; keep sensitive details in intake/internal fields only.

## Seed highlights

`PortalSeeder` includes:

- Leah Otieno — `scouted`
- Faith Wanjiku — `in_review`
- Brian Kamau — `approved`, featured, public slug `brian-kamau`
- Amina Njeri — `matched` to Grace Mwangi

## Tests

`tests/Feature/Week3MatchingTest.php` covers messaging assertions, E2E intake→approval→visible profile, public application→activate, and draft invisibility.

`tests/Feature/IntakeRecordingTest.php` covers append-only status history, stage-field validation, AJAX status lock, and match activate/cancel transitions through `IntakeWorkflow`.

## Recording quality

- **Append-only history**: `child_status_transitions` stores every intake and matching status change (`from_status`, `to_status`, `actor_user_id`, `notes`, `rejection_reason`, timestamps). Milestone columns (`scouted_at`, `assessed_at`, `profiled_at`, `reviewed_at`, `approved_at`, `matched_at`) stay in sync.
- **AJAX lock**: Admin AJAX Children table shows status read-only; create defaults to `scouted`. Status changes only via Intake desk / Matching workflow.
- **Stage requirements**: Needs assessment before leaving scouting; profile notes before profiled/review; rejection reason required when rejecting. Illegal transitions return validation errors (422 / session errors), not 500s.
- **Matching routing**: Sponsorship activate → `matched` (+ `matched_at`) via `IntakeWorkflow`; cancel/complete → `approved` with logged transition.
