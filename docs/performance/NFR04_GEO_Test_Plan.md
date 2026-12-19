# NFR-04 GEO follow-up plan and execution

**18 Desember 2026 WITA.** Status Elephant: **NFR-04 — Preliminary Local Verification Passed. Final Acceptance Pending.** The populated directory probe is the initial evidence. ADR-06's proposal target remains unchanged. E-05 still controls GEO source, radius, order, fallback and event location; E-06 controls the final measurement method and signoff.

## Isolated environment and fixture

Use the dedicated `kajiankami_nfr_probe_20261218` Compose project on `http://127.0.0.1:8082`, with its own database/media volumes. Its existing dataset contains 60 synthetic verified organizers and 1,200 events. Check that the approved GEO scenario has a visible **synthetic** result marker and coordinates after E-05 is implemented. Extend or replace only a fresh, guarded synthetic fixture if the approved GEO contract requires it; do not reset any populated volume. Never use real KTP/SK, production credentials, or a public endpoint.

## Prepared probes

- `tests/performance/nfr04-geo.k6.js`: 20 virtual users, three iterations each, HTTP 200 and expected synthetic marker checks. It reports timings and failures; it deliberately has **no final acceptance threshold** because E-06 has not chosen the metric, duration or network profile. It ran through a temporary k6 container on the isolated NFR web network.
- `tests/e2e/geo-nfr.spec.js`: desktop 1440 px and mobile 390 px, HTTP 200, visible synthetic result and no horizontal overflow. It passed after explicit enablement on the isolated origin. This verifies basic interim UI behavior under E-06A, not final visual acceptance.

After GEO is implemented, set `NFR04_GEO_READY=1`, `NFR04_GEO_PATH` to the approved path and query, and `NFR04_GEO_MARKER` to a visible synthetic fixture string. For k6 also set `NFR04_BASE_URL=http://127.0.0.1:8082`; run `k6 run tests/performance/nfr04-geo.k6.js`. For Playwright set `WAVE0_BASE_URL=http://127.0.0.1:8082`; run `npx playwright test tests/e2e/geo-nfr.spec.js`. Both probes refuse or skip unprepared GEO cases. Record exact versions, fixture counts, URL, result JSON, error count and timing distribution in a dated evidence file.

Repeat the same scenarios after Elephant approves the final UI/UX redesign, then run the wider visual regression and human usability/UAT. Compare like-for-like fixture and environment before interpreting a change. Only Elephant can set the final NFR-04 acceptance method and status; do not infer it from these local probes.

Actual first GEO run and limits: [`NFR04_GEO_Probe_2026-12-18.md`](NFR04_GEO_Probe_2026-12-18.md).
