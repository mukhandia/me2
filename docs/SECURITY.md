# Security, privacy, and recovery

This note covers the CoMiC controls in sections 27–29 of the product spec: authentication, consent, data-subject requests, audit, encrypted fields, downloads, backups, low-data mode, and languages. The privacy and retention pages on the site are drafts for Kenya's Data Protection Act, 2019. They stay marked **pending legal review** until counsel clears the banner in the admin editor.

## Authentication

- Passwords are hashed by Laravel.
- Sign-in is rate limited per email address and IP address. `LOGIN_MAX_ATTEMPTS` (default 5) and `LOGIN_DECAY_SECONDS` (default 60) live in `config/comic-security.php`.
- Two-factor authentication is an authenticator-app code (TOTP, 6 digits, 30 seconds) plus one-time recovery codes. Any signed-in person can turn it on at `/account/security`.
- It becomes mandatory for the CoMiC roles listed in `COMIC_2FA_REQUIRED_ROLES`. The default is `super_administrator,comic_administrator`. `COMIC_2FA_REQUIRED_PORTAL_ROLES` does the same for the portal role column (for example `admin`). An empty list leaves it optional. Tests set both variables empty so existing sign-in flows stay unchanged.
- A person whose role requires two-factor authentication, and who has not confirmed it, is sent to the setup page before the rest of the signed-in site.

## Consent, policies, and data-subject requests

- Church registration, sponsor registration, and the public CoMiC join form require privacy consent and data-processing consent. Each acceptance stores the purpose, the policy version, the time, the IP address, and the browser.
- Public pages: `/privacy-policy` and `/data-retention`. Copy is seeded by the legal-documents migration and can be edited by an ME2 admin or a CoMiC role with `platform.manage` or `users.manage` at `/portal/admin/legal/{slug}`.
- Signed-in people request an export or deletion at `/account/privacy`. Administrators work the queue at `/portal/admin/data-requests`.
- An export is a JSON file on the private disk. The download route checks that the requester is the subject or an authorised administrator, rejects path traversal, and sends `X-Content-Type-Options: nosniff`.
- Deletion anonymises the account and clears phone numbers and leadership contacts on the linked profiles. Consent rows and audit logs are kept so the foundation can show why data was processed.

## Audit, encryption, and downloads

Sensitive CoMiC actions are written through the existing `audit_logs` table (`App\Support\AuditLogger`):

| Event | When |
| --- | --- |
| `comic.role.assigned` / `comic.role.removed` | CoMiC role changes |
| `comic.crisis.accessed` | Crisis workspace, incident list, and incident view |
| `comic.report.exported` | CoMiC CSV or PDF report export, and assessment PDF export |
| `comic.assessment.published` | A completed assessment is published |
| `comic.data.exported` / `comic.data.deleted` / `comic.data.rejected` | A data-subject request is processed |

Crisis emergency-contact phone numbers use Laravel's encrypted cast. The column is text so the ciphertext fits. Read the value through the model. A raw SQL query returns ciphertext.

Downloads of documents, child photos, library files, toolkit files, learning resources, and certificates go through a permission check (policy, enrolment, library access, or toolkit/church permission) and `App\Security\SecureDownload`, which refuses `..` paths and marks the response private.

## Backup and recovery

`spatie/laravel-backup` 10 is installed and configured in `config/backup.php`.

- Daily at 02:15: `backup:run --only-db` dumps the default database connection.
- Sunday at 03:30: a full `backup:run` adds `storage/app/private` and `database/` (uploaded files and migration history). The live SQLite file is excluded so the dump, not a half-written file, is the database copy.
- Daily at 04:00: `backup:clean` applies the retention in `config/backup.php` (all backups for 7 days, then daily, weekly, monthly, and yearly copies, capped at 5 GB).
- Archives are written to the `backups` disk (`storage/app/backups`). That disk is not served over HTTP. Do not point it at the public disk.
- MySQL dumps use a single transaction and `--no-tablespaces`, which avoids needing the PROCESS privilege on MySQL 8.
- Notifications are off by default so a missing mailer does not fail the job. Set the notification channels in `config/backup.php` and `BACKUP_MAIL_TO` when an operator should be emailed.
- The scheduler must be running in each environment: `php artisan schedule:work` locally, or a system cron of `php artisan schedule:run` every minute in staging and production. `mysqldump` must be on the server `PATH` when the database is MySQL.

### Restore a database

1. Put the application in maintenance mode: `php artisan down`.
2. Copy the newest zip out of `storage/app/backups` to a machine that is not serving traffic. Unzip it and find `db-dumps/`.
3. MySQL: create an empty database, then `mysql -h 127.0.0.1 -u me2 -p me2 < db-dumps/mysql-me2.sql`. Confirm the dump is the one you intend before importing. Importing replaces the data in that database.
4. SQLite: replace `database/database.sqlite` with the `.sql` dump loaded through `sqlite3 database/database.sqlite < dump.sql`, or restore a file copy taken while the app was stopped.
5. Restore `storage/app/private` from the same archive if uploaded documents were lost.
6. Run `php artisan migrate --force` only if the codebase is newer than the dump. Confirm the application key matches the key that was used when the dump was taken. Encrypted emergency-contact numbers cannot be read with a different `APP_KEY`.
7. `php artisan up`, then sign in as an administrator and open a church profile, an audit log, and a document download to confirm the restore.

### What a backup does not replace

- The `.env` file and `APP_KEY` are not in the archive. Store them in the secret manager used for that environment.
- A backup is not a substitute for access control. The `storage/app/backups` directory must be readable only by the application user.
- Test a restore on staging after the first production backup, and again when the database engine changes.

## Low data and languages

- The header (and the dashboard sidebar) has a low-data switch and an English/Kiswahili switch. Guests keep the choice in the session. Signed-in people also store it on the user (`low_data_mode`, `locale`).
- Low-data mode hides images that are not marked essential, plus video and embedded players. Lesson pages offer a direct video link instead of the embed.
- Content images use `loading="lazy"` and a `srcset` where a responsive source is available. Logos stay essential so navigation does not disappear.
- Interface strings for the security screens are in `lang/en/security.php` and `lang/sw/security.php`. CoMiC views (portal, church, journey, capacity, technology, maturity, learning, library, toolkit, mentorship, hubs, geography, communication, content, crisis, AI, notifications, events, feedback, case studies, partnerships, network, search, settings, dashboards, and reports) use `lang/en.json` and `lang/sw.json`. Email chrome such as the greeting and sign-off is in those JSON files too. The Kiswahili is a first draft and is marked for native-speaker review in `lang/sw/security.php`. It is not a certified translation. Admin-editable CoMiC copy blocks and notification template bodies stay in the content store rather than the language files.
