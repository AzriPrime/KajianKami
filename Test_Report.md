# KajianKami test report

## Demo interaktif, 26 Desember 2026 WITA

Atas permintaan pemilik, demo produksi kembali membuka login, registrasi, pemulihan akun, dashboard sesuai peran, moderasi, kalender dan berbagi. PUBLIC_DEMO=true tetap menandai simulasi. Pengajuan verifikasi menggunakan dua berkas teks contoh buatan server dan tautan Google Maps. Server menolak unggahan berkas pada rute pengajuan dengan HTTP 422. E-04 untuk dokumen asli tetap terbuka.

Pest pada PostgreSQL terisolasi lulus 41 tes dengan 313 asersi. Playwright Edge pada 390 px mengonfirmasi beranda, login, registrasi, lupa sandi dan detail kajian memberi 200 lewat HTTPS. Tamu diarahkan ke login dari verifikasi. Kalender memuat label [Demo]. Pengiriman email produksi dan alur pendaftaran lengkap belum diuji ulang pada revisi ini.

## Riwayat rilis demo baca saja, 26 Desember 2026 WITA (digantikan demo interaktif)

Serambi aktif di [kajiankami.my.id](https://kajiankami.my.id) dengan izin khusus demo dan push main. Catatan sebelumnya tentang Serambi yang hanya tersedia di staging merupakan riwayat. E-04 untuk identitas asli serta penerimaan UAT dan NFR tetap terbuka.

HTTPS memberi 200 pada /, /kajian, /masjid dan /up. /register, /login, /admin/verification dan /ui-preview memberi 404. Origin memberi 200 untuk 30 detail masjid dan 30 detail kajian dengan label demo serta 60 media (39 JPEG dan 21 PNG). Playwright Edge pada 390 dan 1440 px menampilkan enam kartu beranda, label demo, tanpa tautan masuk atau daftar dan tanpa overflow horizontal. Lint PHP middleware lulus. Pest penuh tidak diulang untuk rilis ini.

## Hasil yang digunakan untuk laporan per 26 Desember 2026 WITA

| Tahap dan objek uji | Hasil teramati | Cakupan dan keterbatasan |
|---|---|---|
| Regresi sebelum perubahan GEO dan moderasi terbaru | 39/39 Pest, 302 assertion | Riwayat lokal. Hasil 38/39 yang dilaporkan kemudian di staging dipengaruhi rute contoh 404. Jangan menjalankan Pest di staging. |
| QA setelah perubahan GEO, moderasi dan pengaman database | 40/40 Pest, 306 assertion, 18,19 detik | Proyek kajiankami_audit_regression, DB kk_regression, APP_ENV=testing. Uji tambahan menguji fungsi penolakan nama basis data dan lingkungan tanpa membuka koneksi ke DB terlindungi. |
| Chromium QA 8097 | 10/10 dalam 12,5 detik | Navigasi, filter lokasi perangkat dan penolakan izin, pendaftaran, verifikasi via fixture, moderasi, peta, kalender, media, kontak privat, kembali ke draf. |
| Chromium GEO 8082 | 1/1 dalam 1,4 detik | 15 kegiatan simulasi, radius 1 km, desktop dan ponsel. Uji render, bukan pengukuran beban. |
| Serambi, staging 8098 | 7/7 Playwright dalam 2,7 detik | Subset foundation dan geo-ui, dua halaman contoh dikecualikan. Kedua tombol hero menuju direktori yang benar pada 390 dan 1440 piksel. Pest tidak diulang untuk perubahan visual. |
| Pemeriksaan responsif Serambi | 5 halaman × 15 lebar, 320–1920 piksel | Beranda, dua direktori, masuk, daftar. Tidak teramati overflow horizontal atau galat halaman di Chromium. Aset SVG, foto dan font dapat diakses. Pemeriksaan otomatis ini tidak mengukur kepuasan pengguna. |
| Uji beban lokal terdahulu | 20 pengguna virtual × 3 iterasi, 60/60 respons berhasil, 120/120 pemeriksaan | 1.200 kegiatan terbit tambahan dan 1 draf. Rata-rata 303,77 ms, p95 429,72 ms, maksimum 435,58 ms. Ini hasil eksplorasi terdahulu pada loopback. E-06 masih terbuka. |
| Pemeriksaan baca-saja 26 Desember | HTTP 200 untuk kedua beranda lokal. Tiga URL contoh 200 pada 8080 dan 404 pada 8098 | Status domain eksternal, restore R2, pengiriman Resend, reboot dan UAT manusia tidak diuji ulang. |

Rujukan kode pengujian meliputi [Foundation](tests/Feature/FoundationTest.php), [pengaman](tests/TestCase.php), [alur sintetis](tests/e2e/synthetic-workflow.spec.js), [GEO UI](tests/e2e/geo-ui.spec.js) dan [GEO berisi data](tests/e2e/geo-nfr.spec.js). Hasil lint PHP 79 berkas dan audit dependensi awal tercatat di [progres](Implementation_Progress.md). Jangan menggabungkan jumlah tes lintas revisi. Simpan bukti penerimaan terpisah di [UAT](UAT_Checklist.md).

## Arsip pengujian awal

**17 Desember 2026 (WITA), updated after recovery.** All identity data in tests are synthetic. Feature tests ran only in isolated Compose project `kajiankami-schema-check` with separate database/media volumes.

| Check | Actual result |
|---|---|
| Isolated migrations | `php artisan migrate --force` passed on PostgreSQL 18; five domain and three technical tables created. |
| Pest regression | `docker compose -p kajiankami-schema-check exec -T app composer test`: exit 0, **18 tests, 165 assertions** on 17 Desember. Covers auth, organizer ownership and re-verification, private evidence, review transitions, events, moderation, account/category administration, public filters/media, guarded ICS and WITA dates. |
| Root migration | Root table count checked as 0; `php artisan migrate --force` exit 0. `migrate:status` shows both migrations Ran. `db:seed --force` inserted four generic categories. |
| Root HTTP smoke | `/`, `/masjid`, `/kajian`, `/login`, `/register`, `/up` HTTP 200; direct `/storage/verification/synthetic.png` HTTP 404. |
| Browser | `npm run test:e2e` against the final root build: exit 0, **4 tests passed**. Covers public pages, invalid filter feedback, CSS, 390 px overflow and preview shells. |
| Encrypted backup/restore | `ops/rehearse-local-restore.sh` exit 0 after root migration; age encrypted local rclone copy and hash checks passed, isolated restore had 8 public tables and current migrations. Isolated Compose volumes were removed after verification. |
| Recovery after host restart | On 17 Desember Docker Desktop and WSL were stopped. `docker desktop start` and `docker compose -p kajiankami up --detach --wait` restored healthy services. Root retained 8 tables, 4 categories, 0 users and both migrations; `/up` HTTP 200. Automatic startup was not configured. |
| Local performance probe | 20 parallel GETs across `/`, `/masjid`, `/kajian` on the final root build: 20 HTTP 200, maximum 301 ms, mean 188 ms. Empty local directory and one run; this is not NFR-04 signoff. |
| Registry/daemon after restart | Docker server 29.4.2 reachable; `registry-1.docker.io/v2/` HTTPS returned expected anonymous HTTP 401. |

The first administration regression found missing reason enforcement for boolean `false`; it was fixed with `Rule::requiredIf`. A second run found stale authenticated user state during same-process deactivation tests; the active-account middleware now checks the database. The final full Pest run passed. Initial Playwright attempts lacked the browser path and loopback permission in the sandbox; after setting the installed path and using authorized loopback access, all four tests passed.

Remote GitHub Actions, R2 restore, production email/tunnel, automatic host startup and final NFR-04 acceptance remain **NOT TESTED**. The local backup is sequential and cannot establish a consistent production snapshot during concurrent writes.

## Remediation regression addendum — 17 Desember 2026 WITA

On isolated Compose projects, the final run passed **35 Pest tests/269 assertions**, **6 Playwright tests**, syntax checks on **69 PHP files**, Vite build, and HTTP 200 on `/up`, `/`, `/masjid`, `/kajian`. Composer audit initially found 35 advisories on eight packages; the compatible lockfile update yields **0**. npm production audit yields **0 vulnerabilities**. Fresh/rollback/remigrate on a separate empty schema project produced **0→8→1→8** tables; the one remaining table after rollback is Laravel's migration ledger. The encrypted local restore matched **12** database media references across logo, poster, synthetic KTP, and synthetic SK. A controlled media change between dump and archive reproduced an inconsistent backup pair. Details and limits: [`docs/remediation/Regression_Test_Report.md`](docs/remediation/Regression_Test_Report.md) and [`docs/remediation/Backup_Consistency_Report.md`](docs/remediation/Backup_Consistency_Report.md). Human UAT and public release remain open.

## Populated performance probe — 18 Desember 2026 WITA

On a new isolated `kajiankami_nfr_probe_20261218` database with 60 synthetic organizers and 1,200 events, three directory scenarios completed **180/180 HTTP 200** across nine rounds of 20 concurrent requests; the largest full-response time was **362 ms** on local loopback. Populated-stack Playwright foundation passed **5/5**. The root database remained 0 users/organizers/events. See [`docs/performance/NFR04_Populated_Probe_2026-12-18.md`](docs/performance/NFR04_Populated_Probe_2026-12-18.md). This is exploratory and does not satisfy E-06 NFR acceptance.
