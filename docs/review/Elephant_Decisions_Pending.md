# Elephant Decisions Pending

**Historical decision snapshot:** E-05/O-02 was approved and locally implemented on 18 Desember 2026; the E-05 section below is no longer pending. Current status is in root `Elephant_Decisions_Required.md`.

**Post-audit amendment, 17 Desember 2026:** Elephant approved E-06A: Figma/current UI is the interim baseline and final visual signoff does not block feature implementation. The E-06 questions in this audit-era document now concern final redesign, NFR acceptance, and final usability/human UAT. Current status: `docs/remediation/Elephant_Decisions_Pending.md`.

Audit ini tidak mengubah status E-04–E-07 di `Elephant_Decisions_Required.md`. Semua tetap **OPEN — ELEPHANT DECISION REQUIRED**. Opsi berikut untuk review, bukan persetujuan otomatis.

## E-04 — Privacy & data retention

- **Keputusan yang diperlukan:** notice/dasar pemrosesan KTP dan SK, pihak yang boleh melihat, masa retensi aktif dan pasca penutupan, penghapusan file/DB/log/backup, prosedur permintaan subjek data, syarat data asli dan go-live.
- **Opsi A (direkomendasikan):** tetap sintetis sampai kebijakan tertulis, kontrol akses, periode retensi dan prosedur penghapusan termasuk kedaluwarsa backup disetujui dan diuji. Trade-off: go-live tertunda, risiko identitas terkendali.
- **Opsi B:** izinkan pilot terbatas dengan identitas asli setelah paket kebijakan dan kontrol pilot disahkan terpisah. Trade-off: manfaat validasi lebih dini, beban hukum/operasional lebih besar; bukan izin dari audit ini.
- **Setelah disetujui:** implementasi notice/consent yang diperlukan, kebijakan retensi, audit akses, purge/recovery, UAT privasi, review legal/operasional. RV-04/05/12 terkait.

## E-05 — Nearest Kajian

- **Keputusan yang diperlukan:** prioritas P0/P1, lokasi browser dengan izin atau lokasi pilihan, fallback jika ditolak, jarak garis lurus vs rute, radius/sort, lokasi acara yang berbeda dari masjid, acceptance.
- **Opsi A (direkomendasikan):** tunda GEO dari penerimaan MVP, gunakan filter kota yang sudah ada dan koreksi copy sementara. Trade-off: cakupan MVP sempit, tidak memerlukan permission geolocation.
- **Opsi B:** masukkan GEO ke iterasi berikutnya setelah sumber lokasi, fallback dan rumus jarak ditentukan. Trade-off: fitur lebih kaya, butuh kontrak data/UI/testing tambahan.
- **Setelah disetujui:** finalisasi route/form/data bila perlu, UX izin lokasi, algoritme/filter, uji akurasi dan privasi. RV-10/13 terkait.

## E-06 — UI/UX & NFR acceptance

- **Keputusan yang diperlukan:** Figma final/tokens/viewport/browser target, dataset, metrik waktu (mis. definisi awal/akhir request), jumlah run dan signoff NFR. Elephant telah menegaskan proposal PengajianOS adalah versi lama dan tidak ada versi lebih baru; tidak ada permintaan proposal baru dalam keputusan ini.
- **Opsi A (direkomendasikan):** sahkan baseline visual dan metode ukur tertulis dengan target NFR proposal lama sesuai ADR-06, lalu uji ulang dataset representatif. Trade-off: perlu waktu handoff, hasil dapat diaudit.
- **Opsi B:** terima desain provisional hanya untuk UAT sintetis lokal, tanpa status final/desain maupun NFR production. Trade-off: UAT bisa mulai, risiko rework UI tetap ada.
- **Setelah disetujui:** koreksi RV-03, audit keyboard/contrast/real forms, load test dan bukti target proposal lama. RV-14 terkait; RV-07 telah diklarifikasi.

## E-07 — Operational governance

- **Keputusan yang diperlukan:** remote Git/branch/reviewer/izin commit, owner Windows–WSL–Docker, automatic startup, CI/CD, domain/tunnel, R2/backup, monitoring, incident/release owner.
- **Opsi A (direkomendasikan):** tetapkan owner dan review gate, aktifkan remote CI dan backup/restore remote bertahap di staging privat, lalu rehearsal recovery. Trade-off: rilis lebih lambat, kendali operasional jelas.
- **Opsi B:** operasi lokal manual untuk demo sintetis saja. Trade-off: cepat untuk review, tidak memenuhi kesiapan production.
- **Setelah disetujui:** konfigurasi credential privat, branch/reviewer, CI, restart policy, timer/R2, monitoring, rollback dan handoff. Tidak ada commit/push/tunnel/go-live otomatis. RV-05/11/15 terkait.
