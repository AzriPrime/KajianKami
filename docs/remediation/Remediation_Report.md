# KajianKami — laporan remediation

**Current E-05 note, 18 Desember 2026:** GEO has since been approved and locally verified; references below to OPEN E-05 describe the earlier remediation snapshot. See root `Feature_Completion_Report.md`.

**17 Desember 2026 WITA.** Ini tindak lanjut [audit independen](../review/Findings_Register.md) berdasarkan kontrak Elephant E-01–E-03 yang disahkan. Seluruh pengujian memakai akun, gambar, dan data identitas sintetis di proyek Compose terpisah. Repository belum di-commit atau di-push; tidak ada deployment publik atau UAT manusia yang dinyatakan diterima.

## Hasil

- **RESOLVED:** RV-01, RV-02, RV-03, RV-07, RV-08, RV-09, RV-10, RV-16. Selain itu, tes browser menemukan dan memperbaiki tombol formulir tanpa `type="submit"` pada publikasi, unpublish, hapus/status kegiatan, moderasi, dan filter publik; runtime PHP CLI dan FPM sekarang memakai `www-data` dengan storage yang dapat ditulis.
- **PARTIAL:** RV-04, RV-05, RV-06. Sanitasi log teknis, backup/restore sintetis, dan otomasi end-to-end selesai. Kebijakan log E-04, strategi backup konsisten, serta human UAT/signoff masih terbuka.
- **BLOCKED:** RV-11–RV-13 dan RV-15 mengikuti E-04/E-05/E-07. **RV-14 PARTIAL** setelah E-06A mengesahkan UI interim; final redesign/NFR/UAT masih terbuka. RV-07 adalah klarifikasi provenans yang telah terpenuhi; tidak ada proposal PengajianOS versi lebih baru.

Perubahan utama ada di `VerificationEvidence`, `GoogleMapsUrl`, `AuditReason`, controller verifikasi/organisasi/kegiatan, `EventInput`, Blade, `Dockerfile`, `composer.lock`, dan regresi Pest/Playwright. Tidak ada tabel domain baru atau perubahan pada keputusan produk yang terkunci. Detail per ID dan sisa risiko ada di [matriks resolusi](Findings_Resolution_Matrix.md).

## Verifikasi akhir

Pest **35 lulus, 269 assertion**; Playwright **6 lulus**; sintaks **69 file PHP lulus**; Vite build lulus; HTTP `/up`, `/`, `/masjid`, `/kajian` masing-masing **200**; Composer audit **0 advisory**; npm production audit **0 vulnerability**. Fresh migration/rollback/remigrate dan backup rehearsal dirinci pada laporan masing-masing. Hasil ini adalah bukti lokal, bukan persetujuan E-04–E-07 atau kesiapan produksi.

## Batasan

Backup berjalan sebagai dua snapshot berurutan. Rehearsal tanpa race memulihkan 12 referensi media; simulasi penghapusan file sintetis di antara kedua langkah membuktikan pasangan snapshot bisa tidak konsisten. Belum ada mekanisme lock/snapshot bersama produksi karena kebijakan backup, retensi, dan operasional adalah keputusan Elephant. File audit Composer sebelum pembaruan tersimpan sebagai `composer-audit-2026-12-17.json`; sembilan pembaruan patch/minor yang kompatibel menghilangkan seluruh advisory yang dilaporkan saat audit akhir.

## Penyerahan

Aplikasi siap untuk review Elephant dan **synthetic human UAT**. E-06A mengesahkan baseline UI interim dan menghapus desain final sebagai blocker fitur; privacy, GEO, final redesign/NFR/UAT, dan tata kelola rilis tetap OPEN. Lihat [readiness](Updated_Production_Readiness_Checklist.md) dan [keputusan tertunda](Elephant_Decisions_Pending.md).

**Update 18 Desember 2026:** RV-05 local consistency mitigation diuji setelah laporan awal ini: quiesced backup/isolated restore berhasil dengan 8 tabel, 24/24 referensi media sintetis, dan source `/up` kembali sehat. Lihat [Backup Consistency Report](Backup_Consistency_Report.md). Status produksi RV-05 tetap PARTIAL karena penulis CLI/eksternal dan kebijakan E-04/E-07 belum ditutup.
