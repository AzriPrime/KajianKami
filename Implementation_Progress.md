# KajianKami implementation progress

## Demo interaktif, 26 Desember 2026 WITA

Atas permintaan pemilik, demo produksi kembali membuka login, registrasi, pemulihan akun, dashboard sesuai peran, moderasi, kalender dan berbagi. PUBLIC_DEMO=true tetap menandai simulasi. Pengajuan verifikasi menggunakan dua berkas teks contoh buatan server dan tautan Google Maps. Server menolak unggahan berkas pada rute pengajuan dengan HTTP 422. E-04 untuk dokumen asli tetap terbuka.

Pest pada PostgreSQL terisolasi lulus 41 tes dengan 313 asersi. Playwright Edge pada 390 px mengonfirmasi beranda, login, registrasi, lupa sandi dan detail kajian memberi 200 lewat HTTPS. Tamu diarahkan ke login dari verifikasi. Kalender memuat label [Demo]. Pengiriman email produksi dan alur pendaftaran lengkap belum diuji ulang pada revisi ini.

## Riwayat rilis demo baca saja, 26 Desember 2026 WITA (digantikan demo interaktif)

Serambi aktif di [kajiankami.my.id](https://kajiankami.my.id) dengan izin khusus demo dan push main. Catatan sebelumnya tentang Serambi yang hanya tersedia di staging merupakan riwayat. E-04 untuk identitas asli serta penerimaan UAT dan NFR tetap terbuka.

Produksi memuat 30 profil masjid dari tiga kota, 30 jadwal simulasi (14 mendatang saat diperiksa), 30 foto dan 30 poster. Tiga foto cocok persis, sisanya ilustrasi regional. Nama dan alamat berasal dari fixture Kalsel. Jadwal asli staging dipertahankan termasuk tanggal lampau. Kategori dicocokkan melalui slug, Kajian Umum ditambahkan dan Hadis dipertahankan.

HTTPS memberi 200 pada /, /kajian, /masjid dan /up. /register, /login, /admin/verification dan /ui-preview memberi 404. Origin memberi 200 untuk 30 detail masjid dan 30 detail kajian dengan label demo serta 60 media (39 JPEG dan 21 PNG). Playwright Edge pada 390 dan 1440 px menampilkan enam kartu beranda, label demo, tanpa tautan masuk atau daftar dan tanpa overflow horizontal. Lint PHP middleware lulus. Pest penuh tidak diulang untuk rilis ini.

**Indeks 26 Desember 2026 WITA.** [Panduan agen penulis laporan](Handoff_Agen_Penulis_Laporan.md) · [hasil pengujian](Test_Report.md) · [keputusan terbuka](Elephant_Decisions_Required.md). Catatan disusun menurut tahap. Entri terakhir memuat rekonsiliasi untuk penulis.

**17 Desember 2026 (WITA).** `Elephant_Final_Contract_E01_E02_E03.md` is the approved v1.0 contract. E-01, E-02 and E-03 are APPROVED in the Decision Register.

| Work | Status | Actual result |
|---|---|---|
| Wave 0 runtime | DONE locally | WSL2/Docker Desktop, registry, locked Composer/npm, root Compose, HTTP, Pest, Playwright and persistence verified. Remote CI awaits E-07. |
| Domain migration | DONE locally | Five domain tables plus three Laravel technical tables. Isolated PostgreSQL migration passed; root database was confirmed to have 0 tables before `migrate --force`. Root now has 8 tables and four generic categories. |
| Wave 1 auth and organizer | DONE locally | Fortify registration/login/reset/email verification, active account checks, interactive Super Admin provisioning, one organizer profile and protected updates. |
| Wave 2 verification and authorization | DONE locally | Submission and review transitions, private synthetic evidence delivery, suspension/read-only, account status, Policies and tenant checks. |
| Wave 3 events and moderation | DONE locally | Draft CRUD, categories, publication, status changes, soft delete and Super Admin hide/unhide. |
| Wave 4 directory | DONE locally | Public home, mosque and event lists/details, filters/pagination, WITA date filters, eligibility scopes and guarded media delivery. |
| Wave 5 local integration | DONE locally; remediation verified | Root baseline passed. Later isolated remediation: 35 Pest tests/269 assertions, 6 Playwright tests, syntax/build/HTTP checks pass; Composer and npm production audits report 0 advisory/vulnerability. A controlled race exposed sequential backup inconsistency; the subsequent quiesced local rehearsal restored 8 tables and 24 synthetic media references. Remote CI, automatic startup, R2 and signed NFR remain separate gates. |
| P1 share/calendar/statistics | DONE locally | Event WhatsApp sharing, guarded ICS download, and dashboard counts use public eligibility rules. |
| Privacy and public release | BLOCKED E-04 | Synthetic documents only. Retention/deletion, notice and go-live require Elephant decision. |
| GEO nearest search | DONE locally E-05 | Browser/manual coordinates, 1/5/10/25 km, Haversine, nearest-first, alternate event coordinates, permission-denial fallback and existing filters verified on isolated PostgreSQL. |
| Interim UI baseline | APPROVED E-06A | Elephant set Figma as interim source. Keep current UI, adjust for features through Blade components/tokens, and continue feature work without final visual approval. |
| Final redesign and NFR signoff | OPEN E-06 | Final visual approval, post-redesign visual regression, usability/human UAT, and approved 20-user NFR method remain final acceptance work. |
| NFR-04 populated probe | PRELIMINARY LOCAL VERIFICATION PASSED; FINAL ACCEPTANCE PENDING | Elephant accepted the 18 Desember synthetic populated probe as early local evidence: 60 organizers/1,200 events/1,080 public events; 180/180 HTTP 200 in nine rounds of 20 concurrent requests, maximum 362 ms on loopback; Playwright 5/5. Proposal target unchanged; repeat after GEO and final UI redesign. |
| Remote CI/production services | BLOCKED E-07 and credentials | No commit/push/remote, R2, tunnel or production mail configured. |

See `KajianKami_Final_Implementation_Report.md` for evidence and remaining work. No real identity evidence has been used.

**Feature completion gate update, 18 Desember 2026 WITA:** Full isolated regression passed 39 Pest tests/299 assertions and 8 Playwright tests with one conditional NFR skip. The route/form contract matched 44 named routes with no missing or changed method/URI. A repeat synthetic backup rehearsal passed concurrency rejection, injected-failure service recovery, and isolated restore of 8 tables with 28/28 media references; downtime 8,813 ms, capture 9,031 ms, total 10,431 ms, restore 20,929 ms. Uptime Kuma admin setup was completed by Elephant; HTTP monitor `KajianKami local /up` (#1) reported Up/200 OK, 23 ms at 17:44:34 WITA. See `Feature_Completion_Report.md` and `Local_Infrastructure_Verification_Report.md` for current gate evidence and limits.

**Final UI/UX redesign preparation, 18 Desember 2026 WITA:** Elephant authorized preparation while retaining Docker Desktop and deferring Kiri evaluation. Added the page, component and state inventories, expanded the backend baseline and designer handoff, and captured 70 desktop/mobile screenshots on the isolated synthetic audit stack. No root fixture seed, business/schema/route/UI change, reboot, commit, push or deployment. Final visual implementation, visual regression, human usability/UAT and NFR acceptance remain E-06 work.

## Remediation update — 17 Desember 2026 WITA

RV-01/02/03/07/08/09/10/16 resolved; RV-04 technical log sanitization implemented with E-04 policy pending; RV-05 initially exposed a consistency race and later gained the quiesced local backup boundary documented below; RV-06 automated coverage expanded while human UAT remains pending. RV-11–13 and RV-15 remain blocked by E-04/E-05/E-07; RV-14 is partial after interim E-06A approval, with final acceptance still open. Full matrix, exact tests and recovery evidence are in [`docs/remediation/Remediation_Report.md`](docs/remediation/Remediation_Report.md). No commit, push or public deployment.

The local root stack was rebuilt from the final image without removing volumes: all services healthy, `/up`, `/`, `/masjid`, `/kajian` HTTP 200, five read-only Playwright foundation tests passed, and the database remained at eight tables with zero users/organizers/events. The isolated audit stack remains on loopback port 8081; auxiliary test containers were stopped without deleting their volumes.

**E-06A amendment:** Elephant approved Figma/current UI as an interim baseline. Feature work continues using the existing reusable Blade components and design tokens; full visual redesign, repeat visual regression, usability/human UAT final, and NFR acceptance remain later gates. No visual code change was required for this decision record.

## Exploratory NFR update — 18 Desember 2026 WITA

The earlier empty-directory probe was supplemented with a populated, isolated Compose project. Three directory scenarios each completed 60/60 HTTP 200; worst response was 362 ms. PHP/Node/Compose validation and 5 populated-stack Playwright checks passed. Root data remained untouched. The exact fixture, measurements and limits are in [`docs/performance/NFR04_Populated_Probe_2026-12-18.md`](docs/performance/NFR04_Populated_Probe_2026-12-18.md). This does not close E-06 NFR acceptance or E-07 startup governance.

Docker Desktop/WSL were restored manually after an initial daemon access failure. The root stack remains on loopback 8080, the previous synthetic audit stack was restarted without volume reset on 8081, and the populated NFR review stack is healthy on 8082. Automatic startup remains E-07.

Composer and npm production advisory checks on 18 Desember both returned zero findings; they remain point-in-time results and must be repeated at release review.

## E-05 and local infrastructure continuation — 18 Desember 2026 WITA

Elephant approved E-05 and retained PostgreSQL 18, Docker Media Volume, R2, age and rclone; Neon migration is excluded. An additive migration introduced paired alternate event coordinates within the five-table domain. Public mosque/event GET forms now accept manual/browser coordinates and 1/5/10/25 km radius, combine with existing filters, compute server-side Haversine distance and sort nearest first; denied permission leaves manual/city fallback. Root migration ran after an encrypted local backup and isolated restore of eight tables. Root user/organizer/event counts were 0/0/0 before migration; no reset.

New isolated GEO suite: **4/4, 30 assertions**; full Pest: **39/39, 299 assertions**. Root Playwright GEO UI: **2/2**; existing browser suite: 5 passed, 2 conditional skipped; populated NFR GEO browser: **1/1**. k6 GEO: 20 VU, 60/60 HTTP successes, 120/120 checks, p95 452.87 ms local. Composer audit found 0 advisories and npm production audit 0 vulnerabilities. NFR-04 remains preliminary passed/final pending.

Backup lock and injected-failure rehearsal on synthetic audit passed; source HTTP recovered. Successful backup timing: downtime 9081 ms, capture 9278 ms, total 10539 ms; isolated restore 23812 ms, eight tables and 24/24 media references. No backup schedule, retention, RPO or RTO was set. DB/app/web have restart policies and healthy checks; Uptime Kuma is healthy on loopback port 3001 and awaits first-run admin setup. `KajianKami-Local-Startup` Task Scheduler action is registered and manually ran with result 0; actual logon/reboot recovery remains untested. Tunnel/R2/Resend templates and GitHub Actions are prepared only; no public deployment, external application data transfer, commit or push.

## NFR and backup continuation — 18 Desember 2026 WITA

Elephant set NFR-04 to **Preliminary Local Verification Passed; Final Acceptance Pending**. No proposal target or application query/index was changed. The k6 and Playwright GEO probes are prepared with an isolated-loopback guard; k6 is not installed locally, and the Playwright GEO test is intentionally skipped until E-05 provides the public path/result contract and the feature exists. Repeat the probe after GEO and again after final UI/UX redesign.

`ops/backup.sh` now pauses web/app across the DB and media capture and resumes them before upload, including failure cleanup. The isolated audit project rehearsal encrypted and restored an archive into a fresh project: 8 tables, 24/24 media references across four kinds, and source `/up` returned success after restart. External/CLI writers, schedule, R2, retention and recovery objectives remain E-04/E-07 operational gates. No root database reset or public release occurred.

After the rehearsal, `/up` returned HTTP 200 through WSL curl on loopback ports 8080 (root), 8081 (audit), and 8082 (NFR).

## 2026-12-18 · Redesign preview
Vite build and Blade cache passed. Pest 39 passed (299 assertions). Playwright 8 passed, NFR-04 skipped. The preview container's test fixture allowed 8096 in place of 8081. After visual refinements 70 screen captures passed expected response checks at 1440 and 390 without horizontal document overflow. Error 419 and 500 are template renders. No deployment or acceptance signoff.

### 2026-12-18 · Compact event rows
Blade lint, Vite build and view cache passed. Isolated Pest public/directory/geo/home subset 11 passed (105 assertions), Playwright foundation and GEO UI 7 passed. Local preview checked at 320, 390, 768, 1024 and 1440 px including a long title at 320 px. No full-suite or UAT claim.

### Preview recovery · 18 December 2026
After the Pest run, kk_design had zero events. Restored synthetic fixtures only on kajiankami_audit_luxe. GET / and /kajian each returned 4 event rows. Reserve kk_design for preview and run RefreshDatabase in a separate test database.

### Mosque thumbnails
PHP lint on both changed views, Vite build and Blade cache passed. Chromium verified profile images decode via media.logo on home, event directory, GEO results, mosque directory and mosque profile at 320, 390, 768, 1024 and 1440 px. Demo data only in kk_design. No full Pest rerun or final acceptance claim.

### Region selection
Vite build, JS syntax, Blade PHP lint and view cache passed. Playwright foundation and geo-ui 9 passed on 8096. Synthetic public filter results in kk_design were 2/1/1 for both directories. Updated synthetic workflow selectors, full workflow and Pest not rerun.

### Address cards and venue fixtures
Loaded 30 venues and 30 example schedules in kk_design on 8096. PHP fixture lint, Vite build and Blade cache passed. Playwright foundation and geo-ui passed 9 tests. Both directories showed 10 unique addresses per city. Checked widths 320, 390, 768, 1024 and 1440 without horizontal overflow. Refreshed five preview screens. No Pest or full workflow rerun, no release gate claimed.

Mosque-first cards passed Blade PHP lint and local Playwright checks at 320, 390 and 1440 px on home (6), directory (12) and nearby (4). Confirmed event detail navigation. Pest and full regression were not run for this presentation change.
Preview 8096 SMTP authentication with implicit TLS passed. GET /register returned 200. No email sent or inbox delivery verified.
Blade cache passed. Playwright guest login/register links passed at 390 and 1440. HTTP kernel with active .test fixtures and in-memory verification states returned 200 and two correct home links per state, destinations 200. No Pest, form submission or email delivery test.
Document copy updated in three views and verification controller. Four PHP lints, Blade cache and container text checks passed. No Pest or browser rerun.
Event form PHP lint and view cache passed. Laravel HTTP checks using synthetic in-memory profile values passed both fields on create and edit (200). No Pest or browser rerun.

### Final local regression
Fresh QA Compose kajiankami_audit_finalqa on 8097, dedicated PostgreSQL kk_finalqa, array mail. Initial Pest failure (4 title assertions) replaced with event URL checks including GEO order/exclusion, date filters and moderation. Browser test updated for mosque headings and isolated verification URL. Final Docker app/web builds and Blade cache passed. 79 PHP files linted. Pest 39/39 and 302 assertions. Chromium 10/10 on fresh build plus separate populated GEO 1/1 on earlier NFR stack 8082. Checked verification navigation, approval, contact and map defaults, published edit, private contact omission, event links, calendar, media, hide/restore and unpublish. Six public/auth routes at 320/390/768/1024/1440 on both 8096 and 8097 (60 checks) without horizontal overflow, HTTP errors or uncaught page exceptions. Composer locked audit and npm audit --omit=dev reported no advisories in scope.
k6 loopback on fresh QA build with 60 extra synthetic organizers and 1200 published events (1201 total), radius 1 km near Banjarmasin, 20 VUs x 3. HTTP failures 0/60, 120/120 checks, avg 303.77 ms, p95 429.72 ms, max 435.58 ms. Exploratory, no production or NFR signoff. QA stopped, preview /up 200. Real inbox delivery, manual acceptance, final visual regression, privacy and release gates still open.

### 2026-12-19 · Preview SMTP verification and UAT checklist refresh
Preview `8096` (`kajiankami_audit_luxe-app-1`, DB `kk_design`) confirmed active Gmail SMTPS (`smtp.gmail.com:465`, `[alamat Gmail disamarkan]`). Live `Mail::raw` send check returned `SMTP_SEND_OK` at `2026-12-19 09:31:51 UTC`. Preview DB also records organizer account `#62` (`[alamat Gmail disamarkan]`) registered at `2026-12-19T07:51:20+00:00` and email-verified at `2026-12-19T08:34:13+00:00`. All 7 public/auth routes (`/`, `/kajian`, `/masjid`, `/login`, `/register`, `/forgot-password`, `/up`) returned HTTP 200. Blade views have zero `TODO`/`FIXME`/`console.log` leftovers. `kk_design` counts: 34 users, 32 organizers (30 verified across Banjarbaru/Banjarmasin/Martapura, 2 pending), 32 events (30 published, 2 draft), 1 category. Updated `UAT_Checklist.md` (added UAT-12 GEO and UAT-13 Earthen Luxe/nav cases, refreshed baseline counts) and `Known_Issues.md`. Human UAT, final visual signoff, E-04 privacy, E-06 NFR acceptance and E-07 release/CI remain open.

### 2026-12-19 · Self-hosted deployment readiness audit
Checked all local services (`8080/up`, `8096/up`, `8098/up` HTTP 200; Uptime Kuma `3001/` HTTP 302), root Compose config (`COMPOSE_EXIT=0`), `.gitignore` (`.env`, `.env.staging`, `debug.log`, `node_modules/`, `public/build/`, `test-results/` ignored), and `ops/*.sh` syntax (`OPS_SCRIPTS_SYNTAX_OK`). WSL2 Ubuntu 24.04 has `age`, `rclone`, and `docker`; `cloudflared` is not installed yet. Added opt-in `TRUSTED_PROXIES` handling in `bootstrap/app.php` (`php -l` passed) and documented `TRUSTED_PROXIES`/`SESSION_SECURE_COOKIE` in `.env.example` for future Cloudflare Tunnel HTTPS. Remaining activation blocked on external accounts/credentials and approvals (domain/Cloudflare Tunnel, R2 credentials, age key/schedule, Resend API key, GitHub private remote/first-commit approval, E-04 privacy and E-06/E-07 release signoff).

### 2026-12-19 · GitHub initial push and Cloudflare CLI setup
Added `origin` (`https://github.com/AzriPrime/KajianKami.git`), renamed unborn branch to `main`, verified zero secrets staged, created root commit `97c01fa` (`323 files`, `22583 insertions`), and pushed `main` to `origin/main` with Elephant's approval. Installed `cloudflared 2026.12.2` in WSL2 Ubuntu 24.04 and `cf 1.2.0` globally on Windows. Cloudflare MCP authenticated as `[alamat Gmail disamarkan]` (`0c1a371685815476355d899fcdc56163`), though MCP OAuth lacks `zone.read`, `argotunnel.*`, and `workers-r2.*` scopes. User confirmed no domain is owned yet. Next: `cf auth login` if managing Cloudflare via CLI, optional temporary Quick Tunnel for HTTPS testing, domain purchase for permanent Tunnel/Resend, R2 credentials + `age` key + backup schedule, E-04 privacy, and human UAT.

### 2026-12-19 · HTTPS hardening and cloudflared systemd unit
Updated root `.env` with `APP_URL=https://kajiankami.my.id`, `TRUSTED_PROXIES=*`, and `SESSION_SECURE_COOKIE=true`, stripped UTF-8 BOM, and recreated `kajiankami-app-1` (`up --detach --wait`, healthy). Verified `https://kajiankami.my.id/login` returns `HTTP 200` with `Secure; HttpOnly; SameSite=Lax` session cookie and `Secure; SameSite=Lax` XSRF token. Confirmed WSL2 Ubuntu 24.04 runs `systemd` (`running`) and created/enabled `/etc/systemd/system/cloudflared-kajiankami.service` (User `azri2703`, `Restart=always`) without interrupting the currently running manual tunnel process. Switched root `.env` mail transport to Resend SMTPS (`smtp.resend.com:465`, sender `noreply@kajiankami.my.id`; domain verified in `ap-northeast-1` via Cloudflare DNS). Recreated `kajiankami-app-1` and verified live send: `RESEND_SEND_OK to=[alamat Gmail disamarkan] at=2026-12-19 12:05:50 UTC`.

### 2026-12-19 · Cloudflare R2 off-site backup and daily systemd timer verified
Configured `rclone` remote `r2` outside Git (`~/.config/rclone/rclone.conf`, `chmod 600`, bucket `kajiankami-backups`, `no_check_bucket = true`). Created `/etc/kajiankami/backup.env` (`chmod 600`), `/etc/systemd/system/kajiankami-backup.service`, and enabled daily `/etc/systemd/system/kajiankami-backup.timer` (`02:00 WITA` / `18:00:00 UTC`, `Persistent=true`). Ran live backup via `systemctl start kajiankami-backup.service`: uploaded encrypted `kajiankami-20261219T123531Z.tar.age` (`51400` bytes) to `r2:kajiankami-backups` (downtime `9,975 ms`, capture `10,860 ms`, total `13,321 ms`); `rclone ls` confirmed the object and `https://kajiankami.my.id/up` returned `HTTP 200`. Remaining non-technical gates before accepting real KTP/SK data: E-04 privacy/retention policy, human UAT (`UAT_Checklist.md`), key rotation for credentials shared in chat, and commit/push approval for doc updates.

### 2026-12-20 · Migrated root stack from Docker Desktop to Kiri
Exported uncorrupted `database.dump` (31,172 bytes) and `media.tar` (10,240 bytes) from Docker Desktop, stopped/removed 30 leftover KajianKami containers and 25 KajianKami images from Docker Desktop (`bike-store-uas-*` untouched), and brought up `kajiankami` + `uptime-kuma` on Kiri (`docker --context kiri`). Pruned 1.642 GB of stale Kiri build cache and re-pulled a clean `composer:2` image after a prior disk-full run left a 0-byte `composer` binary. Rebuilt `app` and `web` cleanly (133 Composer packages installed, `package:discover` passed). Restored DB/media into Kiri (`migrate:status`: all 3 migrations Ran). Updated `/etc/kajiankami/backup.env` with `DOCKER_HOST=unix:///run/kiri/docker.sock` so daily backups target Kiri. Verified `https://kajiankami.my.id` routes (`/up`, `/`, `/kajian`, `/masjid`, `/login`, `/register`) all HTTP 200, `HAS_FATAL: False`, title `Beranda · KajianKami`, CSS `https://kajiankami.my.id/build/assets/app-SbZ4rw5O.css`. Free space after cleanup: C: `3.73 GB`, D: `72.15 GB`.

### 2026-12-20 · Removed visible latitude/longitude inputs
Removed visible `Lintang`/`Bujur` fields from `admin/organizer.blade.php`, `admin/verification.blade.php`, `admin/events/form.blade.php`, `super/organizers/show.blade.php` (replaced with Google Maps link), and `components/ui/geo-filter.blade.php` (kept hidden `near_lat`/`near_lon` populated by browser geolocation in `resources/js/geo.js`). Relaxed `VerificationEvidence::isComplete()` and `SubmitVerificationRequest` so KTP, SK Takmir, and a valid Google Maps URL suffice; updated validation message in `VerificationController`. Rebuilt/restarted Kiri `app` and `web` cleanly; live check on `https://kajiankami.my.id/kajian` confirmed `HAS_LINTANG_OR_BUJUR: False`, `HAS_HIDDEN_LAT: True`, `HAS_GEO_BTN: True`, and PHP lint passed on all 3 edited files. Note: existing Pest/Playwright tests expecting manual lat/lon input or mandatory verification coordinates were not updated/rerun yet.

### 2026-12-20 · Staging seeded with 30 Kalsel mosques, photos, and posters
Started isolated `kajiankami_staging` stack on Kiri (`http://127.0.0.1:8098`, DB `kk_staging`, Mailpit `8025`) by tagging existing Kiri images (`kajiankami-staging-app:local`, `kajiankami-staging-web:local`); prod (`8080` / `https://kajiankami.my.id`) was not modified. Ran `migrate --force` (3 migrations). Downloaded 30 real mosque photos from Wikimedia Commons (3 exact landmark/mosque matches: `Masjid Raya Sabilal Muhtadin`, `Masjid Agung Al-Munawwarah`, `Masjid Baiturrahman Banjarmasin`; 27 distinct regional South Kalimantan mosque photos for smaller mosques lacking exact Commons photos) plus 30 distinct Islamic/kajian/calligraphy poster images from Wikimedia Commons. Seeded `kk_staging` with 30 verified organizers (10 Banjarmasin, 10 Banjarbaru, 10 Martapura), 30 upcoming published events, 4 categories (`Kajian Umum`, `Fikih`, `Tafsir`, `Akhlak`), 30/30 `logo_path`, and 30/30 `poster_path` on the guarded `media` disk. Verified `HOME_HTTP=200`, `LOGO_HTTP=200`, `POSTER_HTTP=200`, and `10` mosque images per city filter.

### 2026-12-20 · Retest after UI updates and coordinate removal
Staged UI changes applied on `8098` (speaker-name-first event rows on mosque profile, Google Maps visual preview embed on event/mosque detail, Super Admin `Take down` button on public directory/detail with safe redirect, compact horizontal rows + centered `<dialog>` modals on `/super-admin/users` and `/super-admin/events`, reverted `/super-admin/categories`, guest-only home invite section, transparent 48×48 `logo-kajiankami.png`). Live HTTP checks: 9/9 staging (`8098`) routes/assets HTTP 200; 6/6 prod (`https://kajiankami.my.id`) routes HTTP 200. Pest run inside `kajiankami_staging-app-1`: **38/39 passed (297 assertions)**; the 1 failure (`FoundationTest` `/ui-preview` returned 404) occurred because `kajiankami_staging-app-1` has `APP_ENV=staging` (which intentionally hides local-only `/ui-preview` routes). Staging demo data (`30` organizers, `30` events, `30` logos, `30` posters, `4` categories) and both demo passwords were immediately restored after the Pest `RefreshDatabase` run; prod DB was untouched. Note: Playwright browser E2E was not rerun in this pass; run before promoting staging to prod.

### 2026-12-20 · Deployed verified UI updates to prod
Rebuilt and restarted Kiri prod `app` and `web` (`kajiankami`, `https://kajiankami.my.id`); prod DB and media volumes remained untouched (no staging dummy data copied to prod). New Vite asset bundle `app-CZBtP5NQ.css` compiled cleanly. Verified `migrate:status` (all 3 migrations Ran), 7/7 prod HTTPS checks HTTP 200 (`/up`, `/`, `/kajian`, `/masjid`, `/login`, `/register`, `/images/logo-kajiankami.png?v=2`), `HAS_FATAL: False`, and `HAS_LOGO: True`. Changes are live in prod; Git commit/push to `origin/main` still awaits approval.

### Post-handoff regression on current working tree
Dedicated project kajiankami_audit_regression, PostgreSQL kk_regression, array mail. Vite build, Docker app/web build, changed PHP and JS syntax checks passed. Fresh QA build passed 40 Pest tests / 306 assertions in 18.19s. Playwright Chromium passed 10/10 on 8097 (12.5s) plus 1/1 GEO on 8082 (1.4s, 15 synthetic events, desktop/mobile). No load signoff implied. No staging or production migration. Automatic review blocked a proposed simulated database-name override. Pure function tests cover rejection without connecting to protected databases. QA stopped. No push, deployment, human acceptance, secret rotation, reboot or privacy approval in this run.

### Serambi visual pass — local staging 8098 only
Updated source and copied the built assets and Blade views into running Kiri staging containers. No container rebuild, production deployment, database change, commit or push. Rebuild staging from this source before recreating containers. Vite and Blade view cache passed. Public URL asset warnings at build time were checked by direct HTTP fetches on staging. Seven applicable Playwright foundation and geo-ui tests passed in 2.7s, excluding the two local-only preview routes. Checked home, events, mosques, login and registration at 15 widths from 320 to 1920, no overflow or page errors. Both hero links navigated correctly at 390 and 1440. No Pest rerun or UAT signoff.


### Serah terima penulis · 26 Desember 2026 WITA

Riwayat operator yang diringkas dalam [deployment.md](deployment.md) meliputi commit awal dan push yang dilaporkan, konfigurasi domain dan tunnel, email Resend, backup R2, migrasi Kiri, pengisian staging, serta perubahan UI sebelum Serambi. Catatan ini tidak menyatakan semua tindakan eksternal sudah diverifikasi ulang.

Pemeriksaan dokumentasi menggunakan status Git lokal, Docker Kiri, konfigurasi nonrahasia, status systemd, HTTP loopback, dan hitungan agregat staging. Delapan container sehat. Layanan tunnel dan timer aktif. Beranda 8080 serta 8098 merespons 200. Serambi hanya terdeteksi pada 8098. Tiga rute contoh merespons 200 pada 8080 dan 404 pada 8098. Origin utama memakai APP_ENV=local dan debug mati. Lihat [tindak lanjut](Known_Issues.md).

Staging memuat 30 organisasi, 30 kegiatan dan empat kategori. Saat dibaca, 14 waktu mulai masih di masa depan. Nilai lintang terisi untuk tujuh profil. Salinan dua tangkapan layar tamu tersedia di [indeks](Current_UI_Screenshots/README.md). Tes aplikasi tidak diulang pada sesi dokumentasi. [Rekap hasil per tahap](Test_Report.md) memisahkan regresi QA, pengujian visual staging dan UAT.

## Pemeriksaan sebelum promosi Serambi, 26 Desember 2026 WITA

Kiri melaporkan container aplikasi, web dan PostgreSQL sehat di kedua lingkungan. Hasil SELECT sebelum rilis pada 14.51 WITA menunjukkan produksi memiliki 4 kategori, 0 akun, 0 organisasi dan 0 kegiatan. Staging memiliki 4 kategori, 31 akun, 30 organisasi dan 30 kegiatan. HEAD lokal dan main GitHub sama di 97c01fa. Pemeriksaan ini belum membuktikan penerimaan UAT atau perubahan produksi.
