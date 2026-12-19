# Contract Compliance Matrix

17 Desember 2026 WITA. Urutan otoritas: final Elephant E-01–E-03 → Decision Register/ADR terkunci → kontrak EGM final → PRD konsolidasi → draft/handoff. Elephant mengklarifikasi bahwa proposal PengajianOS di Downloads adalah versi lama dan tidak ada versi yang lebih baru. ADR-06 tetap merujuk target NFR proposal itu; keputusan arsitektur lebih baru mengungguli usulan lama yang bertentangan. `PASS` berarti kesesuaian yang ditunjang source dan uji yang disebut, bukan penerimaan UAT.

| ID / kontrak | Requirement dan kriteria | Source aktual | Bukti uji | Status / temuan |
|---|---|---|---|---|
| DEC-01–04 | Monolith Laravel 13/PHP 8.4, Blade/Tailwind/Vite, PostgreSQL 18, Docker Desktop/WSL2/Nginx | `composer.json`, `Dockerfile`, `compose.yaml`, `resources/css/app.css` | build Compose dan `/up` 200; WSL Ubuntu-24.04/systemd running | PASS lokal |
| DEC-05–07 | DB internal, volume persisten, backup, Pest/Playwright/CI | `compose.yaml`, `ops/backup.sh`, `ops/restore-isolated.sh`, `.github/workflows/wave0-foundation.yml` | restore audit 8 tabel; 18 Pest/4 Playwright; CI remote belum dijalankan | PARTIAL RV-05/15 |
| DEC-08–09, ADR-02 | Kajian gratis, jamaah anonim, satu akun satu organisasi, lima tabel domain | `database/migrations/2026_12_14_000001_create_domain_tables.php:10-163`, `routes/web.php:16-23` | schema audit 5 domain + 3 teknis, `OrganizerTest.php` | PASS |
| ADR-01/01A, VER | KTP, SK wajib, lokasi Google Maps, review manual | `VerificationController.php:25-86`, `OrganizerReviewController.php:63-105`, `config/filesystems.php`, FormRequest | `VerificationTest.php`; `/storage/secret.txt` 404 | FAIL RV-01/16, E-04 |
| ADR-03 | Soft delete event dan slug permanen | migration trigger `:118-149`, `EventController.php:116-124`, `Event.php` | `EventTest.php` | PASS |
| ADR-04 | Logo/poster MVP, generator P2 | `StoreOrganizerRequest.php`, `StoreEventRequest.php`, media controllers | Pest media/directory | PASS P0; P2 NOT APPLICABLE |
| ADR-05 | Filter GET dan reload | `PublicDirectoryController.php:27-111`, Blade public lists | `PublicDirectoryTest.php`, Playwright public filter | PASS |
| ADR-06 / NFR | Proposal sumber utama untuk target | PRD konsolidasi `docs/planning/PRD.md:24-25`; proposal lama Downloads, NFR paragraf 312–345 | Elephant menegaskan tidak ada versi lebih baru; target cocok dengan ringkasan | PASS sumber RV-07; acceptance tetap BLOCKED RV-14 |
| E-01 users | email lowercase unik, role, active, UTC | migration `:10-22`, `CreateNewUser.php` | AuthenticationTest | PASS |
| E-01 organizers | unique owner/slug, koordinat pair/range, verified metadata, private paths | migration `:26-62`, trigger; `Organizer.php` | migration/rollback, OrganizerTest | PASS schema; RV-02 controller |
| E-01 events | FK, mode/status checks, unique slug, soft delete, timestamps | migration `:66-101`, `Event.php` | migration/rollback, EventTest | PASS |
| E-01 categories/pivot | active category, unique slug/name, pivot PK/FK | migration `:105-117`, `EventInput.php:28-37` | AdministrationTest | PARTIAL RV-09 race |
| E-02 auth/roles | active+verified organizer, Super Admin private, deny wrong role/tenant | middleware, `OrganizerPolicy.php`, `EventPolicy.php`, `routes/web.php:25-71` | Authentication/Administration/Event/Verification tests | PASS sampled; edge gaps RV-06 |
| E-02 verification | submit queue, reject/approve/suspend/restore, invalidation | `VerificationController.php`, `OrganizerController.php:50-84`, `OrganizerReviewController.php` | Organizer/Verification tests | FAIL RV-01/02 |
| E-02 event | draft/publish/unpublish, execution, moderation, soft delete | `EventController.php:43-205`, `EventModerationController.php` | EventTest | PASS sampled; category race RV-09 |
| E-02 public visibility | only verified active owner + published visible nondeleted event | `Organizer.php::scopePublicEligible`, `Event.php::scopePublicEligible`, public/media/calendar controllers | PublicDirectoryTest | PASS sampled |
| E-03 named routes | public/admin/super routes exact; Fortify auth | `routes/web.php:16-77`, `config/fortify.php` | `php artisan route:list`, FoundationTest | PASS; approved technical preview and P1 ICS documented |
| E-03 forms/validation | allowlists, CSRF, WITA, file type/size, GET filter, pagination 12/15 | `app/Http/Requests`, `EventInput.php`, controllers, Blade | Pest; Playwright filters | PARTIAL RV-02/06 |
| E-03 private/public media | private disk, no symlink, auth stream, public eligibility/no-store | `config/filesystems.php:7-26`, media controllers, `docker/nginx.conf:15-18` | `/storage/secret.txt` 404, Verification/PublicDirectory tests | PASS sampled; RV-01 stale evidence |
| FR-01 AUTH | register/login/reset/email verified | Fortify config/actions/providers/views | AuthenticationTest | PARTIAL: email delivery/reset browser UAT open |
| FR-02 ORG | one profile and edit | `OrganizerController.php`, organizer view | OrganizerTest | FAIL RV-02 |
| FR-03/04 EVENT | CRUD, state, poster | `EventController.php`, forms/policy | EventTest | PASS sampled |
| FR-05–08 DIRECTORY | lists/detail, filters, schedule/archive/status | `PublicDirectoryController.php`, public Blade | PublicDirectoryTest, Playwright empty | PARTIAL: populated browser UAT open |
| FR-09/10 | tenant isolation, Super Admin review/categories/account/moderation | policies, super controllers | Event/Verification/Administration tests | PASS sampled; RV-01/04 |
| FR-11–13 P1 | WhatsApp/share, ICS, dashboard counts | event detail, `PublicCalendarController.php`, dashboard views | source review, no dedicated P1 test | PARTIAL RV-06 |
| FR-14 P2 | poster generator | no source | deferred by PRD | NOT APPLICABLE MVP |
| GEO / E-05 (update 18 Desember) | browser/manual nearest, four radii, Haversine and alternate event location | `Elephant_Decision_E05_GEO_2026-12-18.md`, migration, `GeoFilter.php` | 4 GEO Pest, 3 GEO browser checks, k6 populated 60/60 | PASS lokal; final UX/NFR E-06 |

Semua route E-03 dapat dilacak pada `routes/web.php`; semua field E-01 pada migration dan `KajianKami_EGM_Wave0/docs/architecture/Data_Dictionary.md`. Tidak ditemukan tabel domain keenam atau fitur pembayaran. Route preview privat dan P1 ICS tercatat dalam `Route_Form_Contract.md`; tidak dinilai drift tanpa persetujuan baru.
