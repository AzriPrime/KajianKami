# Checklist kesiapan setelah remediation

**26 Desember 2026.** Baca [status terbaru](../../Known_Issues.md), [integrasi](../../External_Integration_Checklist.md) dan [UAT](../../UAT_Checklist.md) sebelum mengutip daftar lama ini. Aktivasi layanan tidak menutup persetujuan E-04, E-06 atau E-07.

## Arsip remediasi

**17 Desember 2026 WITA.** `PASS` berarti bukti lokal sintetis tersedia; bukan izin go-live.

| Gate | Status | Bukti/batas |
|---|---|---|
| E-01 schema lima tabel domain + migrasi | **PASS lokal** | Fresh/rollback/remigrate pada DB kosong: 0→8→1→8 tabel, termasuk 3 tabel teknis. |
| E-02 policies/transisi/backend deny | **PASS otomatis** | Pest 35/35, termasuk evidence hilang, PATCH parsial, tenant, kategori concurrent. |
| E-03 route/form/media/Fortify | **PASS otomatis** | Browser 6/6, upload sintetis, private delivery, publish/moderate/unpublish; HTTP 200. |
| Frontend dan sintaks | **PASS lokal** | Vite build, 69 file PHP, mobile/desktop CTA contrast. |
| Dependency security saat audit | **PASS lokal** | Composer 0 advisory setelah patch kompatibel; npm production 0. Audit ulang wajib sebelum rilis. |
| Backup tanpa write + isolated restore | **PASS rehearsal** | age/rclone lokal/SHA-256, 8 tabel, 12 path media cocok. |
| Backup DB/media dengan write aplikasi dijeda | **PASS rehearsal lokal; OPEN produksi** | `ops/backup.sh` menjeda web/app saat snapshot dan memulihkannya sebelum upload; restore terisolasi 8 tabel, 24/24 referensi media sintetis. Penulis CLI/eksternal, jadwal, R2, retensi dan recovery policy masih E-04/E-07. Race lama tetap dapat terjadi jika batas jeda dilewati. |
| UI interim untuk fitur | **APPROVED E-06A** | Figma/current UI adalah baseline interim; perubahan fitur memakai Blade components/tokens serta aksesibilitas dasar. Signoff visual final bukan blocker fitur. |
| Final redesign, usability/human UAT dan NFR | **OPEN E-06 FINAL** | NFR-04: **Preliminary Local Verification Passed; Final Acceptance Pending** (Elephant, 18 Desember). Visual regression diulang setelah GEO dan redesign; metode/signoff NFR dan human UAT final belum ada. |
| Privasi KTP/SK, notice, retensi, hapus | **OPEN E-04** | Identitas asli dan publikasi situs dilarang. |
| Nearest Kajian | **PASS lokal E-05** | Browser/manual, 1/5/10/25 km, Haversine, lokasi kegiatan alternatif, fallback izin ditolak; Pest 4 GEO dan browser 2 UI + 1 populated NFR lulus. Final UX/NFR E-06 terbuka. |
| Remote CI, reviewer, restart, R2, tunnel, mail production | **LOCAL PREPARED; OPEN E-07/kredensial** | Task Scheduler manual run 0; Compose health/restart dan Uptime Kuma loopback sehat. Reboot, remote CI, monitor setup, R2/Tunnel/Resend production belum dijalankan. |

**Keputusan rilis:** belum production ready dan belum UAT ACCEPTED. Aplikasi layak diajukan ke review Elephant serta synthetic human UAT. Re-run seluruh gate setelah perubahan kontrak, dependency, atau lingkungan produksi.
