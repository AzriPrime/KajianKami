# Security Audit Report

17 Desember 2026 WITA; lokal, data sintetis, tanpa penetration test terhadap layanan publik. Source dan tes terpasang memberi bukti berikut.

| Kontrol | Pemeriksaan dan bukti | Status |
|---|---|---|
| Authentication/roles | Fortify registration role tetap; `AppServiceProvider.php:45-53` menolak inactive login; middleware cek status DB setiap request; private routes memakai auth/verified/role | PASS sampled |
| Throttle login | `config/fortify.php:16` null berarti pipeline bawaan `EnsureLoginIsNotThrottled` dipakai; vendor `AuthenticatedSessionController.php:86` diverifikasi | PASS static; brute-force HTTP NOT TESTED |
| CSRF/session | Blade `@csrf`, Laravel web middleware, session DB; `.env.example` debug false | PASS static; 419/secure cookie HTTPS NOT TESTED |
| Ownership/IDOR | `EventController.php:197-204` scoped organizer; `PrivateMediaController.php:21-24` owner; private evidence owner/reviewer route | PASS Pest sampled; matrix semua endpoint PARTIAL |
| Public eligibility | `Organizer`/`Event` scopes dipakai list/detail/media/ICS; `/storage/secret.txt` 404 oleh Nginx | PASS sampled |
| Upload/path | FormRequest `mimes`, `extensions`, max; random `store`; private disks dan no public symlink | PASS static; adversarial MIME/polyglot NOT TESTED |
| DB injection/XSS | query builder bindings pada public filters, Blade `{{ }}` escape; tidak ditemukan raw SQL dengan input GET pada jalur publik | PASS static sampled; fuzz NOT TESTED |
| Mass assignment | `safe()->except`, server writes status/slug/owner, DB immutable triggers | PASS sampled |
| Evidence consistency | submit/approve/restore hanya cek path, download cek file | FAIL RV-01 |
| URL lokasi | `google_maps_url` hanya memakai validasi `url`; link publik diberi label peta | FAIL RV-16 terhadap ADR-01; uji domain adversarial belum dilakukan |
| Secret/PII logs | `.env` ignored, config contoh tanpa secret; `reason` mentah ke log | PARTIAL RV-04 |
| Network exposure | PostgreSQL `internal: true`, tidak ada host port; web hanya 127.0.0.1:8080 root / 8081 audit | PASS local; HTTPS/tunnel NOT TESTED |
| Dependencies | `npm audit --omit=dev` 0; `composer audit --locked` timeout Packagist | BLOCKED RV-08 |
| Backup security | age encryption, checksum, local rclone copy, isolated restore berhasil; key uji di `/tmp` WSL | PARTIAL RV-05; R2/retensi E-04/E-07 |

**Risiko utama:** RV-01 mengizinkan status verifikasi berbasis referensi file yang hilang; RV-16 menerima tautan lokasi selain Google Maps; RV-04 membuka jalur PII melalui alasan bebas ke stderr; E-04 masih melarang dokumen asli. Tidak ada bukti akses publik ke KTP/SK pada pemeriksaan ini, dan itu tidak menyelesaikan kebijakan privasi/retensi.

**Batas:** Tidak diuji serangan penuh CSRF/SQLi/XSS/HTTP fuzz, file polyglot, keamanan tunnel/HTTPS, cookie produksi, atau advisory PHP mutakhir. Status PASS di atas berlaku untuk cabang dan test yang disebut saja.
