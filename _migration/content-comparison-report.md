# ME2 Impact Hub — Content Comparison Report

**Date:** 2026-09-14  
**Source:** `_lovable_source` (Lovable React/TSX)  
**Target:** Laravel Blade (`resources/views/pages/**`, `resources/views/components/**`)  
**Method:** Per-page extraction of titles, meta descriptions, quoted UI copy, JSX/Blade text nodes, alt text, form labels/placeholders, nav/footer chrome; character-level checks on known source quirks; manual spot-checks of all 15 routes.

## Summary verdict

**PASS WITH NOTES**

Primary user-facing copy across all 15 converted routes matches the Lovable source after one footer fix. Remaining notes are intentional React→Blade structural differences that do not change wording.

## Per-page checklist

| Page | Route | Status | Notes |
|------|-------|--------|-------|
| Home | `/` | PASS | Titles, hero, pillars, pathways, CTAs, alt text match; quirks preserved (`career choice.it`, `pass examinations it should prepare`, `support program that transform`) |
| Who We Are | `/who-we-are` | PASS | Hero, purpose, mission, principles, impact approach, CTA match |
| Pillars index | `/pillars` | PASS | Pillar cards, programme callout, CTAs match |
| Education | `/pillars/education` | PASS | Journey stages, support areas, audiences, Apex Scholars copy match. Source has a **commented-out** related-pillars block — correctly omitted in Laravel (not rendered in Lovable either) |
| Entrepreneurship | `/pillars/entrepreneurship` | PASS | Start Small journey, role lists, quirks, CTAs match |
| Church Communication | `/pillars/church-communication` | PASS | Including `Transform Your Church's Digital Ministry` |
| Sponsorship | `/sponsorship` | PASS | Breadcrumb, ways to get involved, stats placeholders, sponsor experience match |
| Volunteer | `/volunteer` | PASS | Body copy, list panel, CTAs match |
| Partner | `/partner` | PASS | Including `Corporate & Development Partners` badge text |
| Give | `/give` | PASS | Cause list, frequency, amounts, preview note, CTAs match |
| Contact | `/contact` | PASS | Form labels, interests, office panel, preview note match |
| News | `/news` | PASS | Categories, resource centre, CTAs match |
| Portal index | `/portal` | PASS | Templates, roles, `noindex` meta match |
| Sponsor portal | `/portal/sponsor` | PASS | Nav labels, KPIs, tables, giving history match |
| Admin portal | `/portal/admin` | PASS | Nav labels, KPIs, tables, activity feed, audit logs match |
| Header (shared) | — | PASS | Nav labels, Give CTA, skip link, logo alt; `Close menu` toggled via `resources/js/app.js` |
| Footer (shared) | — | PASS (fixed) | Explore / Programs / Portals / Contact / newsletter / socials / copyright |

## Exact mismatches table

| Page | Source string | Laravel string (before fix) | Severity |
|------|---------------|-----------------------------|----------|
| Footer (sitewide) | Portals heading + `Portals Overview`, `Sponsor Dashboard`, `Administrative Dashboard` | **Missing** (entire Portals block absent from `footer.blade.php`) | **High** — missing section |

### Fixed during this review

Restored in `resources/views/components/site/footer.blade.php`:

- `$portals` array with the three portal labels/links
- `Portals` section heading and link list under Programs (same structure as Lovable `SiteFooter.tsx`)

Re-verification after fix: footer quoted-copy check **PASS**.

## Missing sections / content

| Item | Finding |
|------|---------|
| Footer Portals block | Was missing; **fixed** |
| Education “related pillars” cards | Present only inside a JSX **block comment** in source — not user-facing; correctly absent in Laravel |
| Other page sections | None missing |

## Extra content in Laravel (not changing primary page copy)

| Item | Assessment |
|------|------------|
| `meta name="author" content="ME2 Foundation"` | Present in Lovable `__root.tsx` — OK |
| `apple-touch-icon` | Present in Lovable `__root.tsx` — OK |
| Blade/`data-*` attributes for forms/menu | Structural only — OK |
| `robots="noindex"` on portal pages | Matches source head meta — OK |

## Intentional structural differences (OK — wording unchanged)

- React components → Blade components (`x-site.*`, `x-layouts.*`, `x-dashboard.*`)
- `Link`/`ActionLink` → `<a>` / `x-site.action-link` with Laravel `route()`
- Icon components → `x-icon`
- Mobile menu open/close: React state vs JS (`Open menu` / `Close menu`)
- Copyright year: `new Date().getFullYear()` vs `date('Y')`
- Form `preventDefault` design previews → `data-preview-form` / equivalent JS
- Dashboard `DataTable` component → inline `<table>` markup with same cell text

## Source quirks verified present in Laravel

- `career choice.it is a mindset`
- `pass examinations it should prepare`
- `support program that transform` (singular “program”)
- Em-dash nav/footer labels: `— Child Sponsorship Programme (Education)` / `— Child Sponsorship Programme`
- Design-preview notes on Give and Contact forms

## Counts

| Metric | Count |
|--------|-------|
| Routes verified | 15 |
| Shared chrome verified | Header + Footer |
| Content mismatches found | **1** (footer Portals section) |
| Content mismatches fixed | **1** |
| Remaining content mismatches | **0** |
| Pages whose primary content strings match (after fix) | **15 / 15** |

## Remaining items for human review

None required for content fidelity. Optional design/UX review only (out of scope): visual parity of spacing/motion, and whether footer Portals links should stay visible on marketing pages (they match Lovable).
