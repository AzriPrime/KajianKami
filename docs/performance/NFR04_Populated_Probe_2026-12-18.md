# NFR-04 populated directory probe — exploratory local evidence

**Elephant status, 18 Desember 2026: NFR-04 — Preliminary Local Verification Passed. Final Acceptance Pending.** The populated synthetic result is accepted as early local performance evidence. No optimization is warranted from this result alone; retain the proposal target and repeat measurement after GEO and after the final UI/UX redesign.

**18 Desember 2026 WITA.** This is a technical probe, **not final NFR acceptance**. ADR-06 retains the proposal's initial ≤3 second / 20 concurrent user target; Elephant has not approved the final measurement method, dataset, network profile, browser target or signoff under E-06. E-06A approves only the interim UI baseline.

## Isolation and dataset

Docker Desktop 29.4.2 with WSL2; engine reports 12 CPUs and 7,957,852,160 bytes RAM. App image uses PHP 8.4.29, PostgreSQL 18.7 and the existing Laravel/Blade/Nginx stack. The dedicated Compose project `kajiankami_nfr_probe_20261218` uses a new PostgreSQL database named `kajiankami_nfr_probe`, separate DB/media volumes and loopback port `127.0.0.1:8082`. Before migration the database had **0 tables**. It was migrated to the same five domain plus three technical tables and seeded with four generic categories.

The guarded `tests/performance/seed-directory.php` produced **61 synthetic users** (one reviewer), **60 verified organizers**, **1,200 events**, **1,200 category links**, **1,080 public eligible events**, and **180 synthetic media files** (logo/KTP/SK). All addresses end in `@example.test`; identity images are a 1×1 synthetic PNG. The root database remained **0 users, 0 organizers, 0 events**. No existing database was reset.

## Method and measured output

`tests/performance/probe-directory.mjs` uses Node 24.19.0 and 20 simultaneous HTTP connections. For each scenario it performs three warmup requests followed by **three rounds of 20 concurrent GETs**. A request counts only after HTTP 200 and an expected synthetic content marker are present. Time is measured client-side from request start through complete response body on loopback; each round reports its own p95 (19th of 20), maximum and wall time. The raw result is [`probe-results-2026-12-18.json`](probe-results-2026-12-18.json), timestamp 2026-12-18 04:11:41 UTC (12:11:41 WITA).

| Scenario | Requests / HTTP 200 | Worst round p95 | Maximum individual response | Largest round wall time |
|---|---:|---:|---:|---:|
| `/kajian?q=NFR&city=Makassar` | 60 / 60 | 329 ms | **362 ms** | 365 ms |
| `/kajian?category=hadis&city=Makassar` | 60 / 60 | 207 ms | 207 ms | 208 ms |
| `/masjid?q=NFR&city=Makassar` | 60 / 60 | 138 ms | 138 ms | 139 ms |

Total **180/180 HTTP 200** across nine measured rounds. Playwright foundation on the populated stack also passed **5/5** (desktop/mobile CTA contrast, health, directories, preview and overflow). Fixture script PHP syntax, Node script syntax and Compose config checks passed. WSL initially returned `Wsl/E_ACCESSDENIED` and the Docker daemon was absent; `docker desktop start` restored both. This startup observation does not establish E-07 automatic restart policy.

The same day's `composer audit --locked --no-interaction --format=summary` reported **no security advisories**; `npm audit --omit=dev --audit-level=moderate` reported **0 vulnerabilities**. These point-in-time checks do not replace the release gate's later audit.

## Limits and follow-up

The run is on a single local machine and loopback connection, with generated data, warmed application, no external network, no browser think time and no mixed authenticated traffic. The result cannot establish production latency or the exact proposal metric. The approved E-06 method must specify representative data and network, duration/round count, start/end timing, acceptable percentile, error budget and human signoff. No product threshold, database schema, index or production setting was changed by this probe.

The HTTP probe can be rerun read-only on the existing isolated project with `node tests/performance/probe-directory.mjs http://127.0.0.1:8082`. The dataset seed was intentionally one-time: it requires `KAJIANKAMI_PROBE_PROJECT=kajiankami_nfr_probe_20261218`, the dedicated database name, and empty user/event tables. A new seed run needs a **fresh project/volume and reviewed guard value**; never reset existing project volumes to repeat it.
