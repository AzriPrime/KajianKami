# Matriks cakupan tes setelah remediation

**26 Desember 2026.** Arsip evaluasi. Gunakan [indeks konsolidasi](../../Handoff_Agen_Penulis_Laporan.md) untuk status implementasi dan keputusan terkini.

**17 Desember 2026 WITA.** Referensi baseline: [matriks audit](../review/Test_Coverage_Matrix.md). Hasil lokal final: Pest 35/35 (269 assertion), Playwright 6/6.

| Area/kontrak | Normal | Invalid/edge/unauthorized | Bukti otomatis | Gap tersisa |
|---|---|---|---|---|
| Fortify, E-03 | Register, login/logout, signed email verify, reset | Duplikat, akun nonaktif, throttling/lockout | `AuthenticationTest.php`, `ExtendedAuthenticationTest.php`, browser journey | Mail provider produksi dan human UAT. |
| Profil organisasi, E-01/E-02 | Satu owner, ubah profil, upload logo | Field server-controlled, PATCH parsial, suspended read-only | `OrganizerTest.php`, `RemediationRegressionTest.php`, browser journey | Review UX final E-06. |
| Bukti dan review, E-02/E-03 | KTP/SK sintetis, submit, approve/reject/suspend/restore, private delivery | File hilang, data lokasi tak lengkap, host Maps palsu, foreign tenant, `no-store` | `VerificationTest.php`, `RemediationRegressionTest.php`, browser journey | Retensi/privacy E-04. |
| Kategori dan event, E-01/E-02 | CRUD draft, slug permanen, publish/unpublish, status, soft delete, moderasi | Kategori nonaktif/race, foreign tenant, status ilegal, 404 tersembunyi | `EventTest.php`, `CategoryConcurrencyTest.php`, browser journey | Human usability UAT. |
| Direktori publik, E-03/E-05 | Masjid/kajian terisi, pagination/filter/GEO, detail, media, share/ICS | WITA invalid, eligibility, upload type/size, ICS escaping, mobile overflow, GEO input invalid/denial | `PublicDirectoryTest.php`, `ExtendedDirectoryAndMediaTest.php`, `GeoDirectoryTest.php`, `foundation.spec.js`, GEO/browser journey | Final UX/NFR E-06. |
| Log dan keamanan | Audit metadata untuk review/status | Alasan bebas mirip identitas tak masuk log, CSRF 419 | `LoggingRegressionTest.php`, browser journey | Kebijakan akses/retensi log E-04. |
| Statistik dashboard | Hitungan kegiatan milik owner, pengajuan pending, masjid/kajian publik | Kegiatan hidden tidak masuk hitungan publik | `DashboardStatisticsTest.php` | Human UI acceptance E-06. |
| Runtime/migrasi | WSL2/Docker Compose, health, build, migrasi fresh | Rollback/remigrate pada DB kosong terpisah, izin storage | `check-php-syntax.sh`, `check-migrations.sh`, HTTP/Vite/Pest | Reboot startup dan remote CI E-07. |
| Backup | age, rclone lokal, checksum, restore DB/media | Race lama dibuktikan; backup baru menjeda web/app saat snapshot | `run-backup-rehearsal.sh`, `reproduce-backup-race.sh`, `run-consistent-backup-rehearsal.sh`: restore baru 8 tabel, 24/24 media, `/up` pulih | Penulis CLI/eksternal, R2, jadwal, retensi dan recovery policy E-04/E-07. |
| NFR-04 dan GEO | Probe populated 20 koneksi diterima sebagai verifikasi lokal awal; GEO 1/5/10/25 km, Haversine, alternate coordinates | Input koordinat parsial/range/radius ilegal, hidden/online event, izin lokasi ditolak | `GeoDirectoryTest.php` 4/4, `geo-ui.spec.js` 2/2, `geo-nfr.spec.js` 1/1, k6 60/60 HTTP dan 120/120 checks; lihat `NFR04_GEO_Probe_2026-12-18.md` | Ulang setelah redesign; final method/signoff E-06. |

Tes lama tetap ada; assertion yang ada tidak dihapus atau dilemahkan. Cakupan ini tidak menggantikan UAT manusia maupun pengukuran NFR terdefinisi E-06.
