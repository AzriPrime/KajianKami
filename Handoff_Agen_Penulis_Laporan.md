# KajianKami · Panduan untuk agen penulis laporan

## Demo interaktif, 26 Desember 2026 WITA

Atas permintaan pemilik, demo produksi kembali membuka login, registrasi, pemulihan akun, dashboard sesuai peran, moderasi, kalender dan berbagi. PUBLIC_DEMO=true tetap menandai simulasi. Pengajuan verifikasi menggunakan dua berkas teks contoh buatan server dan tautan Google Maps. Server menolak unggahan berkas pada rute pengajuan dengan HTTP 422. E-04 untuk dokumen asli tetap terbuka.

Pest pada PostgreSQL terisolasi lulus 41 tes dengan 313 asersi. Playwright Edge pada 390 px mengonfirmasi beranda, login, registrasi, lupa sandi dan detail kajian memberi 200 lewat HTTPS. Tamu diarahkan ke login dari verifikasi. Kalender memuat label [Demo]. Pengiriman email produksi dan alur pendaftaran lengkap belum diuji ulang pada revisi ini.

## Riwayat rilis demo baca saja, 26 Desember 2026 WITA (digantikan demo interaktif)

Serambi aktif di [kajiankami.my.id](https://kajiankami.my.id) dengan izin khusus demo dan push main. Catatan sebelumnya tentang Serambi yang hanya tersedia di staging merupakan riwayat. E-04 untuk identitas asli serta penerimaan UAT dan NFR tetap terbuka.

Produksi memuat 30 profil masjid dari tiga kota, 30 jadwal simulasi (14 mendatang saat diperiksa), 30 foto dan 30 poster. Tiga foto cocok persis, sisanya ilustrasi regional. Nama dan alamat berasal dari fixture Kalsel. Jadwal asli staging dipertahankan termasuk tanggal lampau. Kategori dicocokkan melalui slug, Kajian Umum ditambahkan dan Hadis dipertahankan.

HTTPS memberi 200 pada /, /kajian, /masjid dan /up. /register, /login, /admin/verification dan /ui-preview memberi 404. Origin memberi 200 untuk 30 detail masjid dan 30 detail kajian dengan label demo serta 60 media (39 JPEG dan 21 PNG). Playwright Edge pada 390 dan 1440 px menampilkan enam kartu beranda, label demo, tanpa tautan masuk atau daftar dan tanpa overflow horizontal. Lint PHP middleware lulus. Pest penuh tidak diulang untuk rilis ini.

**Batas bukti 26 Desember 2026 WITA.** Gunakan berkas lokal beserta perubahan yang belum masuk Git. Cabang lokal `main` dan referensi lokal `origin/main` menunjuk ke `97c01fa` saat diperiksa. Commit itu belum mencakup semua perubahan, termasuk [deployment.md](deployment.md), komponen peta, logo dan Serambi. Tidak ada pemeriksaan jaringan ke GitHub pada sesi dokumentasi ini.

## Ringkasan yang dapat dikutip

KajianKami adalah direktori masjid dan kajian gratis. Jemaah dapat mencari kegiatan tanpa akun. Pengurus mengelola profil dan jadwal milik organisasinya. Super Admin memverifikasi organisasi dan memoderasi publikasi. Implementasi menggunakan Laravel 13, Fortify, Blade, Tailwind, JavaScript, PostgreSQL 18 dan Nginx. Lima tabel domain meliputi `users`, `organizers`, `events`, `categories` dan `event_categories`. Berkas disimpan di volume media. Pencadangan terenkripsi menggunakan age dan rclone dengan Cloudflare R2 sebagai tujuan salinan.

Tim melaporkan deployment pada domain kajiankami.my.id. Pada 26 Desember, dua origin lokal memberi HTTP 200 untuk beranda. Staging memuat rancangan Serambi, sedangkan origin utama masih menampilkan bingkai foto sebelumnya. Penerimaan manusia, persetujuan privasi dokumen asli dan penerimaan kinerja akhir belum ditutup.

## Panduan sumber per bab

| Bagian laporan | Sumber utama | Batas penafsiran |
|---|---|---|
| Latar belakang, sasaran, aktor | [PRD awal](KajianKami_EGM_Wave0/docs/planning/PRD.md), [cakupan fitur](Feature_Completion_Report.md) | Pisahkan usulan fitur dari fitur yang telah diterapkan. Generator poster belum termasuk MVP. |
| Analisis kebutuhan | [Kontrak E-01–03](Elephant_Final_Contract_E01_E02_E03.md), [matriks kebutuhan](Requirements_Traceability_Matrix.md), [keputusan terbuka](Elephant_Decisions_Required.md) | Dokumen DRAFT dan OPEN tidak menjadi persetujuan. Jelaskan perbedaan implementasi GEO. |
| Perancangan dan basis data | [Arsitektur](KajianKami_EGM_Wave0/docs/architecture/Architecture.md), [kamus data](KajianKami_EGM_Wave0/docs/architecture/Data_Dictionary.md), [migrasi](database/migrations), [rute](routes/web.php) | Pisahkan tabel teknis dari lima tabel domain. Waktu disimpan UTC dan ditampilkan WITA. |
| Antarmuka | [Panduan desain](UI_UX_Redesign_Handoff.md), [halaman](UI_Page_Inventory.md), [komponen](UI_Component_Inventory.md), [kondisi UI](UI_State_Matrix.md) | Figma acuan sementara. Perubahan terakhir dikerjakan langsung di Blade dan Tailwind. |
| Implementasi dan iterasi | [Keputusan](Implementation_Decisions.md), [progres](Implementation_Progress.md), [rekonsiliasi](Contract_Reconciliation.md) | Catatan bertanggal lama tetap berguna untuk kronologi. |
| Pengujian | [Rekap tes](Test_Report.md), [UAT](UAT_Checklist.md), [uji GEO awal](docs/performance/NFR04_GEO_Probe_2026-12-18.md) | Jangan menjumlahkan eksekusi ulang, menyamakan assertion dengan kasus, atau mengklaim UAT selesai. |
| Deployment dan pemeliharaan | [Deployment dan diagram](deployment.md), [integrasi](External_Integration_Checklist.md), [temuan](Known_Issues.md) | Bedakan verifikasi lokal, catatan agen sebelumnya dan keputusan yang memerlukan persetujuan Elephant. |

## Alur pengguna yang perlu digambarkan

1. **Jemaah** membuka beranda, memilih direktori masjid atau kajian, lalu mencari berdasarkan kata kunci dan wilayah. Direktori kajian juga menyediakan kategori dan tanggal. Pencarian terdekat meminta izin setelah tombol ditekan. Pengguna dapat melihat detail, membuka peta, membagikan tautan dan mengunduh kalender ICS. Tidak ada alur reservasi.
2. **Admin penyelenggara** mendaftar, memverifikasi email, melengkapi satu profil organisasi, lalu mengajukan dokumen contoh dan tautan Google Maps. Verifikasi email berbeda dari verifikasi organisasi. Profil menunggu atau ditolak masih dapat mengelola draf. Publikasi membutuhkan persetujuan organisasi. Penangguhan membatasi pengurus ke akses baca. Perubahan data terlindungi memicu peninjauan ulang.
3. **Admin penyelenggara terverifikasi** dapat menerbitkan kegiatan lengkap tanpa persetujuan ulang per kegiatan. Kontak dan tautan peta awal diambil dari masjid serta dapat diubah per kegiatan. Publikasi kontak perlu pilihan tersendiri. Edit kegiatan terbit segera berlaku. Penundaan, penjadwalan ulang, pembatalan dan penyelesaian merupakan status pelaksanaan yang berbeda dari draf, terbit atau disembunyikan.
4. **Super Admin** meninjau bukti terbatas, menyetujui atau menolak dengan alasan, menangguhkan atau memulihkan organisasi, mengatur kategori dan akun. Moderasi dapat dilakukan melalui dialog atau tombol Take down pada direktori dan detail. Menampilkan kembali kegiatan tetap mengikuti syarat kelayakan publik. Lihat [kebijakan akses](app/Policies) dan [pengendali moderasi](app/Http/Controllers/SuperAdmin/EventModerationController.php).

## Fakta yang perlu dibedakan

| Topik | Temuan dan batas bukti |
|---|---|
| Lingkungan utama | Pada 20 Desember [catatan deployment](deployment.md) melaporkan HTTPS, Cloudflare Tunnel dan Resend. Pada 26 Desember akses lokal ke port 8080 menunjukkan beranda lama, HTTP 200, `APP_ENV=local`, `APP_DEBUG=false`, cookie aman dikonfigurasi, host SMTP Resend port 465. Status HTTPS eksternal dan pengiriman email tidak diulang. |
| Staging | Kiri, port 8098, `kk_staging`, Mailpit 8025. Tidak memakai Resend. Serambi diterapkan sementara ke container yang berjalan. Simpan sumber dan bangun ulang dari revisi yang sesuai bila container dibuat ulang. |
| Data | Query agregat staging 26 Desember mencatat 30 masjid, 30 kegiatan, 4 kategori, 30 jalur gambar profil dan 30 jalur poster. Hanya 14 jadwal memiliki waktu mulai di masa depan ketika dicek. Angka itu dinamis dan tidak mengukur jumlah kegiatan yang lolos semua filter publik. |
| Wilayah | Pilihan antarmuka mencakup lima provinsi Kalimantan. Tiga pilihan lokasi berada di Kalimantan Selatan, masing-masing 10 masjid. Martapura dipakai sebagai nama wilayah pencarian. [Sumber nama dan alamat per entri](tests/e2e/fixtures/kalsel.json). |
| Koordinat | Kolom lintang terisi pada 4 masjid di Banjarmasin, 1 di Banjarbaru dan 2 di Martapura. Jumlah ini tidak menjamin ketepatan titik atau cakupan radius. Tautan peta tidak otomatis menyediakan koordinat. |
| Media | Menurut serah terima agen sebelumnya, 3 dari 30 gambar cocok persis dengan masjid dan 27 merupakan ilustrasi regional. Nilai jalur berkas tidak membuktikan kecocokan foto atau lisensi. Periksa sumber, kreator dan atribusi sebelum menerbitkan gambar. Jadwal dan pemateri adalah contoh. |
| Operasional | Delapan container Kiri terpantau sehat. Layanan tunnel dan timer backup aktif saat dibaca. Jadwal berikutnya 02.00 WITA. Uji unggah R2 pernah dilaporkan berhasil. Tidak ada pemeriksaan isi bucket, uji pemulihan R2 terbaru, atau uji reboot dalam sesi ini. |

## Gambar siap dirujuk untuk bab antarmuka

- [Beranda desktop](Current_UI_Screenshots/serambi-staging-desktop.png) · viewport 1440 piksel. Usulan keterangan gambar “Beranda KajianKami dengan bingkai Serambi, pintasan pencarian, dan daftar kegiatan mendatang pada staging.”
- [Beranda ponsel](Current_UI_Screenshots/serambi-staging-mobile.png) · viewport 390 piksel, ekspor dua kali ukuran. Usulan keterangan gambar “Susunan satu kolom pada layar ponsel dengan dua tombol utama dan kartu kegiatan ringkas.”
- [Indeks gambar](Current_UI_Screenshots/README.md) memisahkan dua gambar tersebut dari bukti awal 18 Desember. Jangan memberi label produksi pada gambar staging atau memakai gambar awal sebagai bukti tampilan terbaru.

## Sebelum menyerahkan naskah

- Laporkan **40 tes Pest dengan 306 assertion** serta **10 skenario Playwright dan satu skenario GEO tersendiri** untuk regresi QA. Setelah perubahan Serambi, hanya tujuh tes browser terkait yang diulang di staging. Baca keterbatasan di [Test_Report.md](Test_Report.md).
- Sebutkan konflik antara implementasi dan keputusan E-05, peralihan Docker Desktop ke Kiri, serta status E-04, E-06 dan E-07. Jangan memberikan tanggal persetujuan atau angka penerimaan pengguna tanpa bukti.
- Hilangkan kata sandi, token, alamat email pribadi, URL bertanda tangan, isi dokumen, data pemulihan dan log mentah dari laporan. Jangan memakai dokumen identitas asli. Rotasi kredensial dan salinan kunci offline masih perlu konfirmasi.
- Tulis hasil berdasarkan bukti lokal yang tersedia. Jangan menjalankan ulang seeder, Pest, backup, publikasi, commit atau push untuk menyusun laporan.
