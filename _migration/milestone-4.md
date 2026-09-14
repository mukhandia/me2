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

- `/portal/sponsor` — rich dashboard
- `/portal/sponsor/child` — sponsored child + education/evaluations
- `/portal/sponsor/report` — list of downloadable sponsorship reports
- `/portal/sponsor/sponsorships/{sponsorship}/report` — sponsorship PDF download
- `/portal/sponsor/contribute` — sponsorship contribution payment
- `/portal/sponsor/notifications` — DB notifications
- `/portal/sponsor/donations`, `/messages`, `/settings`

### Donor

- `/portal/donor` — giving history + receipts

### Beneficiary (case profile owner)

- `/portal/beneficiary` — profile update, supporting uploads (private disk), sponsorship status, education updates

### Admin (also acts as case-worker)

- `/portal/admin/education` — create/update education support + termly evaluations
- `/portal/admin/education/evaluations/{id}` — evaluation report
- Existing intake/matching/AJAX tables unchanged

## Education module

- `education_supports` — enrollment, placement, school fees, welfare/health/counselling, academic monitoring, term label
- `termly_evaluations` — snapshot of support + scores; summary reflects linked education support
- Sponsors can read evaluations for their active child; admins create/update

## Acceptance tests

```bash
php artisan test --filter=Milestone4
```

Criteria covered:

1. Sponsor register → view sponsored child → download report
2. Donation E2E (fake) + receipt; M-Pesa STK + callback (HTTP faked)
3. Education support create/update → reflected in termly evaluation report

## Seed

`PortalSeeder` includes education support + termly evaluation for Amina Njeri, and completed donation receipts for demo sponsors.

## Week 5 handoff / gaps

- Recurring monthly M-Pesa mandates / subscriptions not automated beyond frequency metadata
- ~~HTML-only receipts/reports~~ — closed: `barryvdh/laravel-dompdf` serves real PDFs for sponsorship reports and donation receipt downloads
- Stripe remains secondary wiring only
- Richer case-worker role (non-admin) can be split from admin later
- Photo gallery updates for sponsors still rely on communications + documents
