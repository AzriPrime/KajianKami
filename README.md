# KajianKami

## Demo interaktif, 26 Desember 2026 WITA

Atas permintaan pemilik, demo produksi kembali membuka login, registrasi, pemulihan akun, dashboard sesuai peran, moderasi, kalender dan berbagi. PUBLIC_DEMO=true tetap menandai simulasi. Pengajuan verifikasi menggunakan dua berkas teks contoh buatan server dan tautan Google Maps. Server menolak unggahan berkas pada rute pengajuan dengan HTTP 422. E-04 untuk dokumen asli tetap terbuka.

Pest pada PostgreSQL terisolasi lulus 41 tes dengan 313 asersi. Playwright Edge pada 390 px mengonfirmasi beranda, login, registrasi, lupa sandi dan detail kajian memberi 200 lewat HTTPS. Tamu diarahkan ke login dari verifikasi. Kalender memuat label [Demo]. Pengiriman email produksi dan alur pendaftaran lengkap belum diuji ulang pada revisi ini.

## Riwayat rilis demo baca saja, 26 Desember 2026 WITA (digantikan demo interaktif)

Serambi aktif di [kajiankami.my.id](https://kajiankami.my.id) dengan izin khusus demo dan push main. Catatan sebelumnya tentang Serambi yang hanya tersedia di staging merupakan riwayat. E-04 untuk identitas asli serta penerimaan UAT dan NFR tetap terbuka.

Produksi menggunakan APP_ENV=production dan PUBLIC_DEMO=true di .env lokal. Middleware PublicDemo hanya mengizinkan pembacaan direktori dan media publik dalam grup web. Kalender dan tautan berbagi disembunyikan. Jangan mematikan mode ini pada basis data berisi simulasi. Gunakan lingkungan bersih sebelum membuka layanan nyata.

Direktori masjid dan kajian berbasis Laravel 13, Blade, Tailwind dan PostgreSQL 18. Jemaah dapat mencari kegiatan tanpa akun. Pengurus mengelola organisasi dan Super Admin melakukan verifikasi serta moderasi.

**Dokumentasi 26 Desember 2026 WITA** · Mulai dari [panduan agen penulis laporan](Handoff_Agen_Penulis_Laporan.md). Gunakan working tree lokal. Commit awal `97c01fa` belum memuat seluruh pembaruan.

| Lingkungan | Akses | Penggunaan |
|---|---|---|
| Utama | `https://kajiankami.my.id` melalui origin lokal 8080 | Deployment dilaporkan pada 20 Desember. Periksa [risiko lingkungan](Known_Issues.md) sebelum perubahan. |
| Staging Kiri | [Aplikasi](http://127.0.0.1:8098/) dan [Mailpit](http://127.0.0.1:8025/) | Uji privat dengan data contoh, termasuk [Serambi](UI_UX_Redesign_Handoff.md). |
| QA terisolasi | 8097 dan 8082 saat regresi | Proyek uji dihentikan sesudah pengujian. 8096 adalah pratinjau lama. |

## Menjalankan dan menguji dengan aman

Baca [panduan operasi](Deployment_Runbook.md) dan [prosedur Kiri](deployment.md) sebelum memakai Compose. Pastikan konteks, nama proyek, file lingkungan dan volume sesuai. Jangan menyalakan proyek utama sebagai eksperimen. `docker compose` tanpa konteks eksplisit dapat memilih mesin yang berbeda.

Pengujian fitur memakai `RefreshDatabase`. Gunakan proyek, volume dan kredensial uji terpisah dengan `APP_ENV=testing` dan nama database yang diizinkan [TestCase](tests/TestCase.php), misalnya `kk_ci`. Contoh pembuatan lingkungan bersih ada di [workflow CI](.github/workflows/wave0-foundation.yml). Jangan menggunakan data utama, staging atau pratinjau. Catatan hasil ada di [Test_Report.md](Test_Report.md).

## Sumber keputusan

- [Kontrak domain dan otorisasi](Elephant_Final_Contract_E01_E02_E03.md), [keputusan terbuka](Elephant_Decisions_Required.md), [jejak kebutuhan](Requirements_Traceability_Matrix.md).
- [Riwayat keputusan](Implementation_Decisions.md), [progres](Implementation_Progress.md), [integrasi](External_Integration_Checklist.md), [UAT](UAT_Checklist.md).
- Gunakan dokumen contoh saja. E-04, penerimaan akhir E-06 dan tata kelola E-07 belum tuntas. Jangan menyimpan rahasia di Git. Commit, push dan rilis membutuhkan persetujuan sesuai [AGENTS.md](AGENTS.md).
