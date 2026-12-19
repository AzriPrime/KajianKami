# KajianKami — Wave 0 Runtime Verification

> Historical Wave 0 record. Current E-01–E-03 approval, root domain migrations and Wave 1–5 results are in `KajianKami_Final_Implementation_Report.md` and `Test_Report.md`. Statements below about missing final specifications apply only to the earlier Wave 0 checkpoint.

**14 Desember 2026 (WITA) · FONDASI LOKAL LULUS · CI REMOTE BELUM DIJALANKAN**

## Verifikasi dari root proyek setelah Continuous Implementation Directive

Git lokal diinisialisasi tanpa commit atau push. Docker Desktop adalah runtime tunggal; proyek Compose `kajiankami` dijalankan dari root dengan `.env` lokal berisi key/password acak dan volume database/media tetap terpasang. Dockerfile sekarang membuat placeholder `.env` kosong di image; secret lokal tetap dikecualikan dari build context. Pemeriksaan berikut adalah hasil terbaru, menggantikan status warning Pest dan hambatan root di bagian riwayat bawah.

| Pemeriksaan | Hasil aktual |
|---|---|
| `docker compose -p kajiankami up --build --detach --wait` | Exit 0; app, db, web aktif; PostgreSQL sehat. |
| PHP/Laravel/PostgreSQL/Nginx, `composer check-platform-reqs`, `php artisan db:show` | PHP 8.4.28, Laravel 13.46.0, PostgreSQL 18.7, Nginx 1.30.0; seluruh syarat platform lulus dan koneksi pgsql berhasil. |
| `GET /up`, `GET /`, dan route `/ui-preview` termasuk shell organizer/Super Admin | HTTP 200 pada route yang diuji; pratinjau UI hanya didaftarkan pada lingkungan local/testing. |
| `npm ci`, `npm run build` | Exit 0; Vite 7.3.8 menghasilkan CSS produksi. npm memberi peringatan kebijakan postinstall esbuild, tanpa kegagalan build. |
| `composer test` setelah perbaikan image | Exit 0; 2 test, 15 assertion, **0 peringatan Pest**. |
| `npm run test:e2e` | Exit 0; 3 Playwright test lulus, termasuk viewport 390 px tanpa overflow pada tiga shell. Ada peringatan lingkungan Node bahwa `NO_COLOR` diabaikan karena `FORCE_COLOR`; bukan kegagalan test. |
| Persistensi root | Schema dan dua file sintetis ditulis sebagai `www-data`, seluruh kontainer di-recreate tanpa menghapus volume, lalu seluruh marker terbaca kembali. URL langsung ke file verifikasi HTTP 404. Hanya marker sintetis tersebut yang kemudian dibersihkan; volume root tetap ada. |
| GitHub Actions | Workflow `wave0-foundation.yml` ditinjau dan YAML dapat diparse; job berisi build, HTTP, Pest, DB, dan Playwright. `actionlint` tidak tersedia; workflow belum dapat dijalankan di GitHub karena belum ada remote/commit. |

Pratinjau mobile: `docs/evidence/wave0-ui-preview-mobile.png`. Wave 0 **lulus secara lokal** untuk foundation. Penerimaan CI remote dan serah terima repository masih **NOT TESTED/BLOCKED** oleh keputusan upstream/reviewer E-07. Wave 1 domain tidak dimigrasikan karena schema dan transisi O-03 belum disahkan.

## Verifikasi lanjutan setelah akses host tersedia

Semua pemeriksaan di bawah dijalankan pada salinan baru `KajianKami_Wave0_Foundation.zip` dengan proyek Compose `kajiankami-wave0-probe-1214`, kredensial sintetis baru, dan port loopback 8080. Salinan uji, kontainer, image lokal proyek, network, dan volume sintetis sudah dihapus sesudah pengujian. Root proyek tidak dipakai untuk menyalakan stack dan tidak memiliki metadata Git. Dua artefak yang dipertahankan di root adalah `composer.lock` dan `package-lock.json`.

