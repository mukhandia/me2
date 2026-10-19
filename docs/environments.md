# Environments

ME2 uses Laravel environment configuration. Do not commit real secrets; copy `.env.example` and fill locally.

## Shared variables

| Variable | Notes |
|----------|--------|
| `APP_NAME` | Prefer `ME2 Foundation` |
| `APP_ENV` | `local`, `staging`, or `production` |
| `APP_DEBUG` | `true` only in local; **false** in staging/production |
| `APP_URL` | Match the host you serve (e.g. `http://127.0.0.1:8000`) |
| `APP_KEY` | `php artisan key:generate` |
| `DB_*` | MySQL recommended for staging/production; SQLite fine for local/tests |
| `FILESYSTEM_DISK` | Default `local` (private root). Sensitive docs use the **`private`** disk |
| `AWS_*` | Optional; for production/staging private S3 buckets set disk to `s3` with private visibility |
| `SESSION_DRIVER` | `database` (default) or `redis` in production |
| `CACHE_STORE` / `QUEUE_CONNECTION` | `database` locally; Redis recommended at scale |

## Development (`APP_ENV=local`)

1. Copy `.env.example` → `.env` and generate the app key.
2. Use SQLite (`DB_CONNECTION=sqlite`) or local MySQL.
3. Run `composer install`, `npm install`, `php artisan migrate --seed`, `npm run build` (or `npm run dev`).
4. Serve with `php artisan serve`.
5. Private sign-in: `/signin` (not linked from the marketing site).

Sensitive files land under `storage/app/private` via the `private` disk. Never symlink that directory publicly.

## Staging (internal review)

Goal: an internal-only review environment without advertising portals.

Suggested local staging simulation:

```env
APP_ENV=staging
APP_DEBUG=false
APP_URL=http://127.0.0.1:8001
FILESYSTEM_DISK=local
```

- Use a separate database from production.
- Seed demo users from `PortalSeeder` for role walkthroughs.
- Prefer HTTP basic auth / VPN / firewall at the host layer for “internal review” if deployed.
- Point document storage at a **private** bucket if using S3 (`visibility=private`, no public ACLs).
- Keep `APP_DEBUG=false` so stack traces never leak to reviewers.

Deploying to a real host is optional and not required for Milestone 2 acceptance.

## Production

```env
APP_ENV=production
APP_DEBUG=false
FILESYSTEM_DISK=s3   # recommended for multi-server setups
```

- Strong DB credentials and secrets via the host/CI secret store.
- Private S3 (or equivalent) for safeguarding/documents; authorized downloads only through app routes.
- HTTPS, secure session cookies, and queue/cache workers as needed.
- Run migrations deliberately; never seed production with demo passwords.

## CI/CD (GitHub Actions)

Workflow: `.github/workflows/ci-cd.yml`

| Branch | GitHub Environment | Behavior |
|--------|--------------------|----------|
| `staging` | `staging` | Full Pest suite → build → rsync → migrate + cache |
| `main` | `production` | Full Pest suite → build → rsync → migrate + cache (no seed) |
| PRs to either | — | Tests + asset build only (no deploy) |

Build/test/composer/npm run on GitHub. The server only runs: `migrate --force`, cache rebuild, optional `storage:link`, and **staging seed on every staging deploy** (opt out via workflow_dispatch “Skip database seeders”). Production never seeds.

Nothing is hardcoded for hosts, users, or paths — each GitHub Environment holds its own secrets.

### One-time setup

1. In GitHub → **Settings → Environments**, create two environments: `staging` and `production`.
2. Generate a deploy key per server (or one key authorized on both):

```sh
ssh-keygen -t ed25519 -C "github-actions-me2-staging" -f me2_staging_deploy -N ""
ssh-keygen -t ed25519 -C "github-actions-me2-production" -f me2_production_deploy -N ""
```

3. Append each public key to that server’s `~/.ssh/authorized_keys`.
4. Add the secrets below on **each** environment (same names, different values).

### Secrets per environment (`staging` and `production`)

| Secret | Required | Notes |
|--------|----------|--------|
| `SSH_HOST` | yes | Server hostname or IP |
| `SSH_USER` | yes | SSH deploy user |
| `DEPLOY_PATH` | yes | Absolute app path on the server |
| `SSH_KEY` | yes | Private key contents |
| `SSH_PORT` | no | Defaults to `22` if unset |

Keep each server’s `.env` on the host only — rsync never overwrites `.env`. Create `staging` from `main` once (`git checkout -b staging && git push -u origin staging`) before using staging deploys.


## Disks for Child Protection data

- `private` — local non-public root (`storage/app/private`), `serve => false`.
- `s3` — configured with private visibility for production/staging objects.
- Public marketing images stay under `public/` or the `public` disk; they must not include safeguarding files.
