# KajianKami · Risiko dan pekerjaan terbuka

## Demo interaktif, 26 Desember 2026 WITA

Atas permintaan pemilik, demo produksi kembali membuka login, registrasi, pemulihan akun, dashboard sesuai peran, moderasi, kalender dan berbagi. PUBLIC_DEMO=true tetap menandai simulasi. Pengajuan verifikasi menggunakan dua berkas teks contoh buatan server dan tautan Google Maps. Server menolak unggahan berkas pada rute pengajuan dengan HTTP 422. E-04 untuk dokumen asli tetap terbuka.

Pest pada PostgreSQL terisolasi lulus 41 tes dengan 313 asersi. Playwright Edge pada 390 px mengonfirmasi beranda, login, registrasi, lupa sandi dan detail kajian memberi 200 lewat HTTPS. Tamu diarahkan ke login dari verifikasi. Kalender memuat label [Demo]. Pengiriman email produksi dan alur pendaftaran lengkap belum diuji ulang pada revisi ini.

## Riwayat rilis demo baca saja, 26 Desember 2026 WITA (digantikan demo interaktif)

Serambi aktif di [kajiankami.my.id](https://kajiankami.my.id) dengan izin khusus demo dan push main. Catatan sebelumnya tentang Serambi yang hanya tersedia di staging merupakan riwayat. E-04 untuk identitas asli serta penerimaan UAT dan NFR tetap terbuka.

Produksi menggunakan APP_ENV=production dan PUBLIC_DEMO=true di .env lokal. Middleware PublicDemo hanya mengizinkan pembacaan direktori dan media publik dalam grup web. Kalender dan tautan berbagi disembunyikan. Jangan mematikan mode ini pada basis data berisi simulasi. Gunakan lingkungan bersih sebelum membuka layanan nyata.

Status 26 Desember 2026 WITA. Lihat [bukti dan batas verifikasi](Handoff_Agen_Penulis_Laporan.md).

| Prioritas | Temuan | Tindakan dan bukti penyelesaian |
|---|---|---|
| Segera · E-04 | Deployment dilaporkan aktif sebelum ada bukti persetujuan privasi final. | Elephant perlu menentukan pembatasan akses dan penerimaan dokumen. Jangan gunakan identitas asli. Putuskan pemberitahuan, dasar pemrosesan, akses, retensi, penghapusan dan kedaluwarsa backup. |
| Segera · kredensial | Agen terdahulu melaporkan kunci Resend dan pasangan akses R2 pernah dibagikan di chat. | Operator merotasi, menguji kredensial pengganti, mencabut yang lama dan meninjau aktivitas. Catat hasil tanpa nilai rahasia. Simpan salinan kunci privat age secara offline. |
| Tinggi · konfigurasi | Origin 8080 memakai APP_ENV=local meski debug mati. Ketiga rute contoh memberi 200 lokal. Akses lewat internet tidak diperiksa ulang. | Tinjau APP_ENV produksi, pembatasan proxy tepercaya dan cache rute sebelum rilis yang disetujui. Uji 404 untuk ketiga rute serta HTTPS, sesi dan tautan bertanda tangan. |
| Tinggi · data uji | Menurut agen sebelumnya, RefreshDatabase pernah mengosongkan staging dan data contoh dipulihkan. | Pakai DB terisolasi. Pengaman TestCase baru sudah diuji di QA. Jangan mengandalkan pengaman pada image lama atau untuk perintah migrasi langsung. |
| GEO | Input manual hilang dan verifikasi tidak mewajibkan koordinat. Hanya 7 dari 30 masjid staging memiliki lintang. | Selaraskan E-05, tetapkan sumber titik untuk profil baru dan periksa hasil bila izin ditolak atau titik tidak tersedia. |
| Media | Sebagian foto merupakan ilustrasi regional. | Validasi kecocokan, atribusi dan lisensi per berkas sebelum publikasi. |
| E-06 | Serambi masih staging. Pengujian otomatis tidak memenuhi penerimaan manusia. | Jalankan [UAT](UAT_Checklist.md), audit aksesibilitas dan visual, sepakati beban serta kriteria NFR-04. |
| E-07 | Migrasi Kiri dan timer dilaporkan aktif. Bukti reboot, restore R2 terkini dan CI jarak jauh belum ada. | Tetapkan pemilik operasi, RPO/RTO, kebijakan retensi, uji reboot dan restore terpisah. Minta persetujuan perubahan Git dan rilis. |
