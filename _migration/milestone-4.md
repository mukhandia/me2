# Milestone 4 — Sponsor Portal, Donations & Education Support

## Payment approach (M-Pesa primary)

ME2 uses a pluggable `PaymentGateway` driver:

| Driver | When used |
|--------|-----------|
| `mpesa` | Default when `MPESA_ENABLED=true` and Daraja credentials are set |
| `fake` | Local/tests (`PAYMENT_DRIVER=fake`) — no live network |
| `stripe` | Optional secondary when `STRIPE_*` keys are set and selected |

### M-Pesa STK Push flow

1. Donor submits `/give` (or sponsor contribution) with amount, fund, and phone.
2. App creates a **pending** `donations` row and calls Daraja **Lipa Na M-Pesa Online (STK Push)**.
3. User authorizes on their phone (PIN).
4. Safaricom POSTs the result to `POST /payments/mpesa/callback`.
5. Callback marks the donation **completed** (or **failed**), stores the M-Pesa receipt number, and generates an ME2 `receipt_number`.
6. Donor can open `/give/receipt/{donation}` (HTML view) or download a real PDF (`?download=1`) via DomPDF.

### Configure credentials

Put secrets in `.env` only (never commit them). `.env.example` has empty placeholders:

```
MPESA_ENABLED=true
MPESA_ENVIRONMENT=sandbox
MPESA_BASE_URL=https://sandbox.safaricom.co.ke
MPESA_CONSUMER_KEY=
MPESA_CONSUMER_SECRET=
MPESA_PASSKEY=
MPESA_SHORTCODE=174379
MPESA_TRANSACTION_TYPE=CustomerPayBillOnline
# Public HTTPS only — relative paths and localhost cause Daraja 400.002.02
MPESA_CALLBACK_URL=https://xxxx.ngrok-free.app/payments/mpesa/callback
```

Optional Stripe (later): `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`.

Override driver explicitly with `PAYMENT_DRIVER=mpesa|fake|stripe`.

### Local callback URL (ngrok / tunnel)

Safaricom cannot reach `http://localhost` or a relative path like `/payments/mpesa/callback`. For sandbox STK callbacks:

1. Start the app: `php artisan serve` (port 8000).
2. In another terminal expose it: `ngrok http 8000` (or `cloudflared tunnel --url http://127.0.0.1:8000`).
3. Copy the `https://…` host ngrok prints and set:
   `MPESA_CALLBACK_URL=https://xxxx.ngrok-free.app/payments/mpesa/callback`
4. Run `php artisan config:clear` so Laravel reloads `.env`.
5. Trigger a gift from `/give` with a sandbox test MSISDN.

The route `POST /payments/mpesa/callback` is CSRF-exempt and marks the donation paid + issues a receipt when Safaricom POSTs success.

If `MPESA_CALLBACK_URL` is missing, relative, `http://`, or localhost, the app fails before calling Daraja with an actionable message (avoids opaque `Invalid CallBackURL`).

Feature tests fake HTTP to Safaricom and POST the callback directly — no live sandbox required for CI.

## Registration / login

| URL | Purpose |
|-----|---------|
| `/signin` | Private login (unchanged; no public role advertising) |
| `/register/sponsor` | Discreet sponsor self-registration |
| `/password/set/{token}` | Set password after guest apply invite |
| Guest apply on `/sponsorship/children/{slug}` | Creates sponsor + emails set-password link |

## URLs by role

### Public

- `/give` — live donation checkout (M-Pesa / fake / stripe)
- `/give/pending/{donation}` — waiting for STK confirmation
- `/give/success/{donation}` — success
- `/give/receipt/{donation}` — receipt HTML view; `?download=1` returns PDF

### Sponsor

- `/portal/sponsor` — rich dashboard (updates preview + gallery teaser)
- `/portal/sponsor/child` — sponsored child + education/evaluations + photo gallery + welfare depth
- `/portal/sponsor/updates` — chronological progress updates stream (text + optional photo)
- `/portal/sponsor/report` — list of downloadable sponsorship reports
- `/portal/sponsor/sponsorships/{sponsorship}/report` — sponsorship PDF download
- `/portal/sponsor/contribute` — sponsorship contribution payment
- `/portal/sponsor/notifications` — DB notifications (including new progress updates)
- `/portal/sponsor/donations`, `/messages`, `/settings`
- `/portal/child-photos/{uuid}` — private progress photo stream (sponsor of child + admin; consent-aware)

### Donor

- `/portal/donor` — giving history + receipts

### Beneficiary (case profile owner)

- `/portal/beneficiary` - profile update, supporting uploads (private disk), sponsorship status, education updates, notification preview
- `/portal/beneficiary/applications` - self-service intake/sponsorship-support application (feeds `IntakeWorkflow` as `scouted` / `needs_assessment`; staff review required)
- `/portal/beneficiary/notifications` - DB notification inbox (progress updates for the linked child); mark read

### Case worker

- Role value: `case_worker` (label: Case Worker)
- Sign-in home: `/portal/admin/education`
- Allowed: `/portal/admin/intake`, `/portal/admin/matching`, `/portal/admin/education` (supports, evaluations, photos, updates)
- Denied (404): admin dashboard, AJAX tables, user management, reports, news, donations admin, etc.
- Demo: `caseworker@me2foundation.org` / `password`