| Area | Bukti aktual | Hasil |
|---|---|---|
| Host dan runtime | `wsl -l -v`, perintah di Ubuntu, `docker info`, `docker compose version` | Ubuntu 24.04.3 LTS berjalan sebagai WSL2; PID 1 `systemd`, status `running`. Docker Desktop server 29.4.2 dan Compose 5.1.3 merespons dari Windows dan WSL. |
| Registry | DNS dan HTTPS ke Docker Hub, npm, Packagist; `https://registry-1.docker.io/v2/` | Ketiganya dapat di-resolve dan dihubungi. Registry v2 mengembalikan HTTP 401 untuk permintaan anonim, sesuai perilaku endpoint. Pull image, npm install, dan unduhan Composer juga berhasil. |
| Dependency dan build | `npm install`, `npm ci`, `npm run build`, `docker compose up --build --detach --wait`, build ulang dengan kedua lockfile | Seluruh perintah exit 0. Vite 7.3.8 menghasilkan CSS produksi. Build ulang dengan `composer.lock` dan `package-lock.json` lulus. `npm ci` memberi peringatan kebijakan skrip instalasi esbuild, tetapi build aset dan browser smoke berhasil. |
| Versi layanan dan koneksi DB | Perintah di kontainer app, db, web; `composer check-platform-reqs`; `php artisan db:show` | PHP 8.4.28 dengan `pdo_pgsql`, Laravel 13.46.0, PostgreSQL 18.7, Nginx 1.30.0. Semua syarat platform Composer sukses. Laravel terhubung ke database `kajiankami` di host `db`; tabel domain belum dibuat sesuai cakupan foundation. |
| HTTP dan keamanan media | `curl` ke `/up`, `/`, dan `/storage/verification/wave0-runtime-probe.txt` | `/up` dan `/` HTTP 200; halaman Blade memuat teks fondasi. URL langsung ke file verifikasi privat HTTP 404. |
| Pest Foundation | `composer test`, lalu `pest --display-warnings` | Exit 0; 2 test dan 9 assertion sukses. Ada 2 peringatan yang sama: pembacaan `/var/www/html/.env` gagal karena file sengaja tidak disalin ke image; konfigurasi runtime datang dari `env_file` dan variabel Compose. Peringatan ini perlu dibereskan agar hasil test bersih. |
| Playwright Foundation | `npx playwright install chromium`, `npm run test:e2e` | Chromium terunduh; 1 browser smoke lulus, termasuk pemeriksaan CSS Tailwind melalui Nginx. |
| Persistensi | Penanda sintetis ditulis sebagai `www-data` lewat koneksi Laravel dan disk `verification` serta `media`; semua kontainer di-`force-recreate` tanpa menghapus volume; penanda dibaca ulang | PostgreSQL dan kedua disk media lulus baca ulang setelah recreate. |

Lockfile baru: `composer.lock` SHA-256 `8622714884834DCC0522BDE348C47AF8F4A5D2F26054D036A766C59C90786A8D`; `package-lock.json` SHA-256 `71FCFC70E12EEE679E11428AFFE3E8FA84204FA7FD462B29F031883A4EA0DC5D`.

### Batas penerimaan yang masih terbuka

Pemeriksaan ini menuntaskan hambatan runtime pada laporan awal. Keputusan O-01 sampai O-05, termasuk pilihan runtime tunggal dan metode startup O-04, tetap menunggu keputusan Elephant. Repo/branch dan ownership belum tersedia; workflow GitHub Actions belum dijalankan. Migrasi domain, autentikasi, alur bisnis, backup/restore, tunnel, dan target kinerja 20 pengguna konkuren tidak tercakup oleh foundation smoke ini. Dua peringatan Pest di atas juga masih terbuka. Dengan demikian acceptance Wave 0 secara keseluruhan tetap **PARTIAL**, sementara verifikasi runtime foundation yang sebelumnya terblokir sudah **LULUS**.

## Riwayat pemeriksaan awal sebelum akses host

Pada pemeriksaan awal di root `D:\Azri\TUGAS\LSV\KajianKami`, laporan implementasi dan ke-15 dokumen paket EGM ditinjau kembali. Seluruh 15 file paket EGM dan 31 file foundation cocok byte demi byte dengan ZIP baseline masing-masing. Saat itu perubahan proyek hanya penambahan laporan ini; percobaan dependency dan build dijalankan dalam salinan sementara. Tidak ada metadata Git, commit, push, perubahan keputusan, atau aktivitas pada database proyek.

### Bukti awal

