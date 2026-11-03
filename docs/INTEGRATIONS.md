# Integrations

External systems are represented by contracts and inactive stubs. None of them send traffic.

Configuration lives in `config/integrations.php`. Every entry has `enabled` set to `false`. A driver name may be supplied later through an environment variable, and that name is stored only. It does not construct a client.

`App\Integrations\IntegrationRegistry` returns one stub for each contract:

| Contract | Config key | Stub |
| --- | --- | --- |
| `SocialMediaIntegration` | `social_media` | `NullSocialMedia` |
| `EmailMarketingIntegration` | `email_marketing` | `NullEmailMarketing` |
| `SmsIntegration` | `sms` | `NullSms` |
| `WhatsAppIntegration` | `whatsapp` | `NullWhatsApp` |
| `VideoIntegration` | `video` | `NullVideo` |
| `AnalyticsIntegration` | `analytics` | `NullAnalytics` |
| `PaymentsIntegration` | `payments` | `NullPayments` |
| `LmsIntegration` | `lms` | `NullLms` |
| `AiIntegration` | `ai` | `NullAi` |
| `ChmsIntegration` | `chms` | `NullChms` |
| `CloudStorageIntegration` | `cloud_storage` | `NullCloudStorage` |
| `CalendarIntegration` | `calendar` | `NullCalendar` |

Each stub implements `App\Integrations\Contracts\Integration` (`key()` and `enabled()`). `enabled()` reads the config flag and is false until a later release changes that flag and adds a real client.

This catalogue is separate from features that already run inside the application:

- Content performance is recorded on `content_metrics` (manual entry and an import-ready payload). It does not call the analytics stub.
- Donations use the existing payment driver. They do not call `PaymentsIntegration`.
- The CoMiC AI assistant uses `config/ai.php` and `App\Ai\Contracts\AiProvider`. The `AiIntegration` stub is the future external-AI hook and stays off. See `docs/AI.md`.
- Scheduled content uses the Laravel scheduler (`communication:publish-due` every minute, `communication:remind-due` daily at 07:00, alongside `notifications:course-deadlines`). Publish notices and schedule reminders go through `App\Notifications\Comic\ComicNotifier::event()`, so they follow the shared mail and in-platform preferences in `docs/NOTIFICATIONS.md`. Set `CONTENT_PUBLISHED_NOTIFICATION` or `CONTENT_REMINDER_NOTIFICATION` only to replace that with another class.

## HTTP API

`routes/api.php` exposes read-only version 1 routes. Every route uses Sanctum (`auth:sanctum`) and the shared comic permissions. A missing token is 401. A token whose user lacks the permission is 403.

| Method | Path | Permission |
| --- | --- | --- |
| GET | `/api/v1/churches` | `churches.view` or `church.profile.manage` |
| GET | `/api/v1/assessments` | `assessments.view` |
| GET | `/api/v1/reports` | `assessments.view` or `reports.view` |
| GET | `/api/v1/courses` | `courses.view` or `training.view` |
| GET | `/api/v1/resources` | `resources.view` or `resources.manage` |
| GET | `/api/v1/events` | `hubs.view` |

Results follow `App\Comic\Access\ComicScope`. Super Administrator and CoMiC Administrator see the whole catalogue. A church administrator sees their own church, that church's assessments and completed reports, published courses in scope, and published library resources they may view. Hub events stay behind `hubs.view`.

Church responses include name and location fields only. Email, phone, contacts, and notes are omitted.

Issue a token from a user that already has a comic role, for example `$user->createToken('integration')->plainTextToken`, and send it as `Authorization: Bearer {token}`.
