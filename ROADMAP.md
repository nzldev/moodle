# LMS Project Roadmap

## 0) Done List (As of 2026-04-23)

- Docker setup ready (`db`, `web`, `cron`) with working compose structure.
- `.env` and `config.php` are aligned for local run on port `8089`.
- Auto `config.php` generation logic added in `docker/entrypoint.sh`.
- Auto Composer dependency install flow added when `vendor/` is missing.
- Cron safety flow added (waits for valid config, then runs every 60s).
- Docker docs updated in `DOCKER.md` for env-based DB config usage.
- SkillUp custom theme created in `public/theme/skillup`.
- Theme settings added: logo, compact logo, brand colors, extra SCSS field.
- Theme layout/template/SCSS/AMD base structure is in place.
- Branding assets added in `branding/` and `public/branding/`.
- Core H5P removal is already applied in working tree (with plugin registry updates).

## 1) Project Snapshot (Current Analysis)

- Base platform: Moodle `5.2dev (Build: 20260210)` (`MATURITY_ALPHA`).
- Runtime: Docker-based setup is already prepared (`docker-compose.yml`, `docker/Dockerfile`, `docker/entrypoint.sh`).
- Env alignment is working:
  - `.env` uses `MOODLE_HTTP_PORT=8089`
  - `MOODLE_WWWROOT=http://localhost:8089`
  - `config.php` is aligned to port `8089`
- Theme status:
  - Custom theme exists: `public/theme/skillup`
  - Theme settings are in place (logo, compact logo, color pickers, custom SCSS field).
  - Layout + SCSS + Mustache + AMD structure already added.
- Branding assets exist in:
  - `branding/SkillUp.svg`
  - `public/branding/SkillUp.svg`
- Major in-progress change detected:
  - Core `public/h5p` removed and related plugin/component registry entries removed from `lib/plugins.json` and `lib/components.json`.

## 2) Install Process (Done + Stable Flow)

## What is already done

- Docker stack configured for `db`, `web`, and `cron`.
- Entrypoint now auto-generates `config.php` if missing.
- Composer install is auto-attempted when `vendor/` is missing.
- Cron waits until Moodle config is ready, then runs every 60 seconds.

## Recommended install/reinstall flow

1. Copy env:
   - `cp .env.example .env`
2. Adjust values in `.env` (`MOODLE_HTTP_PORT`, `DB_*`, `MOODLE_WWWROOT`).
3. Start:
   - `docker compose up -d --build`
4. Open:
   - `http://localhost:<MOODLE_HTTP_PORT>`
5. If first run:
   - Complete installer UI, then login admin.
6. Validate services:
   - `docker compose ps`
   - `docker compose logs -f web`
   - `docker compose logs -f cron`

## 3) Theme Development Process (SkillUp)

## Theme workflow (repeatable)

1. Work only in `public/theme/skillup` for UI customization.
2. Edit SCSS:
   - Core preset: `scss/preset/default.scss`
   - Custom layer: `scss/skillup.scss`
3. Edit templates/layout:
   - `templates/*.mustache`
   - `layout/*.php`
4. Edit JS behavior:
   - `amd/src/*.js`
   - Build/rebuild AMD as needed with Moodle build pipeline.
5. If DB-visible theme changes are made:
   - bump `public/theme/skillup/version.php`
6. Purge caches after changes:
   - Admin UI purge cache, or CLI purge.
7. Smoke test pages:
   - login, dashboard, course page, admin page, mobile viewport.

## Theme quality checklist

- Color contrast accessible (AA baseline).
- Logo works in both normal and compact contexts.
- No broken Mustache render on course/admin/login layouts.
- No JS errors in browser console.
- Responsive checks for mobile + desktop.

## 4) Risks to Address First

1. H5P removal is high impact:
   - Existing courses using H5P may break.
   - Need migration/communication plan.
2. Project is on Moodle dev alpha branch:
   - Frequent upstream changes possible.
3. Large dirty working tree:
   - Harder to isolate regressions without milestone commits.

## 5)  Action Plan

## Week 1 (Foundation + Stability)

- Freeze and document current architecture.
- Confirm fresh install works end-to-end from empty state.
- Validate `cron`, file permissions, and plugin discovery.
- Decision checkpoint:
  - Keep H5P removed, or re-enable selected H5P features.
- Deliverables:
  - `INSTALL_STATUS.md` (or update this file section)
  - Stable bring-up checklist
  - Initial issue backlog (P1/P2/P3)

## Week 2 (Theme MVP Completion)

- Finalize SkillUp brand tokens (primary/secondary/accent/surface).
- Polish key templates: navbar, footer, login, course page.
- Add consistent spacing/typography system in SCSS.
- Validate icon usage and compact logo behavior.
- Deliverables:
  - Theme MVP sign-off pages
  - UI regression checklist

## Week 3 (Feature + Content Experience)

- Improve learner journey:
  - dashboard readability
  - course navigation clarity
  - activity visibility
- Improve admin usability screens for daily operations.
- If H5P stays disabled:
  - add alternative activity guidance for instructors.
- Deliverables:
  - Instructor usage guide (short)
  - Learner experience changelog

## Week 4 (Hardening + Release Readiness)

- Run test pass:
  - install test
  - theme smoke test
  - role-based sanity test (admin/teacher/student)
- Performance and log review from docker services.
- Finalize release notes + rollback notes.
- Deliverables:
  - `RELEASE_NOTES.md`
  - `KNOWN_ISSUES.md`
  - Tag-ready release candidate branch

## 6) Suggested Daily Rhythm (for next)

- Day start: 15 min backlog triage.
- Build block: 2-4 hours feature/theme work.
- Verify block: 45 min test + cache purge + logs.
- Day end: short changelog entry with blockers.

## 7) Success Criteria After 1 Month

- One-command docker bring-up works reliably.
- SkillUp theme is stable on core user journeys.
- H5P strategy is explicitly finalized (enabled alternative or cleanly removed path).
- Team has release notes + known issues + repeatable deployment steps.
