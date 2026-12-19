# Audit Execution Log

17 Desember 2026 WITA. Semua mutasi DB/media dilakukan pada Compose project `kajiankami_audit_20261217` dan restore project `kajiankami_audit_restore_20261217`, bukan project root `kajiankami`. Tidak ada source fix, commit, push, dokumen identitas asli, atau deployment publik. Port audit hanya `127.0.0.1:8081`. Perintah ringkas di bawah mencatat exit aktual; shell wrapper output yang tidak penting dihilangkan.

| No | Perintah / pemeriksaan | Exit | Hasil aktual / bukti |
|---|---|---:|---|
| 1 | `git status --short` | 0 | repo lokal berisi file belum di-commit; tidak ada commit/push |
| 2 | pencarian `rg --files` repository, `D:\Azri`, lalu Downloads; ekstraksi DOCX lama | 0 | proposal KajianKami berjudul internal KajianKami ditemukan dengan nama file lama `Proposal_UTS_LSV_PengajianOS_BAB_I-V_Lengkap.docx`, modifikasi 5 November 2026; NFR paragraf ekstraksi 312–345 cocok dengan ringkasan PRD. Elephant kemudian menegaskan tidak ada versi proposal lebih baru, RV-07 PASS |
| 3 | `docker compose -p kajiankami_audit_20261217 up --build --detach --wait db app` | 0 | app running, PostgreSQL healthy |
| 4 | `... exec -T app php artisan migrate --force` | 0 | dua migration ran pada DB audit baru |
| 5 | `... exec -T app php artisan migrate:rollback --step=1 --force` | 0 | domain migration rolled back; tersisa `migrations`, `password_reset_tokens`, `sessions` |
| 6 | `... exec -T app php artisan migrate --force` | 0 | domain migration ran ulang |
| 7 | `... exec -T db psql ... pg_tables` dan katalog schema | 0 | 8 tabel total: 5 domain + 3 teknis; 79 constraints, 21 indexes, 17 kolom timestamptz, 3 triggers |
| 8 | `... exec -T app composer test` | 0 | 18 Pest tests passed, 165 assertions, 6.56s |
| 9 | `composer lint` dalam app audit | 1 | script tidak didefinisikan di `composer.json`; diganti PHP syntax lint langsung |
| 10 | `find app bootstrap config database routes tests -name '*.php' ... php -l` | 0 | 63 PHP files syntax OK |
| 11 | `composer audit --locked --no-interaction` | 1 | `repo.packagist.org` port 443 timeout; cache mungkin usang, RV-08 |
| 12 | `npm audit --omit=dev --audit-level=moderate` | 0 | 0 vulnerabilities untuk npm production scope |
| 13 | `docker compose -f compose.yaml -f docs/review/compose.audit.yaml -p kajiankami_audit_20261217 up --build --detach --wait web` | 0 | web/app/db started, DB healthy, port 8081 loopback |
| 14 | PowerShell `Invoke-WebRequest` smoke | 0 | `/`, `/masjid`, `/kajian`, `/login`, `/up` 200; `/admin/organizer`, `/super-admin/organizers` 302 login; `/storage/secret.txt` 404; 404 custom Indonesia juga diverifikasi. PowerShell mencetak warning redirect saat `MaximumRedirection 0`, tetapi status 302 terbaca |
| 15 | `WAVE0_BASE_URL=http://127.0.0.1:8081 npm run test:e2e` | 0 | 4 Playwright tests passed (1.8s) |
| 16 | Chromium screenshots 1440px/390px | 0 | [`public-home-desktop.png`](public-home-desktop.png), [`public-home-mobile.png`](public-home-mobile.png), visual RV-03 |
| 17 | `wsl -l -v`; `wsl -d Ubuntu-24.04 -- ... systemctl is-system-running` | 0 | Ubuntu-24.04 WSL2 running; systemd `running`; docker/age/rclone tersedia |
| 18 | awal perintah age via PowerShell inline | 1 | quoting `$recipient` gagal; tidak ada backup di langkah ini; kemudian script audit mandiri dipakai |
| 19 | `wsl -d Ubuntu-24.04 -- bash .../docs/review/run-backup-audit.sh` | 0 | age encrypted backup → rclone local → hash `database.dump: OK`, `media.tar: OK` → isolated `pg_restore`; 8 tabel pulih. Media sumber kosong; tidak membuktikan file media nonempty atau remote R2 |
| 20 | `php artisan route:list --except-vendor --compact` | 1 | opsi `--compact` tidak tersedia; tidak terkait aplikasi, diulang dengan opsi benar |
| 21 | `... php artisan route:list --except-vendor` | 0 | 48 route aplikasi/previews terdaftar |
| 22 | `php -v`, PostgreSQL `SELECT version()` | 0 | PHP 8.4.28, PostgreSQL 18.7 |
| 23 | Node 20 concurrent fetch `/kajian?q=sintetis` | 0 | 20/20 HTTP 200; max 312ms, wall 356ms; direktori kosong, bukan acceptance NFR |
| 24 | Chromium computed style `a.bg-brand-800` | 0 | CTA “Cari kajian”: background `rgba(0, 0, 0, 0)`, color `rgb(255, 255, 255)`; RV-03. Percobaan selector pertama salah sasaran lalu diulang benar |
| 25 | klarifikasi Elephant setelah laporan awal | N/A | “PengajianOS itu versi lama, tidak ada versi terbaru.” Laporan diperbarui: tidak ada lagi blocker konfirmasi versi; E-06 metode/signoff tetap OPEN |

Backup audit tersimpan sementara di `/tmp/kajiankami-audit-backups` dan `/tmp/kajiankami-audit-remote` WSL; kunci uji di `/tmp/kajiankami-audit-20261217.key`. Proyek audit/restore dibiarkan untuk inspeksi, tidak menyentuh volume root. Script pendukung ada di [`run-backup-audit.sh`](run-backup-audit.sh); override port di [`compose.audit.yaml`](compose.audit.yaml). Karena arsip audit tersimpan lokal dan key uji berada di `/tmp`, jangan gunakan untuk production. Perintah `docker compose down` tanpa `--volumes` aman untuk menghentikan container setelah review; audit ini tidak menghapus volume.