| Acceptance | Perintah atau probe | Hasil |
|---|---|---|
| Distro WSL2, Ubuntu 24.04, systemd | `wsl --version`, `wsl -l -v`, `wsl --status`, dan `wsl --distribution Ubuntu-24.04 --exec sh -lc ...` | WSL 2.6.3.0 dan kernel 6.6.87.2-1 terdeteksi. Listing, status, dan eksekusi distro ditolak dengan `Wsl/E_ACCESSDENIED`. Versi distro, mode distro, dan systemd belum terverifikasi. |
| Docker runtime | `docker context ls`, inspeksi named pipe, `docker desktop status`, `docker --context desktop-linux version`, `docker --context default version`, `docker compose version` | Compose 5.1.3 terdeteksi. Pipe `dockerDesktopLinuxEngine` dan `docker_engine` terlihat. Koneksi ke keduanya menghasilkan `permission denied`. Docker Desktop CLI tidak berhasil mengambil status. Backend dan versi server belum terverifikasi. |
| Akses registry | `Resolve-DnsName -DnsOnly -QuickTimeout` pada Packagist, npm, dan Docker Hub, lalu permintaan curl ke Packagist/npm | Resolver Windows mengembalikan `Access is denied` untuk ketiganya. Curl mengembalikan exit 6 untuk Packagist/npm. Kegagalan terjadi sebelum koneksi HTTPS. |
| Composer | `composer update --no-interaction --no-progress --no-scripts --dry-run` di salinan sementara | Exit 100. Packagist gagal di-resolve. PHP host 8.3.30 dan tidak memiliki pdo_pgsql, sehingga bukan platform acceptance PHP 8.4. `composer.lock` dan `vendor/` belum dihasilkan. |
| npm | `npm ci` mensyaratkan lockfile. Probe yang dijalankan adalah `npm install --no-audit --no-fund --ignore-scripts --fetch-retries=0 --fetch-timeout=10000` di salinan sementara | Exit 1, `ENOTFOUND registry.npmjs.org`. `package-lock.json` dan `node_modules/` belum dihasilkan. Node 24.19.0 dan npm 11.17.0 tersedia di host. |
| Build dan start Compose | `docker compose -p kajiankami-runtime-probe config --quiet`, `docker compose -p kajiankami-runtime-probe build`, lalu build ulang dengan `BUILDX_CONFIG` di direktori sementara | Config exit 0. Build pertama exit 1 saat membuka `~/.docker/buildx/.lock`. Build kedua melewati hambatan direktori Buildx dan exit 1 saat koneksi ke daemon ditolak. `up` belum dijalankan karena build dan akses daemon belum berhasil. |
| PHP 8.4, Laravel 13, PostgreSQL 18, Nginx | `php -v` pada Windows, `php artisan --version` dari root | Host PHP 8.3.30. Artisan exit 255 karena `vendor/autoload.php` belum tersedia. Versi PHP-FPM, Laravel, PostgreSQL, dan Nginx di kontainer belum terverifikasi. |
| GET /up dan halaman Blade | `curl.exe --max-time 5 http://127.0.0.1:8080/up` | Curl exit 7, tidak terhubung dan status HTTP `000`. Halaman Blade belum dapat diuji. |
| Production build Tailwind/Vite | `npm run build` | Exit 1 karena executable Vite belum tersedia. |
| Pest Foundation | `composer test` | Exit 1 karena executable Pest belum tersedia. Belum ada assertion yang dijalankan. |
| Playwright Foundation | `npm run test:e2e` | Exit 1 karena executable Playwright belum tersedia. Browser belum dijalankan. |
| Persistensi PostgreSQL/media | Uji `up --force-recreate` di stack terisolasi dengan satu nilai sintetis dan dua file sintetis | Belum dijalankan. Build dan akses daemon merupakan prasyarat. |

Diagnosis Docker pada sesi ini berubah dari pipe tidak ditemukan menjadi pipe terdeteksi tetapi akses ditolak. Percobaan dengan direktori Buildx yang dapat ditulis menegaskan bahwa penolakan akses daemon masih terjadi sesudah hambatan Buildx dilewati. Untuk registry, dua jalur pemeriksaan Windows menunjukkan kegagalan resolusi nama dari sesi ini. Bukti yang tersedia belum menunjukkan apakah akses akan berhasil di luar sesi ini atau kebijakan host mana yang menyebabkan penolakan.

### Status EGM pada pemeriksaan awal

| Task | Status |
|---|---|
| INIT-DQ-01/02 | PARTIAL. Bukti versi WSL dan Compose tersedia. Distro, systemd, server Docker, dan keputusan runtime tunggal O-04 masih terbuka. |
| INIT-DQ-03–08, 12–14 | BLOCKED. Compose config berhasil, tetapi build/up, versi layanan, smoke HTTP dan persistensi belum memenuhi acceptance. |
| INIT-BE-01/02/03/06–11 | PARTIAL. Bootstrap tersedia. Composer, boot, koneksi pgsql, Pest, dan persistensi media masih terblokir. |
| INIT-FE-01–03, INIT-DQ-09–11 | PARTIAL. npm, production asset build, dan Playwright belum berjalan. |
| O-01 sampai O-05 | Status keputusan tetap terbuka sesuai Decision Register. |

