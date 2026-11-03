# CoMiC paid services

The assessment, church registration, church dashboard, and core resource library stay free. ME2 consultancy is optional. A church can use CoMiC without buying a package.

Money is taken only for optional services in the admin catalogue at `GET /comic/payments/offerings`:

- Advanced or professional courses (`learning_courses.is_paid`, plus a price)
- Certification programme fees
- Consultancy and technical support
- Communication strategy and digital transformation support
- Institutional or denominational packages with seats
- Sponsored training, paid once, then redeemed with a code for N seats
- Grants and partnerships, which are records only and never create an order

Currency defaults to KES. Change it at the catalogue screen. Seeded rows use price `0` and `price_set = false`. Checkout refuses those rows until an administrator enters a price above 0.

## What this wraps

Donations keep `App\Payments\PaymentGateway` and `PaymentGatewayManager`. Those methods require a `Donation` and save donation rows. CoMiC does not call them and does not edit that module.

CoMiC checkout uses:

- `App\Payments\Mpesa\MpesaClient::stkPush()` for Daraja STK push, with the CoMiC callback URL
- The same `STRIPE_KEY`, `STRIPE_SECRET`, and `STRIPE_WEBHOOK_SECRET` for card checkout
- Optional Paystack or Flutterwave when `COMIC_CARD_PROVIDER` is `paystack` or `flutterwave`

`MpesaStkGateway` and `StripeCheckoutGateway` stay on the donation routes.

## Drivers

| Driver | Available when | Result |
| --- | --- | --- |
| `mpesa` | `MPESA_ENABLED=true`, consumer key, consumer secret, passkey, shortcode, and `COMIC_MPESA_WEBHOOK_SECRET` | STK push. Access waits for the signed callback. |
| `card` | Stripe key + secret, or the Paystack / Flutterwave keys for the selected provider | Redirect to the provider. Access waits for the signed webhook. |
| `manual` | Always | Order stays pending until an administrator confirms it. |
| `fake` | `COMIC_PAYMENT_FAKE=true` (on in tests) | Marks the order paid with no network call. |

## Access after payment

A paid order writes one invoice, one access grant, and one payment event.

- Advanced course or certification with a course: enrolment is created if the person does not already have one.
- Consultancy or strategy, with a church selected: a mentorship support request is opened. The church can still request free support without paying.
- Institutional package: the grant stores the seat count.
- Sponsored purchase: a voucher code is issued for the seat count. Redeeming the code enrols one person and does not add to revenue.
- A failed or replayed webhook does not grant access twice. Event keys are unique.

## Go-live

1. Leave `COMIC_PAYMENT_FAKE=false`.
2. Set the real prices in **Paid services**. Do not deploy the seeded zeros as live prices.
3. M-Pesa: set `MPESA_ENABLED=true`, `MPESA_CONSUMER_KEY`, `MPESA_CONSUMER_SECRET`, `MPESA_PASSKEY`, `MPESA_SHORTCODE`, and a public HTTPS `COMIC_MPESA_CALLBACK_URL` such as `https://example.org/comic/payments/mpesa/callback?token=YOUR_SECRET`. Set `COMIC_MPESA_WEBHOOK_SECRET` to that same token. Daraja rejects localhost.
4. Card, Stripe: set `COMIC_CARD_PROVIDER=stripe`, `STRIPE_KEY`, `STRIPE_SECRET`, and `STRIPE_WEBHOOK_SECRET`. Point the Stripe endpoint at `POST /comic/payments/card/webhook`.
5. Card, Paystack: `COMIC_CARD_PROVIDER=paystack` and `PAYSTACK_SECRET_KEY`. The webhook header is `x-paystack-signature`.
6. Card, Flutterwave: `COMIC_CARD_PROVIDER=flutterwave`, `FLUTTERWAVE_SECRET_KEY`, and `FLUTTERWAVE_WEBHOOK_HASH`. The webhook header is `verif-hash`.
7. Confirm a manual order once, then one sandbox STK push and one card payment. Check **My purchases**, the PDF receipt, the enrolment or support request, and **Revenue**.
8. Revenue groups collected payments by service, month, and region. Grant rows stay outside that total.

Payments are written through `App\Security\SensitiveAudit` (`comic.payment.started`, `comic.payment.completed`, `comic.payment.failed`) and announced with `App\Notifications\Comic\ComicNotifier`.

Permissions: `payments.manage` for the catalogue, orders, and grants; `payments.report` for revenue. CoMiC Administrator has both. Regional Coordinator has the report.
