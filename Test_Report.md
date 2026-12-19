# KajianKami test report

**17 Desember 2026 (WITA), updated after recovery.** All identity data in tests are synthetic. Feature tests ran only in isolated Compose project `kajiankami-schema-check` with separate database/media volumes.

| Check | Actual result |
|---|---|
| Isolated migrations | `php artisan migrate --force` passed on PostgreSQL 18; five domain and three technical tables created. |
| Pest regression | `docker compose -p kajiankami-schema-check exec -T app composer test`: exit 0, **18 tests, 165 assertions** on 17 Desember. Covers auth, organizer ownership and re-verification, private evidence, review transitions, events, moderation, account/category administration, public filters/media, guarded ICS and WITA dates. |
| Root migration | Root table count checked as 0; `php artisan migrate --force` exit 0. `migrate:status` shows both migrations Ran. `db:seed --force` inserted four generic categories. |
| Root HTTP smoke | `/`, `/masjid`, `/kajian`, `/login`, `/register`, `/up` HTTP 200; direct `/storage/verification/synthetic.png` HTTP 404. |
| Browser | `npm run test:e2e` against the final root build: exit 0, **4 tests passed**. Covers public pages, invalid filter feedback, CSS, 390 px overflow and preview shells. |
| Encrypted backup/restore | `ops/rehearse-local-restore.sh` exit 0 after root migration; age encrypted local rclone copy and hash checks passed, isolated restore had 8 public tables and current migrations. Isolated Compose volumes were removed after verification. |
| Recovery after host restart | On 17 Desember Docker Desktop and WSL were stopped. `docker desktop start` and `docker compose -p kajiankami up --detach --wait` restored healthy services. Root retained 8 tables, 4 categories, 0 users and both migrations; `/up` HTTP 200. Automatic startup was not configured. |
| Local performance probe | 20 parallel GETs across `/`, `/masjid`, `/kajian` on the final root build: 20 HTTP 200, maximum 301 ms, mean 188 ms. Empty local directory and one run; this is not NFR-04 signoff. |
| Registry/daemon after restart | Docker server 29.4.2 reachable; `registry-1.docker.io/v2/` HTTPS returned expected anonymous HTTP 401. |

The first administration regression found missing reason enforcement for boolean `false`; it was fixed with `Rule::requiredIf`. A second run found stale authenticated user state during same-process deactivation tests; the active-account middleware now checks the database. The final full Pest run passed. Initial Playwright attempts lacked the browser path and loopback permission in the sandbox; after setting the installed path and using authorized loopback access, all four tests passed.

Remote GitHub Actions, R2 restore, production email/tunnel, automatic host startup and final NFR-04 acceptance remain **NOT TESTED**. The local backup is sequential and cannot establish a consistent production snapshot during concurrent writes.

## Remediation regression addendum — 17 Desember 2026 WITA

On isolated Compose projects, the final run passed **35 Pest tests/269 assertions**, **6 Playwright tests**, syntax checks on **69 PHP files**, Vite build, and HTTP 200 on `/up`, `/`, `/masjid`, `/kajian`. Composer audit initially found 35 advisories on eight packages; the compatible lockfile update yields **0**. npm production audit yields **0 vulnerabilities**. Fresh/rollback/remigrate on a separate empty schema project produced **0→8→1→8** tables; the one remaining table after rollback is Laravel's migration ledger. The encrypted local restore matched **12** database media references across logo, poster, synthetic KTP, and synthetic SK. A controlled media change between dump and archive reproduced an inconsistent backup pair. Details and limits: [`docs/remediation/Regression_Test_Report.md`](docs/remediation/Regression_Test_Report.md) and [`docs/remediation/Backup_Consistency_Report.md`](docs/remediation/Backup_Consistency_Report.md). Human UAT and public release remain open.

## Populated performance probe — 18 Desember 2026 WITA

On a new isolated `kajiankami_nfr_probe_20261218` database with 60 synthetic organizers and 1,200 events, three directory scenarios completed **180/180 HTTP 200** across nine rounds of 20 concurrent requests; the largest full-response time was **362 ms** on local loopback. Populated-stack Playwright foundation passed **5/5**. The root database remained 0 users/organizers/events. See [`docs/performance/NFR04_Populated_Probe_2026-12-18.md`](docs/performance/NFR04_Populated_Probe_2026-12-18.md). This is exploratory and does not satisfy E-06 NFR acceptance.