### Admin

- `/portal/admin/education` - education hub: desk links + full create forms + recent supports/evaluations + progress photo upload + publish updates
- `/portal/admin/education/evaluations/{id}` - evaluation report (admin/case-worker edit form; sponsor read)
- `/portal/admin/education/photos` (POST) - upload private progress photo for a child
- `/portal/admin/education/updates` (POST) - publish progress update (+ notify sponsors and linked beneficiary)
- `/portal/admin/tables/school-enrollments` - AJAX placements
- `/portal/admin/tables/school-fee-supports` - AJAX fee supports
- `/portal/admin/tables/welfare-supports` - AJAX welfare case history
- `/portal/admin/tables/health-supports` - AJAX health supports
- `/portal/admin/tables/counselling-records` - AJAX counselling sessions
- `/portal/admin/tables/academic-monitoring` - AJAX academic monitoring entries
- `/portal/admin/tables/education-supports` - AJAX hub summaries
- `/portal/admin/tables/termly-evaluations` - AJAX termly evaluations
- Existing intake/matching/AJAX tables unchanged

## Education module

Structured case-work records (soft deletes + Auditable; admin mutations; sponsors read evaluations for their children):

| Table / model | Purpose |
|---------------|---------|
| `school_enrollments` / `SchoolEnrollment` | School name, grade, status, enrollment date, placement notes |
| `school_fee_supports` / `SchoolFeeSupport` | Amount, currency, status, term, paid_at, notes |
| `welfare_support_records` / `WelfareSupportRecord` | Date, category, status, notes, recorded_by |
| `health_support_records` / `HealthSupportRecord` | Date, category, status, notes, recorded_by |
| `counselling_records` / `CounsellingRecord` | Session date, counsellor, notes, follow-up |
| `academic_monitoring_entries` / `AcademicMonitoringEntry` | Term, subject, attendance %, scores, monitoring % |
| `education_supports` / `EducationSupport` | Hub summary (still createable from desk; includes placement_notes + enrollment_date) |
| `termly_evaluations` / `TermlyEvaluation` | Editable scores + welfare/health/counselling narratives; snapshot of latest structured records |

AJAX resource keys: `school-enrollments`, `school-fee-supports`, `welfare-supports`, `health-supports`, `counselling-records`, `academic-monitoring`, `education-supports`, `termly-evaluations`.

Termly evaluation create/edit accepts academic score, attendance, welfare/health/counselling scores and summaries, overall summary, recommendations, and optional education support link. Report view pulls hub + structured snapshot data.

## Sponsor gallery & updates

| Table / model | Purpose |
|---------------|---------|
| `child_photos` / `ChildPhoto` | Private-disk progress gallery; UUID route key; `visible_to_sponsors` + child `photo_consent` gate sponsor access |
| `child_updates` / `ChildUpdate` | Chronological title/body/published_at/author stream; optional linked photo; notifies active sponsors **and** linked beneficiary user |

Sponsors view gallery + welfare depth on `/portal/sponsor/child` and the full stream on `/portal/sponsor/updates`. Beneficiaries receive the same publish event in `/portal/beneficiary/notifications`. Policies allow view only for sponsors/beneficiaries (no create/update/delete). Welfare panels show status, dates, categories, counsellor name, enrollment/fee summaries - not internal case notes.

## Acceptance tests

```bash
php artisan test --filter=Milestone4
php artisan test --filter=SponsorGalleryWelfare
php artisan test --filter=PortalGaps
```

Criteria covered:

1. Sponsor register → view sponsored child → download report
2. Donation E2E (fake) + receipt; M-Pesa STK + callback (HTTP faked)
3. Education support create/update → reflected in termly evaluation report
4. Sponsor sees own gallery/updates/welfare; other sponsor 404 / no leak; admin upload + notify; photo consent hides gallery
5. Beneficiary submits intake application → appears in intake queue (no approval bypass)
6. Case worker reaches intake/education; forbidden admin routes return 404
7. Publishing a ChildUpdate notifies the linked beneficiary; inbox + mark read work

## Seed

`PortalSeeder` includes education support hub + structured enrollments/fees/welfare/health/counselling/academic monitoring + termly evaluation for Amina Njeri (photo consent on), sample private progress photo + published updates, completed donation receipts for demo sponsors, demo case worker (`caseworker@me2foundation.org`), and an unlinked applicant beneficiary (`applicant@example.com`) for intake demos.

## Week 5 handoff / gaps

- Recurring monthly M-Pesa mandates / subscriptions not automated beyond frequency metadata
- ~~HTML-only receipts/reports~~ - closed: `barryvdh/laravel-dompdf` serves real PDFs for sponsorship reports and donation receipt downloads
- Stripe remains secondary wiring only
- ~~Richer case-worker role (non-admin) can be split from admin later~~ - closed: dedicated `case_worker` role with intake/matching/education access
- ~~Photo gallery updates for sponsors still rely on communications + documents~~ - closed: `child_photos` + `child_updates` with sponsor stream and admin education desk uploads
- ~~Beneficiary self-application / notifications~~ - closed: applications feed intake; ChildUpdate notifies linked beneficiary

## Portal A status

**Yes** - Child Sponsorship Portal gaps closed: beneficiary applications, case-worker RBAC, beneficiary support-update notifications.