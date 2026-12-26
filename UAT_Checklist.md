# UAT checklist — synthetic local demo

Mark a case complete only after a human test on an approved implementation. Use synthetic names, documents, and media. Do not use a real KTP or public URL before E-04.

| Case | Expected user outcome | Status |
|---|---|---|
| UAT-00 | Kunjungi beranda dan /up di staging. Pastikan tiga URL /ui-preview ditolak di staging. Tinjau terpisah penyimpangan origin 8080. | 8098 memberi 404 pada rute contoh. Perlu uji manusia |
| UAT-01 | Daftar dengan alamat contoh, buka email di Mailpit, verifikasi, keluar, minta reset, masuk dengan sandi baru. | Alur Mailpit pernah lulus. Resend perlu bukti tersendiri. UAT tertunda |
| UAT-02 | Admin creates exactly one mosque profile and edits allowed fields | Automated Playwright/Pest pass; human review pending |
| UAT-03 | Admin submits synthetic KTP/SK (full Indonesian labels) and Google Maps location | Automated Playwright/Pest pass; human review pending |
| UAT-04 | Super Admin privately reviews, rejects with reason or approves | Automated Playwright/Pest pass; human review pending |
| UAT-05 | Pending/rejected admin can draft but cannot publish; verified can publish | Automated Playwright/Pest pass; human review pending |
| UAT-06 | Suspended organizer and hidden event disappear from public results | Automated Playwright/Pest pass; human review pending |
| UAT-07 | Admin creates, edits (published edit warns immediate change), cancels, and soft-deletes an event; slug remains stable | Automated Playwright/Pest pass; human review pending |
| UAT-08 | Cari per provinsi, kota, tanggal dan kategori. Uji reset, hasil kosong dan paginasi. | Staging berisi empat kategori dan sepuluh profil per wilayah. Jumlah jadwal dinamis. UAT tertunda |
| UAT-09 | Direct foreign/private URLs are denied; KTP/SK never appear as public assets | Pest role/tenant/media checks and direct `/storage/` 404 pass; human review pending |
| UAT-10 | Pulihkan salinan terenkripsi ke proyek terisolasi, cocokkan tabel dan berkas dengan manifest. | Laporan lokal terdahulu memuat uji 24 dan 28 referensi pada putaran berbeda. Restore dari R2 belum dibuktikan |
| UAT-11 | 20 concurrent search requests meet the approved 3-second metric | Exploratory k6 on fresh QA 8097: 60/60 HTTP 200, avg 303.77 ms, p95 429.72 ms, max 435.58 ms; final method/dataset and human signoff pending E-06 |
| UAT-12 | Izinkan lokasi, uji radius 1/5/10/25 km dan urutan jarak, tolak izin lalu pilih kota. Bandingkan profil tanpa koordinat dengan profil bertitik. | UI tidak meminta koordinat manual. Tes perangkat dan fallback otomatis lulus. UAT tertunda |
| UAT-13 | Periksa Serambi, keterbacaan pola, urutan fokus, dua tombol utama, enam kartu bila data tersedia, dan kondisi tamu atau masuk. | 7 tes terkait lulus. Penerimaan visual dan aksesibilitas tertunda |
| UAT-14 | Bandingkan judul kartu direktori dan profil masjid. Pastikan kedua tautan peta menunjuk tujuan yang sama dan jadwal daring tetap bisa dibaca. | Uji tautan otomatis lulus. Ketepatan tujuan perlu uji manusia |
| UAT-15 | Terbitkan, ubah kegiatan terbit, sembunyikan melalui dialog dan detail, pulihkan lalu tarik kembali. Periksa direktori publik, poster dan alasan moderasi. | Alur otomatis lulus di QA. Uji manusia juga perlu mencoba tombol direktori dan dialog akun |
| UAT-16 | Buat kegiatan, periksa nilai awal peta dan kontak, ubah keduanya, lalu pastikan kontak tidak muncul sebelum izin diberikan. | Nilai awal dan privasi diuji otomatis. UAT tertunda |

## Cara mencatat penerimaan

Gunakan [staging](http://127.0.0.1:8098/) dan [Mailpit](http://127.0.0.1:8025/). Semua skenario masih menunggu penerimaan manusia. Isi satu baris per percobaan dan catat regresi pada revisi yang diuji. Hindari identitas asli dan tangkapan layar yang memuat tautan autentikasi.

| Kasus | Tanggal WITA | Penguji dan peran | Revisi, perangkat, browser | Hasil aktual dan bukti aman | Keputusan dan tindak lanjut |
|---|---|---|---|---|---|
| — | — | — | — | — | Belum dinilai |

Lihat [hasil otomatis terpisah](Test_Report.md). Pengujian beban dan pemulihan hanya dijalankan di lingkungan terisolasi.
