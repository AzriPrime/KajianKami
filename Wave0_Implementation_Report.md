# KajianKami — Laporan Implementasi Wave 0

**Historical Wave 0 snapshot:** O-02/E-05 GEO is now approved and implemented locally; see `Feature_Completion_Report.md` for current status. The OPEN row below describes the original Wave 0 handoff.

**14 Desember 2026 (WITA) · READY FOR ELEPHANT REVIEW**

Root kerja `D:\Azri\TUGAS\LSV\KajianKami`. Pemeriksaan awal menemukan folder paket EGM, 15 berkas di dalamnya, serta arsip ZIP pendamping. `git --no-optional-locks status --short --branch` melaporkan bahwa root belum merupakan working tree Git. Branch, HEAD, dan PR belum tersedia. Arsip dan seluruh dokumen yang diekstrak diverifikasi byte demi byte. Arsip juga cocok dengan hash SHA-256 sebelum implementasi. Commit dan push tidak dijalankan.

Seluruh dokumen di `KajianKami_EGM_Wave0/` dibaca, termasuk AGENTS, README, Decision Register, templat perubahan, PRD, Architecture, ERD, Data Dictionary, RBAC, Feature Contracts, Route/Form Contract, Figma Handoff, Runbook, Wave0, dan Test Plan. Paket itu berstatus draft untuk ditinjau Elephant. Implementasi di root ini menggunakan keputusan yang ditandai terkunci dan tugas foundation. Dokumen acuan lama yang disebut README tidak terdapat di root yang diperiksa. Rekonsiliasi ini mencakup paket handoff lokal beserta keputusan yang dicatat di dalamnya.

## Rekonsiliasi kontrak

| Referensi | Temuan dan dampak | Keputusan Elephant atau pekerjaan yang tersedia |
|---|---|---|
| DEC-01–09, ADR-02–06, PRD, ERD, RBAC, Feature Contracts | Struktur lima tabel domain, satu organisasi per akun, kegiatan gratis, soft delete dengan slug permanen, unggah logo/poster, filter GET Blade, serta pemisahan status publikasi, agenda, dan moderasi konsisten secara garis besar. RBAC dan kontrak fitur sama-sama membatasi publikasi kepada pemilik yang terverifikasi. | Foundation dapat berjalan independen dari migrasi, role enforcement, atau rute bisnis. |
| O-01, ADR-01/01A, VER, RBAC, QA | KTP disimpan, SK wajib, dan pin masuk pengajuan. Nama dokumen masjid selain SK perlu dicocokkan dengan sumber terdahulu sebelum dibakukan. Retensi pascapenutupan akun, dasar pemrosesan, dan penghapusan termasuk di backup belum ditetapkan. | Tetapkan bukti final dan kebijakan retensi. Uji storage dengan fixture sintetis setelah runtime siap. Blokir dokumen asli dan go-live sebelum O-01 ditutup. |
| O-02, PRD GEO, DIRECTORY, Figma, QA TC-G01–03 | Prioritas, UX pin, radius/urutan, dan penggunaan pin ketika lokasi acara berbeda masih terbuka. Haversine di kontrak adalah draft. | Putuskan prioritas dan mekanisme sebelum implementasi geolokasi. |
| O-03, ERD, Dictionary, PRD, MEDIA | Draft DBML memberi anotasi `timestamp`, sedangkan Dictionary mengusulkan `timestamptz` untuk agenda. Beberapa kolom wajib/default/usulan belum tercermin sebagai constraint DBML. Wilayah administratif, tautan sosial, dan penanda kontak publik belum lengkap. `organizers.created_at` tidak dicantumkan di kedua draft, sementara `updated_at` ditandai usulan di DBML dan belum dirinci di Dictionary. | Sahkan field, tipe, nullable, default, constraint, indeks, aturan penghapusan FK, zona waktu, dan payload sebelum migrasi atau pengikatan form. |
| O-03, RBAC, EVENT, DIRECTORY, SUPER ADMIN | Aturan untuk perubahan saat suspended, edit agenda published, penjadwalan ulang, pengajuan verifikasi ulang, penggantian bukti/pin, dan restore belum lengkap. Daftar upcoming mempunyai aturan, tetapi cakupan archive/postponed masih terbuka. RBAC menyebut pengelolaan kategori, feature contract menyebut CRUD/deactivate, dan draft rute belum membedakan delete dan deactivate. | Sahkan matriks transisi dan hak per tindakan, audit tindakan, deactivation kategori, kebijakan 403/404, serta akses media berdasarkan visibilitas. |
| O-03, AUTH, PRD FR-01, Route/Form | PRD mencantumkan reset dan verifikasi email. Draft rute hanya merinci register/login/logout. Provider email, provisioning Super Admin, dan rincian state email/redirect belum final. | Fortify dicantumkan dengan registrasi endpoint nonaktif. Sahkan kontrak autentikasi sebelum aktivasi. |
| O-04, Architecture, Wave0, Runbook | Root sudah ditunjuk pengguna. Belum ada working tree Git, pembagian file shared dan reviewer belum disahkan di paket, runtime Docker tunggal dan startup WSL2 masih terbuka. | Konfirmasi repo/branch dan ownership untuk integrasi. Pilih satu runtime dan metode startup. Compose tersedia untuk tinjauan dan lolos validasi konfigurasi tanpa daemon. |
| O-05, ADR-06, PRD, Figma, Test Plan | Target NFR-04 adalah maksimal 3 detik pada 20 pengguna konkuren. Metrik waktu, dataset uji, browser target, serta token dan desain final belum ditetapkan. | Sahkan metode pengukuran/browser dan handoff Figma. Halaman Blade saat ini hanya untuk pemeriksaan foundation lokal. |

