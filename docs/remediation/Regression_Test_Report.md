# Laporan regresi setelah remediation

**17 Desember 2026 WITA.** Eksekusi lokal pada Docker Desktop/WSL2. `kajiankami_remediation_finaltests_20261217` adalah database Pest akhir yang baru; `kajiankami_audit_20261217` untuk browser pada `127.0.0.1:8081`; `kajiankami_remediation_schema_20261217` adalah database migrasi kosong. Volume proyek root `kajiankami` tidak di-reset. Semua fixture dan gambar identitas sintetis.

| Pemeriksaan | Perintah/cakupan | Hasil akhir |
|---|---|---|
| PHP feature/security | `docker compose -p kajiankami_remediation_finaltests_20261217 exec -T app composer test -- --colors=never` | **35 passed, 269 assertions**, 15,55 detik pada image/lockfile akhir. Sebelum koreksi izin storage: 14 gagal pada proyek tes awal karena direktori testing tidak dapat ditulis; setelah `Dockerfile` diperbaiki: 35/35 pada DB baru. |
| Browser | `KAJIANKAMI_E2E_PROJECT=kajiankami_audit_20261217 WAVE0_BASE_URL=http://127.0.0.1:8081 npx playwright test --reporter=line` | **6 passed**, 5,6 detik pada image/lockfile akhir. Satu tes journey melakukan registrasi, signed verify, login/logout, profil dan upload logo/KTP/SK, approval, draft+poster, publish, public detail/media/share/ICS, hide/unhide dengan media 404, unpublish. |
| Sintaks PHP | `docs/remediation/check-php-syntax.sh` | **69 file OK** di `app`, `tests`, `database`, `routes`, `config`. |
| Frontend | `npm run build` | **PASS**, Vite 7.3.8, CSS 20,76 kB. |
| HTTP | `Invoke-WebRequest` loopback audit | `/up`, `/`, `/masjid`, `/kajian`: **200** masing-masing. `/health` bukan endpoint yang terdaftar; smoke menggunakan `/up` sesuai test/konfigurasi. |
| Root lokal setelah rebuild | `docker compose -p kajiankami up --build --detach --wait`, HTTP smoke port 8080, `foundation.spec.js` | Semua container sehat; `/up`, `/`, `/masjid`, `/kajian` **200**; **5 Playwright passed**. DB tetap 8 tabel dan 0 akun/organisasi/kegiatan; tidak ada volume yang dihapus. |
| Migrasi | `docs/remediation/check-migrations.sh` + penyelesaian remigrate setelah koreksi assertion skrip | **0→8→1→8** tabel. Laravel mempertahankan tabel ledger `migrations` saat rollback; skrip semula salah mengharapkan 0, lalu dibetulkan. Hanya proyek schema baru yang di-rollback. |
| PHP advisory | `composer audit --locked --no-interaction --format=summary` | Sebelum: **35 advisory/8 paket**; sesudah update sembilan paket kompatibel: **0 advisory**. Cache runtime Composer diberi izin tulis. |
| npm advisory | `npm audit --omit=dev --audit-level=moderate` | **0 vulnerabilities** pada dependensi production. |
| Backup | `run-backup-rehearsal.sh`, `check-restored-media.sh`, `reproduce-backup-race.sh` | Checksum database/media OK; 8 tabel dan 12 path media cocok; race terkontrol berhasil direproduksi. Detail di [Backup Consistency Report](Backup_Consistency_Report.md). |

## Security dan kontrak

Regresi negatif mencakup file bukti hilang, URL Maps host palsu/redirect/port/kredensial, alasan mirip identitas dalam log, kategori nonaktif di koneksi kedua, login lockout, CSRF 419, private document `no-store`, otorisasi tenant, 404 setelah moderasi/unpublish, upload type/size, serta ICS yang di-escape. HTTP authorization tetap diperiksa backend. Tidak ada migrasi domain tambahan; lima tabel domain dan tiga tabel teknis tetap sama. E-01–E-03 tidak berubah.

## Batas pengujian

Pest awal setelah runtime user menjadi `www-data` gagal karena direktori storage testing belum dimiliki user tersebut; setelah koreksi pengujian akhir lulus. Cache Pest dan Composer sekarang dapat ditulis tanpa peringatan izin pada run akhir. Tes browser memakai akun dan media sintetis, belum human UAT. Tidak ada remote CI, load test 20 pengguna sesuai metode E-06, atau pengujian reboot otomatis E-07. Status akhir adalah **siap diajukan** untuk review/UAT sintetis, bukan UAT ACCEPTED atau production ready.
