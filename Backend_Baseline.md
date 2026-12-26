# Backend Baseline before final UI/UX redesign

**Pembaruan 26 Desember 2026 WITA.** Persyaratan verifikasi dan interaksi GEO berubah. Lihat [rekonsiliasi](Contract_Reconciliation.md). [Panduan agen penulis laporan](Handoff_Agen_Penulis_Laporan.md) memuat bukti terbaru.

## Baseline terdahulu

**18 Desember 2026 WITA.** Keep this functional baseline while redesigning Blade/Tailwind. E-06A allows the current interim UI; final redesign must not alter business rules without a separately reviewed contract change.

- Stack: Laravel 13/PHP 8.4, PostgreSQL 18 local, Fortify, Policies, Blade/Tailwind 4, Nginx/PHP-FPM, Docker Compose. Five domain tables (`users`, `organizers`, `events`, `categories`, `event_categories`) plus `migrations`, `sessions`, `password_reset_tokens`.
- Data: UTC `timestamptz`, Asia/Makassar form/display; immutable organizer owner and slugs; event soft delete; FK RESTRICT; server/database status constraints; E-05 nullable paired event coordinate columns.
- Authorization: server-side Form Requests, Policies and active-account checks; default deny; foreign tenant 404, wrong role 403; private verification media and guarded public logo/poster delivery.
- Public GET contract: existing directory filters and pagination plus optional paired `near_lat`, `near_lon`, `radius` 1/5/10/25; Haversine nearest-first; alternate event coordinates override organizer coordinates; no physical GEO for online-only events.
- Media/storage: Docker Media Volume, private KTP/SK, no public storage symlink; age/rclone backup with web/app quiescence, lock and failure recovery. Only synthetic identity fixtures are authorized.
- Invariants tested: 39 Pest tests/299 assertions, 8 audit browser passes/1 conditional skip, 1 populated GEO browser pass, 44 named routes matched, five domain tables, k6 GEO 60/60 HTTP and 120/120 checks. NFR-04 final acceptance remains pending.

## Reproducibility markers (SHA-256, local files)

| File | SHA-256 |
|---|---|
| `routes/web.php` | `5f51439b86609899bbed4bd2cf59eacd072095ca8975ee2196e40852ade5513e` |
| `app/Http/Controllers/PublicDirectoryController.php` | `81a00414a785f4808e67b73b9858a8f830a5b395dad1c994d0c9bbe7350e2758` |
| `app/Support/GeoFilter.php` | `75757b84a4937a079a3c04f1484c815f695eb8be066ea20b76dee4b2f4c8bf92` |
| `database/migrations/2026_12_14_000001_create_domain_tables.php` | `fc94e96407b0d78534c59f333484c342b37c375f2597537c4de6d26e193335b8` |
| `database/migrations/2026_12_18_000000_add_event_geo_coordinates.php` | `5c7523ab982184e561ab60e863011c6f010158c4f20be53d9c4ee7fe1bff8674` |
| `composer.lock` | `92605f4ff59151986de95d4d967ba2b0dc78e107ee0d260a8b3f960f52e3b793` |

There is no Git commit in this repository; hashes identify this local baseline, not a signed release. Before accepting redesign, repeat Pest, Playwright, route/schema drift checks and NFR/visual regression on comparable synthetic fixtures.

## Functional baseline by role — design preparation

| Role | Must remain functional after redesign |
|---|---|
| Pengunjung | Browse public home, mosque and event directories/details without an account; GET filters/pagination, GEO manual/browser/fallback, guarded logo/poster, WITA date/status labels, ICS and share |
| Penyelenggara | Fortify registration/login/reset/verify email; one permanent organizer/slug, private synthetic evidence, verification submission/review result, draft/event editing, eligible publication/status actions, own media and dashboard counts |
| Super Admin | Review submitted organizers and private evidence, approve/reject/suspend/restore with reasons, moderate events, manage categories/accounts and see dashboard statistics |

`UI_Page_Inventory.md` maps every current page to its route, role and Blade template. `UI_State_Matrix.md` records normal/empty/loading/error/success/unauthorized/disabled variants. `UI_Component_Inventory.md` records the two layouts, seven UI components, seven color tokens and GEO JavaScript hooks. The visual baseline contains **70 desktop/mobile screenshots** in `Current_UI_Screenshots/`; 403/404 are live HTTP responses, 419/500 are explicitly labeled template renders. A reproducible `tests/e2e/design-fixture.php` creates only `@example.test` accounts, a verified and pending synthetic organizer, public and draft events, and a category in the isolated `kajiankami_audit_` project; `tests/e2e/capture-design-baseline.mjs` generates an ephemeral password and holds it only in memory. The root database was not seeded.

Docker Desktop remains the locked runtime for this stage; Kiri evaluation is deferred. Preparation changed documentation and audit-only capture tooling, not business logic, schema, route names or current UI.