## Status task dan kriteria penerimaan

| Task | Status | Bukti atau dependensi berikutnya |
|---|---|---|
| INIT-PM-01/02, 03/04, 05/06 | READY FOR ELEPHANT REVIEW | Rekonsiliasi tercatat di atas. Persetujuan versi, schema dan interface tetap pada Elephant. |
| INIT-PM-07/08 | PARTIAL | Root dan AGENTS paket diperiksa. Working tree, branch, ownership shared, dan reviewer belum tersedia atau belum disahkan. |
| INIT-PM-09–12 | PARTIAL | Status dan dependensi tercatat. Freeze dan penerimaan backlog mengikuti review Elephant. |
| INIT-UX-01–03, 04–10 | PARTIAL | Figma Handoff ditelaah sebagai spesifikasi lokal. File Figma dan persetujuan desain belum tersedia dalam paket. |
| INIT-FE-01–03 | PARTIAL | Source Blade/Tailwind/Vite dan browser smoke disiapkan. Build Vite serta HTTP dan CSS browser masih terblokir. |
| INIT-FE-04–07, 08–10 | PENDING | Shell bisnis bersama dan styling final mengikuti handoff desain serta kontrak rute/field. |
| INIT-BE-01/02/06/07/09 | PARTIAL | Bootstrap Laravel, konfigurasi PHP 8.4/Fortify dan harness Pest tersedia. Framework boot, route listing, dan Pest belum lulus runtime. Policy domain menunggu aturan RBAC final. |
| INIT-BE-03/08/10 | PARTIAL | Env PostgreSQL, driver pada image, dan kontainer DB terisolasi sudah didefinisikan. Koneksi aktual menunggu runtime. |
| INIT-BE-04/05/12 | BLOCKED — DECISION REQUIRED | O-03 menahan perubahan migrasi, model bisnis, dan rute/form. |
| INIT-BE-11 | PARTIAL | Namespace media dipisahkan di luar document root, tanpa link publik, dan rute /storage/ ditutup oleh konfigurasi Nginx. Persistensi dan akses melalui controller mengikuti uji runtime dan kontrak fitur. |
| INIT-DQ-01/02 | PARTIAL — DECISION REQUIRED | WSL 2.6.3.0, kernel 6.6.87.2-1, Compose 5.1.3 terdeteksi. Distro/versi Ubuntu, systemd, dan daemon belum terverifikasi. |
| INIT-DQ-03–08 | PARTIAL | Validasi Compose, network, port, dan mount lulus. Build, start, dan persistensi belum diuji. Konfigurasi tunnel, startup host, dan backup mengikuti stage operasional. |
| INIT-DQ-09–11 | PARTIAL | Workflow manual dan smoke Playwright ditulis. YAML dan sintaks JavaScript lulus. GitHub Actions dan browser belum dijalankan. |
| INIT-DQ-12–14 | BLOCKED runtime | Langkah setup dan smoke didokumentasikan di bawah. Fresh install dan restart masih belum terbukti. |

