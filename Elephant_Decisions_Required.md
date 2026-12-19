# Elephant decision register after final E-01/E-02/E-03 approval

| ID | Status | Effect |
|---|---|---|
| E-01 | APPROVED | Exact five-table schema in root `Elephant_Final_Contract_E01_E02_E03.md` v1.0. Domain migrations authorized after isolated tests and existing-data checks. |
| E-02 | APPROVED | Exact state/authorization/HTTP rules in the same final contract. Policies and backend default deny required. |
| E-03 | APPROVED | Exact named routes, form keys, media, Fortify and pagination rules in the same final contract. |
| E-04 / O-01 | OPEN — ELEPHANT DECISION REQUIRED | Real KTP/SK handling, legal basis/privacy notice, post-closure retention, deletion including backup expiry, public go-live. Use synthetic documents during development/UAT. |
| E-05 / O-02 | APPROVED — LOCAL IMPLEMENTATION | Browser/manual geolocation, 1/5/10/25 km, Haversine nearest-first, alternate event coordinates and denied-permission fallback. See `Elephant_Decision_E05_GEO_2026-12-18.md`. Final UX remains E-06. |
| E-06A / O-05 interim | APPROVED — INTERIM UI BASELINE | Figma is the interim design source. Preserve current UI, adjust only for features, use Blade components/tokens and basic accessibility; final visual approval does not block implementation. Root `Elephant_Amendment_E06A_Interim_UI_UX.md`. |
| E-06 / O-05 remaining | OPEN — ELEPHANT DECISION REQUIRED FOR FINAL ACCEPTANCE | NFR-04 status: **Preliminary Local Verification Passed; Final Acceptance Pending** from the 18 Desember populated synthetic probe. Final redesign/visual approval, browser targets, NFR-04 method/dataset/signoff, and usability/human UAT remain final gates; they do not block feature work. |
| E-07 / remaining O-04 | OPEN — ELEPHANT DECISION REQUIRED | Git remote/branch/reviewer, Windows/WSL/Docker startup and operational owner. Docker Desktop WSL2 backend remains the selected runtime; Kiri evaluation is deferred as a future improvement by Elephant's 18 Desember UI/UX preparation directive. |

Production Cloudflare domain/token, R2 credentials and Resend credentials are configuration dependencies, not permission to expose services or real documents. They remain unavailable in this workspace. No commit or push without Elephant approval.

### 2026-12-18 · E-06
Earthen Luxe is available for local review. Visual acceptance, UAT and NFR-04 remain open.

### Initial service area
Confirm the provisional list Banjarmasin, Banjarbaru, Martapura. The UI treats Martapura as a locality for search.
