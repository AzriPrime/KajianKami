# Test Coverage Matrix

Pengujian diulang pada proyek `kajiankami_audit_20261217` (DB/media terpisah) tanggal 17 Desember 2026. Automated pass tidak menutup human UAT. Kolom gap adalah kriteria acceptance yang belum memiliki bukti memadai.

| Requirement | Normal / invalid / unauthorized / edge yang teruji | Bukti | Gap | Status |
|---|---|---|---|---|
| FR-01 auth | register role/email, duplicate/inactive login, verified gate dan role | `AuthenticationTest.php` (3 test) | reset password dan email link nyata, brute-force, CSRF 419, browser journey | PARTIAL |
| FR-02/ADR-02 org | satu owner, mass assignment, protected change, suspended read-only | `OrganizerTest.php` (3) | partial PATCH field opsional RV-02, konflik concurrent create | PARTIAL |
| VER | kelengkapan, queue, private doc/actor, reason reject/suspend | `VerificationTest.php` (3) | stale/missing file RV-01, URL bukan Google Maps RV-16, file MIME/extension adversarial, resubmit dan restore browser | PARTIAL |
| FR-03/04 events | draft/publish, foreign 404, moderation, execution, soft delete | `EventTest.php` (3) | semua pasangan transisi, future completed, concurrent category deactivate RV-09, upload file adversarial | PARTIAL |
| FR-05–08 directory | eligibility across endpoints, WITA date invalid GET | `PublicDirectoryTest.php` (2); Playwright empty directory (1) | pagination dengan >12 data, kategori dan q populated, canceled/archive/postponed browser | PARTIAL |
| FR-09/10 admin | category role/slug, deactivation active access | `AdministrationTest.php` (2); Verification/Event tests | super self/other-admin, error status matrix penuh, audit log sanitasi | PARTIAL |
| E-03 route/media | private media outside public path, Fortify routes, Nginx `/storage/` 404 | `FoundationTest.php` (2); HTTP smoke | protected media with real synthetic file across roles and cache headers in browser | PARTIAL |
| FR-11–13 P1 | source path reviewed | event detail, ICS controller, dashboard views | explicit share URL/WhatsApp, ICS escaping/visibility, count regression | NOT TESTED automated |
| Responsive/accessibility | viewport 390px preview; no horizontal overflow dashboard shells | Playwright 2 tests, two home screenshots | real authenticated forms, keyboard traversal, computed contrast RV-03, a11y scan | PARTIAL |
| Schema/migration | fresh up, rollback one domain step, re-up, 8 tables; 79 constraints, 21 indexes, 17 timestamptz columns, 3 triggers | `Audit_Execution_Log.md` | migration upgrade from real populated dataset intentionally untested | PASS isolated |
| Backup/restore | age/rclone local/checksum/pg_restore, 8 restored tables | `run-backup-audit.sh` exit 0 | media payload nonempty, concurrent writes, R2 remote, schedule/reboot | PARTIAL |
| NFR-04 performance | 20 concurrent HTTP 200, max 312 ms local empty directory | `Audit_Execution_Log.md`; target proposal lama sesuai ADR-06 | dataset representative, metrik/measurement signoff E-06 | BLOCKED |
| Human UAT-00–11 | none accepted by human | `UAT_Checklist.md` | UAT-01–08 NOT TESTED; reviewer signoff all cases | NOT TESTED |

**Totals actually run:** Pest 18/18 pass, 165 assertions; Playwright 4/4 pass; PHP syntax 63 files pass; HTTP public 200, auth redirect 302, `/storage/secret.txt` 404, `/up` 200; migration up/down/up pass; encrypted local restore pass. No coverage percentage is claimed because no line/branch coverage instrument was run.
