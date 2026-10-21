# CoMiC roles and permissions

CoMiC access extends the existing ME2 portal role on `users.role`. It does not replace that column, and `spatie/laravel-permission` is not installed. A person keeps one portal role (`admin`, `sponsor`, `church`, and so on) and may also hold one or more CoMiC role assignments.

Check CoMiC permissions with Laravel's gate:

```php
$user->can('assessments.manage');
$user->can(\App\Comic\Access\ComicPermission::ASSESSMENTS_MANAGE);
```

`User::allows()` still honours the existing portal permissions, including `admin` (`*`). Named CoMiC permissions are registered on the gate, so `can('assessments.manage')` is the check other modules should use. Do not invent a parallel permission string for the same action.

Middleware aliases:

- `comic.permission:assessments.manage` — the signed-in user must hold at least one of the listed permissions. A missing permission returns 404, matching the private portal.
- `comic.permission:churches.view,church.profile.manage` — any listed permission is enough.
- `comic.member` — the user has a CoMiC assignment, or is an existing ME2 `admin`.

Guests implicitly hold the Public Visitor permissions (`public.view`, `registration.apply`). Those routes stay public. Every other CoMiC route uses `auth.private` and returns 404 to guests.

## Roles

| Role | Value | What they can do |
| --- | --- | --- |
| Super Administrator | `super_administrator` | Every CoMiC permission (`*`). |
| CoMiC Administrator | `comic_administrator` | Programmes, churches, assessments, resources, reports, and role assignment. Not the ME2 `admin` portal. |
| Regional Coordinator | `regional_coordinator` | Churches and activities in the assigned region. |
| Church Administrator | `church_administrator` | That church's CoMiC profile, communication projects, and content. Crisis records stay with CoMiC administrators and the designated crisis team. |
| Communication Team Member | `communication_team_member` | Drafts church content and uses assigned training, resources, and projects. |
| Trainer | `trainer` | Assigned courses and participants. |
| Mentor/Consultant | `mentor_consultant` | Assigned support engagements. |
| Participant | `participant` | Courses, resources, assignments, and certificates. |
| Public Visitor | `public_visitor` | Public information and registration or application. |

Only a Super Administrator, or an existing ME2 `admin`, may assign `super_administrator`. CoMiC Administrators may assign the other roles. The screen is `GET /comic/roles` (`comic.roles.index`).

Demo accounts seeded outside production use the password `password`:

- `super@comic.me2.test`
- `admin@comic.me2.test`
- `region@comic.me2.test`
- `church.admin@comic.me2.test`
- `team@comic.me2.test`
- `trainer@comic.me2.test`
- `mentor@comic.me2.test`
- `participant@comic.me2.test`
- `visitor@comic.me2.test`

## Permission names

Platform: `platform.manage`, `roles.assign`, `users.manage`

Programmes and churches: `programmes.view`, `programmes.manage`, `churches.view`, `churches.manage`, `church.profile.manage`, `team.manage`

Assessments and journey: `assessments.view`, `assessments.manage`, `assessments.submit`, `interventions.view`, `interventions.manage`, `journey.view`, `journey.manage`

Learning: `training.view`, `training.manage`, `training.access`, `courses.view`, `courses.manage`, `certifications.view`, `certifications.issue`, `assignments.view`, `participants.manage`

Resources, mentorship, and geography: `resources.view`, `resources.manage`, `toolkit.view`, `toolkit.manage`, `mentorship.view`, `mentorship.manage`, `network.manage`, `partnerships.manage`, `case_studies.manage`, `acceleration.manage`, `engagements.manage`, `hubs.view`, `hubs.manage`, `geography.view`, `geography.manage`

Projects and content: `projects.view`, `projects.manage`, `projects.participate`, `content.view`, `content.draft`, `content.manage`, `ai.use`, `crisis.view`, `crisis.manage`

Dashboards and reports: `dashboards.church`, `dashboards.comic`, `reports.view`, `reports.export`, `reports.church`, `reports.regional`, `reports.denominational`, `reports.programme`, `reports.national`

Public: `public.view`, `registration.apply`

The canonical list is `App\Comic\Access\ComicPermission`. The role matrix is `App\Comic\Access\ComicRole`.

`ai.use` is assigned to Super Administrator, CoMiC Administrator, Church Administrator, and Communication Team Member. The CoMiC AI Assistant page also stays hidden until `AI_ASSISTANT_ENABLED` is true. AI output is saved as a draft and still follows the content workflow before it can be published.

## Scoping by church and region

Assignments live on `comic_role_assignments` with nullable `church_id`, `region_id`, `hub_id`, and `denomination_id`. Region, hub, and denomination ids are hooks only. They are not foreign keys, so they can point at agent C's models when those tables exist.

- Super Administrator, CoMiC Administrator, and the existing ME2 `admin` role are unscoped.
- Regional Coordinator is limited to `region_id` on the assignment.
- Church Administrator and Communication Team Member are limited to `church_id`. A church profile is included when the assigned role may see that church.

`App\Comic\Access\ComicScope` is the helper:

```php
$scope = app(\App\Comic\Access\ComicScope::class);

$scope->churches($user);          // churches inside the caller's scope
$scope->apply($query, $user);     // queries that have church_id and/or region_id
$scope->allowsChurch($user, $id);
$scope->allowsRegion($user, $id);
$scope->regionIds($user);
$scope->churchIds($user);
$scope->hubIds($user);
$scope->denominationIds($user);

$user->can('comic.scope.church', $church);
$user->can('comic.scope.region', $regionId);
```

Regional membership is read from `church_placements` and from churches attached to hubs in that region. `comic_scope_links` remains a nullable hook, and `churches.region_id` is used when that column exists. A coordinator with no region and no church sees an empty set, not the whole directory.

Use both checks in module queries: the permission (`can('assessments.manage')`) and the scope (`ComicScope::apply()` or `allowsChurch()`). A regional coordinator may hold `churches.manage` and still only receive rows for their region.

Dashboards and reports use the same permissions:

- Church dashboard: `can('dashboards.church')` at `comic.church.dashboard`
- CoMiC administrator dashboard: `can('dashboards.comic')` at `comic.admin.dashboard`
- Reports: `can('reports.view')`, `can('reports.export')`, and the level permission such as `can('reports.regional')`

Church and administrator dashboards read assessments, geography, mentorship (`support_requests`), the toolkit (`toolkit_submissions`), the resource library, learning enrollments and certificates, `comic_interventions`, `comic_journeys`, communication projects, and content items. Counts stay inside `ComicScope`. Requester names, emails, phone numbers, certificate holder names, and free-text bodies are not rendered. Reports add the same counts at every level. Church and regional rows keep church names. National, denominational, and programme rows stay aggregated.