## Inventaris perubahan

Semua path di bawah ini baru di root proyek. Paket EGM awal dan ZIP sumber tetap utuh.

| File | Perubahan dan kontrak |
|---|---|
| `.gitignore`, `.dockerignore` | Abaikan file lokal, kredensial, dan hasil build. Build context mengizinkan input source yang diperlukan. |
| `.env.example` | Contoh konfigurasi lokal dengan key/password kosong, driver pgsql, dan mail in-memory. |
| `composer.json`, `package.json` | Manifest Laravel 13, PHP 8.4, Fortify, Pest, Tailwind 4, Vite, dan Playwright. Lockfile menunggu resolusi paket aktual. |
| `artisan`, `public/index.php`, `bootstrap/app.php`, `bootstrap/providers.php` | Entry point CLI/web, registrasi middleware, error handling, provider, dan pemeriksaan kesehatan Laravel `GET /up`. |
| `bootstrap/cache/.gitignore`, `storage/.gitignore`, `storage/framework/cache/.gitignore`, `storage/framework/sessions/.gitignore`, `storage/framework/views/.gitignore` | Direktori runtime kosong tetap dapat disimpan sebagai bagian scaffold. |
| `app/Providers/AppServiceProvider.php` | Siapkan dependensi Fortify dan tahan registrasi endpoint auth selama Wave 0. |
| `routes/web.php`, `resources/views/foundation.blade.php`, `resources/css/app.css`, `vite.config.js` | GET / pada lingkungan local/testing merender Blade. Vite mengompilasi Tailwind dari template ini. |
| `config/filesystems.php` | Disk verification dan media menggunakan direktori terpisah di luar public. Media kandidat publik tetap menunggu kontrak delivery. |
| `Dockerfile`, `compose.yaml`, `docker/nginx.conf` | Build CSS dan Laravel, PHP-FPM serta Nginx dengan path aset yang sama, PostgreSQL 18 internal, volume DB/media, dan loopback untuk smoke lokal. |
| `phpunit.xml`, `tests/TestCase.php`, `tests/Pest.php`, `tests/Feature/FoundationTest.php` | Pest memeriksa boot/Blade, route auth yang belum aktif, serta pemisahan disk dan respons 404 untuk path dokumen sintetis. |
| `playwright.config.js`, `tests/e2e/foundation.spec.js` | Smoke Chromium memeriksa HTTP /up, halaman /, dan utility Tailwind lewat computed style. |
| `.github/workflows/wave0-foundation.yml` | Draft workflow manual untuk clean build, pemeriksaan koneksi DB, Pest, dan Playwright pada stack runner terisolasi. |
| `Wave0_Implementation_Report.md` | Audit kontrak, status, inventaris, verifikasi dan langkah WSL2/Compose. |

## Pengujian yang dijalankan

