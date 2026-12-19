# NFR-04 GEO populated probe — local follow-up

**18 Desember 2026 WITA. Status Elephant remains: NFR-04 — Preliminary Local Verification Passed. Final Acceptance Pending.** E-05 GEO was implemented before this run. No proposal target, index, or production setting was changed based on the result.

The existing isolated `kajiankami_nfr_probe_20261218` PostgreSQL/media volumes retained 60 verified synthetic organizers, 1,200 synthetic events, and 1,080 public eligible events. The additive event-coordinate migration ran without reset. GEO GET path: `/kajian?near_lat=-5.147665&near_lon=119.432732&radius=1`; expected marker `Kajian NFR Sintetis`. k6 ran in a temporary container sharing the NFR web container network namespace, querying `127.0.0.1:80`; no public endpoint or real data.

| Check | Actual result |
|---|---:|
| k6 scenario | 20 VU, 3 iterations each, 60 requests |
| HTTP failures | 0/60 |
| HTTP 200 and synthetic marker checks | 120/120 passed |
| HTTP duration average / median | 367.84 / 403.27 ms |
| HTTP duration p95 / maximum | 452.87 / 471.52 ms |
| Playwright GEO desktop/mobile | 1/1 passed on port 8082 |

This is a short, warmed, local container run; it does not simulate Internet latency, mixed authenticated traffic, a long sustained load, or the final UI. The k6 scenario defines no acceptance threshold because E-06 still owns the final measurement method and signoff. Repeat after the final UI/UX redesign and approved E-06 method. Existing `tests/performance/nfr04-geo.k6.js` and `tests/e2e/geo-nfr.spec.js` are the reproducible probes; the `grafana/k6:latest` image resolved to digest `sha256:3d8e5c7f1d53ec59408c2ffbd9943602a0985ffcbd4a2430ec00f3ffca89796e` for this run.
