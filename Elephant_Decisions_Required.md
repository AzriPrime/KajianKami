# Elephant decision register after final E-01/E-02/E-03 approval

## Demo interaktif, 26 Desember 2026 WITA

Atas permintaan pemilik, demo produksi kembali membuka login, registrasi, pemulihan akun, dashboard sesuai peran, moderasi, kalender dan berbagi. PUBLIC_DEMO=true tetap menandai simulasi. Pengajuan verifikasi menggunakan dua berkas teks contoh buatan server dan tautan Google Maps. Server menolak unggahan berkas pada rute pengajuan dengan HTTP 422. E-04 untuk dokumen asli tetap terbuka.

Pest pada PostgreSQL terisolasi lulus 41 tes dengan 313 asersi. Playwright Edge pada 390 px mengonfirmasi beranda, login, registrasi, lupa sandi dan detail kajian memberi 200 lewat HTTPS. Tamu diarahkan ke login dari verifikasi. Kalender memuat label [Demo]. Pengiriman email produksi dan alur pendaftaran lengkap belum diuji ulang pada revisi ini.

## Riwayat rilis demo baca saja, 26 Desember 2026 WITA (digantikan demo interaktif)

Serambi aktif di [kajiankami.my.id](https://kajiankami.my.id) dengan izin khusus demo dan push main. Catatan sebelumnya tentang Serambi yang hanya tersedia di staging merupakan riwayat. E-04 untuk identitas asli serta penerimaan UAT dan NFR tetap terbuka.

Izin pengguna mencakup deploy demo berlabel, commit dan push main. Persetujuan ini tidak menutup keputusan lain terkait operasional atau privasi.

| ID | Status | Effect |
|---|---|---|
| E-01 | APPROVED | Exact five-table schema in root `Elephant_Final_Contract_E01_E02_E03.md` v1.0. Domain migrations authorized after isolated tests and existing-data checks. |
| E-02 | APPROVED | Exact state/authorization/HTTP rules in the same final contract. Policies and backend default deny required. |
| E-03 | APPROVED | Exact named routes, form keys, media, Fortify and pagination rules in the same final contract. |
| E-04 / O-01 | OPEN — ELEPHANT DECISION REQUIRED | Real KTP/SK handling, legal basis/privacy notice, post-closure retention, deletion including backup expiry, public go-live. Use synthetic documents during development/UAT. |
| E-05 / O-02 | APPROVED baseline, implementasi berubah | [Keputusan awal](Elephant_Decision_E05_GEO_2026-12-18.md) mencakup koordinat manual. UI kini memakai lokasi perangkat dan filter kota. Konfirmasi perubahan syarat verifikasi dan cakupan data. |
| E-06A / O-05 interim | APPROVED — INTERIM UI BASELINE | Figma is the interim design source. Preserve current UI, adjust only for features, use Blade components/tokens and basic accessibility; final visual approval does not block implementation. Root `Elephant_Amendment_E06A_Interim_UI_UX.md`. |
| E-06 / O-05 remaining | OPEN — ELEPHANT DECISION REQUIRED FOR FINAL ACCEPTANCE | NFR-04 status: **Preliminary Local Verification Passed; Final Acceptance Pending** from the 18 Desember populated synthetic probe. Final redesign/visual approval, browser targets, NFR-04 method/dataset/signoff, and usability/human UAT remain final gates; they do not block feature work. |
| E-07 / remaining O-04 | OPEN | Git main sudah memiliki commit awal. Kiri digunakan saat ini. Konfirmasi perubahan runtime, penanggung jawab, aturan review, startup dan pemulihan. |


## Rekonsiliasi 26 Desember 2026 WITA

- **E-04** · Tentukan tindakan pada akses domain yang sudah dilaporkan aktif. Persetujuan pemrosesan identitas asli belum tercatat. Putuskan juga dampak pihak ketiga dan retensi salinan R2.
- **E-05** · Putuskan cara melengkapi titik lokasi bila tautan peta tidak memuat koordinat. Tetapkan cakupan awal Banjarmasin, Banjarbaru dan Martapura sebagai wilayah pencarian.
- **E-06** · Nilai Serambi di staging dan putuskan apakah dipromosikan. Terima hasil UAT dan NFR secara terpisah setelah bukti tersedia.
- **E-07** · Konfirmasi operator untuk rotasi kunci, penyimpanan offline, evaluasi konfigurasi origin utama, logon, CI serta izin perubahan main. Tidak ada izin baru dari pembaruan dokumentasi ini.

Rincian ada di [Known_Issues.md](Known_Issues.md). Keputusan terkunci tetap mengacu pada dokumen aslinya.

### Permintaan promosi Serambi dan data contoh, 26 Desember 2026

Pengguna meminta promosi ke produksi termasuk data contoh, lalu commit dan push main. Klarifikasi diminta terkait kewenangan Elephant dan cakupan izin publikasi selama E-04 dan gerbang rilis masih terbuka. Pisahkan izin demo dari izin pemrosesan identitas asli.
