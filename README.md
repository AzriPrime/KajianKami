# KajianKami

KajianKami is a Laravel 13, Blade, Tailwind and PostgreSQL 18 MVP for a free mosque and kajian directory. `Elephant_Final_Contract_E01_E02_E03.md` is the approved domain, authorization and route contract. `Elephant_Amendment_E06A_Interim_UI_UX.md` approves Figma/current UI as the interim design baseline, so feature work does not wait for final visual signoff. Development and UAT use synthetic identity evidence only. Public go-live remains behind E-04.

## Local requirements

- Windows host with WSL2 Ubuntu 24.04 LTS and systemd.
- Docker Desktop with WSL2 backend and Docker Compose.
- Node 24 and npm for host-side asset/browser tests.
- Port `127.0.0.1:8080` available.

## Start

From this repository root, create a private `.env` from `.env.example` if none exists. Set fresh `APP_KEY=base64:...` and `DB_PASSWORD=...` values. Do not commit or paste them into logs. Docker's build context excludes the local `.env`.

```bash
docker compose -p kajiankami config --quiet
docker compose -p kajiankami up --build --detach --wait
```

On a fresh empty database, run `docker compose -p kajiankami exec -T app php artisan migrate --force` and `docker compose -p kajiankami exec -T app php artisan db:seed --force`. The local root database has already been migrated and seeded with four generic categories. Visit `http://127.0.0.1:8080/` for the public directory and `/up` for HTTP health. `/ui-preview` remains local/testing only. Provision Super Admin with the interactive `docker compose -p kajiankami exec app php artisan kajiankami:provision-super-admin` command. `docker compose -p kajiankami down` preserves named database and media volumes.

Development verification/password-reset email uses Laravel's `log` transport. Inspect protected app logs with `docker compose -p kajiankami logs app` to obtain a synthetic account's link; do not share those logs or use real addresses. Sessions use the database table so administrative deactivation can revoke them.

## Verify

```bash
npm ci --no-audit --no-fund
npm run build
docker compose -p kajiankami-schema-check up --build --detach --wait db app
docker compose -p kajiankami-schema-check exec -T app composer test
docker compose -p kajiankami exec -T app php artisan migrate:status
npx playwright install chromium
npm run test:e2e
```

The feature tests use `RefreshDatabase`; run them only in the separate `kajiankami-schema-check` project, never against root data. Set `PLAYWRIGHT_BROWSERS_PATH` to an installed Chromium directory if the host sandbox changes its default cache path. See `Test_Report.md` for actual results.

## Decisions and operations

- Locked architecture and product scope: `KajianKami_EGM_Wave0/docs/decisions/Decision_Register.md` and the Continuous Implementation Directive.
- Contract alignment and blockers: `Contract_Reconciliation.md` and `Elephant_Decisions_Required.md`.
- Progress and traceability: `Implementation_Progress.md`, `Requirements_Traceability_Matrix.md`.
- Backup/restore scripts and templates: `ops/`. An encrypted backup and isolated restore passed locally after domain migration using a local rclone destination. R2 upload, schedule, retention, and production consistency remain untested.
- No real KTP/SK documents or public deployment until the privacy and release gates are approved.

This local Git repository has no commit or remote. The `.github/workflows/wave0-foundation.yml` workflow is prepared but has not been executed on GitHub.