| Perintah atau bukti | Hasil aktual |
|---|---|
| SHA-256 ZIP dan perbandingan seluruh entry ZIP dengan folder sumber | LULUS. Hash arsip cocok dengan baseline dan 15 file cocok byte demi byte. |
| `php -l` pada entry point dan file PHP foundation, `node --check`, parse JSON/XML/YAML | LULUS. Lint PHP menggunakan PHP host 8.3.30, sehingga hasil ini hanya bukti sintaks. YAML workflow memuat pemicu manual. |
| `composer validate --no-check-publish` | LULUS dengan peringatan bahwa lisensi belum ditentukan. |
| `docker compose config --no-env-resolution --quiet` dan inspeksi JSON hasil Compose dengan placeholder sintetis | LULUS. PostgreSQL memakai image 18, tanpa port terbit, pada network internal. PHP-FPM juga tanpa port terbit. Web loopback, volume PostgreSQL di `/var/lib/postgresql`, volume media di PHP-FPM, dan Nginx tidak dipasangi volume media. |
| `wsl --version`, `wsl --list --verbose`, `docker info`, dan inventaris Windows | Versi WSL tersedia. Listing distro gagal dengan `Wsl/E_ACCESSDENIED`. Context Docker menunjuk `desktop-linux`, tetapi socket Docker Desktop tidak dapat diakses. Drive D memiliki sekitar 82 GiB ruang kosong saat diperiksa. Akses CIM untuk RAM dan edisi Windows ditolak. |
| DNS Packagist/npm, dry-run Composer offline, npm offline dan `npm ping` | TERBLOKIR. Host registry tidak dapat di-resolve. Cache yang diuji tidak menyediakan dependensi. PHP host 8.3 tanpa pdo_pgsql juga tidak memenuhi baseline 8.4. |
| `php artisan route:list`, `composer test`, `npm run build`, `npm run test:e2e` | TERBLOKIR. `vendor/autoload.php` serta executable Pest, Vite, dan Playwright belum tersedia. |
| Compose build/up, PostgreSQL aktual, persistensi media/DB, uji P0/NFR operasional | BELUM DIJALANKAN. Membutuhkan runtime/registry yang dapat diakses. Gate produk tetap mengikuti kontraknya masing-masing. |

## Urutan verifikasi runtime

Setelah Elephant memilih runtime tunggal dan sesi memperoleh akses WSL2, periksa dari Windows dengan `wsl --list --verbose`. Dari Ubuntu yang ditunjuk, catat `cat /etc/os-release`, `systemctl is-system-running`, `docker info`, dan `docker compose version`. Verifikasi Ubuntu 24.04 dalam mode WSL 2 serta metode startup sebelum acceptance host.

Jalankan dari root yang sama di Ubuntu dengan runtime terpilih dan akses registry. Blok pembuatan .env ini hanya membuat file baru. Pertahankan .env yang sudah ada dan verifikasi isinya secara privat sebelum menyalakan stack.

```bash
if [ ! -e .env ]; then
    cp .env.example .env
    {
        printf 'APP_KEY=base64:%s\n' "$(openssl rand -base64 32)"
        printf 'DB_PASSWORD=%s\n' "$(openssl rand -hex 24)"
    } >> .env
fi
docker compose config --quiet
docker compose up --build --detach --wait
curl --fail --retry 12 --retry-all-errors http://127.0.0.1:8080/up
docker compose exec -T app php artisan route:list --except-vendor
docker compose exec -T app composer test
docker compose exec -T app php artisan db:show
npm install
npx playwright install chromium
npm run test:e2e
docker compose down
```

Setelah dependency resolution berhasil, simpan lockfile yang benar-benar dihasilkan untuk fresh install yang dapat diulang. Acceptance runtime memerlukan bukti versi, log pengujian dan koneksi DB, serta pemeriksaan persistensi sintetis setelah restart/recreate. Workflow GitHub dapat diujikan setelah repo dan koordinasi file disahkan. NFR terkait penerapan tunnel, backup, restore, dan startup host masih mengikuti runbook serta release gate.