### Rencana verifikasi awal (telah dieksekusi pada salinan uji)

Gunakan runtime tunggal yang dipilih Elephant pada distro proyek. Jalankan dari ekstraksi baru ZIP foundation dalam workspace uji, dengan port 8080 bebas dan nama proyek Compose unik. Gunakan konfigurasi lokal berisi key/password baru sebagaimana langkah di laporan implementasi. Konfirmasi distro dan systemd lewat `cat /etc/os-release`, `ps -p 1 -o comm=`, dan `systemctl is-system-running`. Untuk stack terisolasi ini, gunakan perintah berikut.

```bash
set -euo pipefail
export COMPOSE_PROJECT_NAME="kajiankami-wave0-$(date +%s)-$$"
docker info --format '{{.ServerVersion}}'
docker compose config --quiet
npm install --no-audit --no-fund
npm ls tailwindcss vite @playwright/test
npm run build
docker compose up --build --detach --wait
docker compose exec -T app php -v
docker compose exec -T app php --ri pdo_pgsql
docker compose exec -T app php artisan --version
docker compose exec -T app composer check-platform-reqs
docker compose exec -T app php artisan route:list --except-vendor
docker compose exec -T app php artisan db:show
docker compose exec -T db sh -c 'psql -v ON_ERROR_STOP=1 -U "$POSTGRES_USER" -d "$POSTGRES_DB" -Atc "select version()"'
docker compose exec -T web nginx -v
curl -fsS --retry 12 --retry-all-errors -o /dev/null -w 'GET /up %{http_code}\n' http://127.0.0.1:8080/up
curl -fsS http://127.0.0.1:8080/ | grep -F 'Halaman uji fondasi'
docker compose exec -T app composer test
npx playwright install chromium
npm run test:e2e
docker compose cp app:/var/www/html/composer.lock ./composer.lock
```

Jalankan blok berikut pada shell dan stack uji yang sama. Probe menggunakan koneksi Laravel dan kedua disk media sebagai user PHP-FPM. Baris SQL berada dalam schema QA sementara di database proyek uji. Pembacaan dan pemeriksaan 404 dilakukan setelah kontainer dibuat ulang dengan volume yang sama.

```bash
probe_persistence() {
  docker compose exec -T -u www-data -e WAVE0_PHASE="$1" app php <<'PHP'
<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$db = $app->make('db')->connection();
$phase = getenv('WAVE0_PHASE');
$marker = 'kajiankami-wave0-synthetic';
$path = 'wave0-runtime-probe.txt';

if ($phase === 'write') {
    $db->statement('CREATE SCHEMA wave0_runtime_probe');
    $db->statement('CREATE TABLE wave0_runtime_probe.marker (value text NOT NULL)');
    $db->insert('INSERT INTO wave0_runtime_probe.marker VALUES (?)', [$marker]);
} elseif ($phase === 'read') {
    $rows = $db->select('SELECT value FROM wave0_runtime_probe.marker');
    if (count($rows) !== 1 || $rows[0]->value !== $marker) {
        throw new RuntimeException('Synthetic PostgreSQL marker mismatch');
    }
} else {
    throw new RuntimeException('Unexpected persistence phase');
}

foreach (['verification', 'media'] as $name) {
    $disk = $app->make('filesystem')->disk($name);

    if ($phase === 'write' && $disk->put($path, $marker) !== true) {
        throw new RuntimeException("Cannot write synthetic marker to $name");
    }

    if ($phase === 'read' && $disk->get($path) !== $marker) {
        throw new RuntimeException("Synthetic marker mismatch on disk $name");
    }
}
echo "PostgreSQL and both media disks: $phase passed\n";
PHP
}

probe_persistence write
docker compose up --detach --force-recreate --wait
probe_persistence read
status="$(curl -sS --retry 12 --retry-connrefused -o /dev/null -w '%{http_code}' \
  http://127.0.0.1:8080/storage/verification/wave0-runtime-probe.txt)"
test "$status" = 404
docker compose down
```

Catat output sebelum menyatakan acceptance. Pindahkan hanya lockfile yang berhasil dihasilkan ke root dengan pemeriksaan agar lockfile yang mungkin sudah ada tetap dipertahankan. Lint PHP atas potongan kode persistensi berhasil di host. Pemeriksaan `bash -n` tidak berjalan karena Git Bash ditolak saat membuat objek MSYS. Blok di atas disiapkan untuk eksekusi berikutnya dan belum merupakan bukti pengujian runtime.
