# Laporan Deployment KajianKami (Reproducible Runbook)

## Demo interaktif, 26 Desember 2026 WITA

Atas permintaan pemilik, demo produksi kembali membuka login, registrasi, pemulihan akun, dashboard sesuai peran, moderasi, kalender dan berbagi. PUBLIC_DEMO=true tetap menandai simulasi. Pengajuan verifikasi menggunakan dua berkas teks contoh buatan server dan tautan Google Maps. Server menolak unggahan berkas pada rute pengajuan dengan HTTP 422. E-04 untuk dokumen asli tetap terbuka.

Pest pada PostgreSQL terisolasi lulus 41 tes dengan 313 asersi. Playwright Edge pada 390 px mengonfirmasi beranda, login, registrasi, lupa sandi dan detail kajian memberi 200 lewat HTTPS. Tamu diarahkan ke login dari verifikasi. Kalender memuat label [Demo]. Pengiriman email produksi dan alur pendaftaran lengkap belum diuji ulang pada revisi ini.

## Riwayat rilis demo baca saja, 26 Desember 2026 WITA (digantikan demo interaktif)

Serambi aktif di [kajiankami.my.id](https://kajiankami.my.id) dengan izin khusus demo dan push main. Catatan sebelumnya tentang Serambi yang hanya tersedia di staging merupakan riwayat. E-04 untuk identitas asli serta penerimaan UAT dan NFR tetap terbuka.

Produksi menggunakan APP_ENV=production dan PUBLIC_DEMO=true di .env lokal. Middleware PublicDemo hanya mengizinkan pembacaan direktori dan media publik dalam grup web. Kalender dan tautan berbagi disembunyikan. Jangan mematikan mode ini pada basis data berisi simulasi. Gunakan lingkungan bersih sebelum membuka layanan nyata.

Produksi memuat 30 profil masjid dari tiga kota, 30 jadwal simulasi (14 mendatang saat diperiksa), 30 foto dan 30 poster. Tiga foto cocok persis, sisanya ilustrasi regional. Nama dan alamat berasal dari fixture Kalsel. Jadwal asli staging dipertahankan termasuk tanggal lampau. Kategori dicocokkan melalui slug, Kajian Umum ditambahkan dan Hadis dipertahankan.

Impor transaksional menggunakan kolom publik terpilih dan media logos serta posters. Pemilik baru memakai alamat example.invalid dan sandi acak independen. Tidak ada akun superadmin yang disalin. Pemeriksaan SQL menemukan nol referensi dokumen identitas dan surat keputusan. Snapshot pg_dump pra-rilis berada sementara di /tmp/pre-serambi-2651.dump dalam container DB, daftar arsip terbaca, pemulihan belum diuji. Image sebelumnya bertag before-serambi-2651. Snapshot awal tidak memuat data demo.

## Catatan pembaca · 26 Desember 2026 WITA

**Prosedur berikut merekam langkah yang pernah dilakukan.** Jangan menyalin konfigurasi lama langsung ke produksi. Origin utama pada port 8080 masih memberikan HTTP 200 lokal untuk `/ui-preview`, `/ui-preview/organizer` dan `/ui-preview/super-admin` karena lingkungan local. Staging 8098 mengembalikan 404 pada ketiganya. Belum ada uji ulang URL tersebut melalui domain publik. Periksa perubahan lingkungan produksi, proxy tepercaya, sesi, cache dan URL verifikasi dalam rencana rilis yang disetujui.

Staging memakai DB dan Mailpit terpisah. [Serambi](UI_UX_Redesign_Handoff.md) hanya berada di staging dan working tree. Clone commit awal tidak menjamin paritas dengan lingkungan saat ini. Jangan melakukan build dari working tree ini untuk produksi tanpa meninjau perubahan yang ikut terbawa. [Panduan penulis](Handoff_Agen_Penulis_Laporan.md) memisahkan klaim langsung dan riwayat.

## Bukti deployment sebelumnya

> **Status saat laporan ini dibuat (20 Desember 2026 WITA):**
> - **Production:** `https://kajiankami.my.id` → Kiri (`127.0.0.1:8080`, DB `kajiankami`) — **HTTP 200**
> - **Staging:** `http://127.0.0.1:8098` (DB `kk_staging`, Mailpit `127.0.0.1:8025`) — **HTTP 200**
> - **Monitoring:** Uptime Kuma `http://127.0.0.1:3001` — **healthy**
> - **Backup off-site:** `kajiankami-backup.timer` harian pukul `02:00 WITA` (`18:00 UTC`) → Cloudflare R2 (`r2:kajiankami-backups`)
> - **Email produksi:** Resend SMTPS (`smtp.resend.com:465`, pengirim `noreply@kajiankami.my.id`, domain `verified` di `ap-northeast-1`)
> - **Repository:** `https://github.com/AzriPrime/KajianKami.git` (branch `main`, commit awal `97c01fa`)
>
> **Peringatan keamanan:** Seluruh contoh di dokumen ini memakai placeholder. **Jangan pernah menyimpan** `.env`, API key, Access/Secret Key, credentials JSON Tunnel, `cert.pem`, atau private key `age` di dalam repository Git.

---

## 1. Arsitektur Deployment

```mermaid
flowchart TD
    U["Pengguna / Browser"] -->|HTTPS| CF["Cloudflare Edge (DNS & TLS)"]
    CF --> CFD["cloudflared (WSL2 systemd)"]
    CFD -->|"http://127.0.0.1:8080"| NGX["Nginx (stable-alpine)"]
    UK["Uptime Kuma (:3001)"] -.->|Health Check /up| NGX
    NGX -->|FastCGI :9000| PHP["PHP 8.4-FPM / Laravel 13"]
    PHP --> PG[("PostgreSQL 18\n(internal network)")]
    PHP --> MED[("Docker Media Volume\n(guarded outside webroot)")]
    PHP -->|SMTPS :465| RS["Resend SMTP"]
    PG --> BK["ops/backup.sh\n(systemd timer + pg_dump + tar)"]
    MED --> BK
    BK -->|"age + rclone"| R2[("Cloudflare R2\n(kajiankami-backups)")]
```

| Layer | Teknologi | Versi / Konfigurasi Terverifikasi |
|---|---|---|
| Host OS | Windows | + Task Scheduler (`KajianKami-Local-Startup`) |
| Linux Environment | WSL2 Ubuntu | 24.04 LTS (`systemd` aktif) |
| Container Runtime | **Kiri** *(migrasi dari Docker Desktop)* | Context Windows `kiri` · socket WSL2 `/run/kiri/docker.sock` |
| Orchestration | Docker Compose | `compose.yaml` + `ops/compose.monitoring.yaml` + `ops/compose.staging.yaml` |
| Public Access & HTTPS | Cloudflare Tunnel (`cloudflared`) | `2026.12.2` (`cloudflared-kajiankami.service`) |
| Web Server | Nginx | `nginx:stable-alpine` (port lokal `127.0.0.1:8080`) |
| App Runtime | PHP-FPM / Laravel | `php:8.4-fpm-bookworm` · `laravel/framework: ^13.0` · `composer:2` |
| Frontend Build | Node / Vite / Tailwind | `node:24-bookworm-slim` · Vite 7 |
| Database | PostgreSQL | `postgres:18` (jaringan internal `database`) |
| File Storage | Docker Named Volume | `kajiankami_media` → `/var/www/html/storage/app/media` |
| Email Service | Resend SMTPS | `smtp.resend.com:465` (`noreply@kajiankami.my.id`) |
| Monitoring | Uptime Kuma | `louislam/uptime-kuma:2` (`127.0.0.1:3001`) |
| Backup | `systemd Timer` + Bash + `age` + `rclone` | Enkripsi `.tar.age` → Cloudflare R2 (`02:00 WITA` / `18:00 UTC`) |
| Source Control & CI | GitHub Private Repo + Actions | `.github/workflows/wave0-foundation.yml` |

---

## 2. Prasyarat Reproducibility

Pastikan tersedia sebelum mulai:
- **Windows** dengan **WSL2 Ubuntu 24.04 LTS** dan **`systemd` aktif** (`ps -p 1 -o comm=` → `systemd`).
- **Kiri** terpasang dan berjalan (`docker context ls` menampilkan `kiri *`).
- **Ruang disk Drive `C:`** minimal **≥ 5–10 GB** kosong sebelum build image (disk penuh dapat merusak cache BuildKit / WSL2 `E_FAIL`).
- **CLI di WSL2:** `age`, `rclone`, `cloudflared`, `docker`.
- **Akun eksternal:** GitHub (private repo), domain (contoh: `kajiankami.my.id`), Cloudflare (DNS + Tunnel + R2), dan Resend.

Cek cepat semua prasyarat:

```powershell
# PowerShell (Windows)
Get-PSDrive C, D | Select-Object Name, @{N='FreeGB';E={[math]::Round($_.Free/1GB,2)}}
docker context ls
wsl -d Ubuntu-24.04 -- bash -lc 'ps -p 1 -o comm=; which age rclone cloudflared docker; cloudflared --version; rclone version | head -n 1'
```

---

## 3. Langkah Deployment dari Awal (End-to-End)

### Langkah 1 — Clone Repository & Siapkan `.env`

```powershell
git clone https://github.com/AzriPrime/KajianKami.git
cd KajianKami
Copy-Item .env.example .env
```

Isi nilai `.env` (tanpa UTF-8 BOM — gunakan editor seperti VS Code atau simpan UTF-8 no BOM):

```env
APP_NAME=KajianKami
APP_ENV=local
APP_KEY=base64:<GENERATE_APP_KEY>
APP_DEBUG=false
APP_URL=https://kajiankami.my.id
APP_LOCALE=id

DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=kajiankami
DB_USERNAME=kajiankami
DB_PASSWORD=<STRONG_RANDOM_PASSWORD>

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
TRUSTED_PROXIES=*
CACHE_STORE=file
QUEUE_CONNECTION=sync
LOG_CHANNEL=stderr

MAIL_MAILER=smtp
MAIL_SCHEME=smtps
MAIL_HOST=smtp.resend.com
MAIL_PORT=465
MAIL_USERNAME=resend
MAIL_PASSWORD=<RESEND_API_KEY>
MAIL_FROM_ADDRESS=noreply@kajiankami.my.id
MAIL_FROM_NAME=KajianKami
```

> **Konfigurasi acuan untuk evaluasi.** Contoh di atas mencatat keadaan saat deployment. Evaluasi target `APP_ENV=production` di lingkungan terpisah sebelum rilis yang disetujui.

> **Catatan `TRUSTED_PROXIES`:** Aplikasi mendukung `TRUSTED_PROXIES` secara opt-in di [bootstrap/app.php](bootstrap/app.php). Saat berada di belakang Cloudflare Tunnel HTTPS, tinjau batas kepercayaan proxy. Nilai historis `TRUSTED_PROXIES=*` perlu evaluasi operator. Pertahankan `SESSION_SECURE_COOKIE=true` agar cookie sesi (`Secure; HttpOnly; SameSite=Lax`), CSRF, dan signed URL verifikasi email memakai skema `https://`.

Generate `APP_KEY` baru bila belum ada (jalankan setelah container `app` naik, atau memakai PHP lokal):

```powershell
docker --context kiri compose -p kajiankami exec app php artisan key:generate --show
```

---

### Langkah 2 — Build & Jalankan Stack di Kiri

```powershell
# Validasi konfigurasi Compose
docker --context kiri compose -p kajiankami -f compose.yaml -f ops/compose.monitoring.yaml --profile monitoring config --quiet

# Build image dan nyalakan DB, App, Nginx, dan Uptime Kuma
docker --context kiri compose -p kajiankami -f compose.yaml -f ops/compose.monitoring.yaml --profile monitoring up --build --detach --wait

# Cek status seluruh container (semua harus healthy)
docker --context kiri ps --format "table {{.Names}}\t{{.Status}}\t{{.Ports}}"
```

---

### Langkah 3 — Migrasi Database & Provision Super Admin (Database Kosong)

> **Peringatan:** Jalankan perintah `migrate --force` / `db:seed` **hanya** setelah memastikan target database benar. Jangan pernah menjalankan `migrate:fresh` atau `RefreshDatabase` di database produksi atau staging yang berisi data penting.

```powershell
# Jalankan migrasi
docker --context kiri exec -T kajiankami-app-1 php artisan migrate --force

# Cek status migrasi (diharapkan 3 migrasi Ran)
docker --context kiri exec kajiankami-app-1 php artisan migrate:status

# Provision akun Super Admin secara interaktif
docker --context kiri exec -it kajiankami-app-1 php artisan kajiankami:provision-super-admin
```

Hasil yang diharapkan:

```text
2026_12_14_000000_create_auth_technical_tables ..................... [1] Ran
2026_12_14_000001_create_domain_tables ............................. [1] Ran
2026_12_18_000000_add_event_geo_coordinates ........................ [2] Ran
```

---

### Langkah 4 — Hubungkan Domain ke Cloudflare

1. Di **Cloudflare Dashboard** → **Add a domain** → masukkan `kajiankami.my.id` → pilih paket **Free**.
2. Pada halaman *Review your DNS records*, `0 DNS records` adalah normal untuk domain baru yang memakai Cloudflare Tunnel → klik **Continue to activation**.
3. Salin 2 nameserver Cloudflare yang tampil (pada deployment ini: `anita.ns.cloudflare.com`, `glen.ns.cloudflare.com`).
4. Di portal registrar (**IDCloudHost**) → menu **Nameservers → Custom Nameservers** → masukkan kedua nameserver Cloudflare → **Simpan**.
5. Verifikasi propagasi DNS:

```powershell
nslookup -type=NS kajiankami.my.id 1.1.1.1
```

*(Opsional: lampirkan screenshot halaman Cloudflare DNS Overview status **Active** di `docs/screenshots/cloudflare-dns.png`.)*

---

### Langkah 5 — Setup Cloudflare Tunnel (`cloudflared`) & Auto-Start `systemd`

#### 5.1 Install `cloudflared` di WSL2 Ubuntu 24.04

```powershell
wsl -d Ubuntu-24.04 -u root -- bash -lc 'curl -fsSL https://github.com/cloudflare/cloudflared/releases/latest/download/cloudflared-linux-amd64.deb -o /tmp/cloudflared.deb && dpkg -i /tmp/cloudflared.deb && rm -f /tmp/cloudflared.deb && cloudflared --version'
```

#### 5.2 Login, Buat Named Tunnel, & Arahkan DNS

```powershell
# Membuka tautan OAuth browser untuk membuat cert.pem
wsl -d Ubuntu-24.04 -- cloudflared tunnel login

# Buat named tunnel (simpan Tunnel ID yang dicetak)
wsl -d Ubuntu-24.04 -- cloudflared tunnel create kajiankami
```

Tulis `/home/<USER_WSL>/.cloudflared/config.yml` (ganti `<TUNNEL_ID>` dan `<USER_WSL>`):

```yaml
tunnel: <TUNNEL_ID>
credentials-file: /home/<USER_WSL>/.cloudflared/<TUNNEL_ID>.json

ingress:
  - hostname: kajiankami.my.id
    service: http://127.0.0.1:8080
  - hostname: www.kajiankami.my.id
    service: http://127.0.0.1:8080
  - service: http_status:404
```

Amankan izin file, validasi ingress, dan buat DNS CNAME route:

```powershell
wsl -d Ubuntu-24.04 -- bash -lc 'chmod 600 ~/.cloudflared/config.yml && cloudflared tunnel ingress validate'
wsl -d Ubuntu-24.04 -- cloudflared tunnel route dns kajiankami kajiankami.my.id
wsl -d Ubuntu-24.04 -- cloudflared tunnel route dns kajiankami www.kajiankami.my.id
```

#### 5.3 Aktifkan Service `systemd`

Buat `/etc/systemd/system/cloudflared-kajiankami.service`:

```ini
[Unit]
Description=Cloudflare Tunnel for kajiankami.my.id
After=network-online.target docker.service
Wants=network-online.target

[Service]
Type=simple
User=<USER_WSL>
ExecStart=/usr/bin/cloudflared --config /home/<USER_WSL>/.cloudflared/config.yml tunnel run kajiankami
Restart=always
RestartSec=5

[Install]
WantedBy=multi-user.target
```

Aktifkan dan jalankan:

```powershell
wsl -d Ubuntu-24.04 -u root -- systemctl daemon-reload
wsl -d Ubuntu-24.04 -u root -- systemctl enable --now cloudflared-kajiankami.service
wsl -d Ubuntu-24.04 -u root -- systemctl is-active cloudflared-kajiankami.service
```

---

### Langkah 6 — Setup Email Produksi (Resend SMTP)

1. Di dashboard **Resend** → **Domains** → tambahkan `kajiankami.my.id` (region `ap-northeast-1`).
2. Pasang DNS record **DKIM** (`resend._domainkey`) dan **SPF** (`rsend`, `send`) di Cloudflare hingga status semuanya **`verified`**.
3. Buat **API Key** Resend (*Sending access* untuk `kajiankami.my.id`) dan masukkan ke `MAIL_PASSWORD` di `.env`.
4. Recreate container `app` agar membaca `.env` baru:

```powershell
docker --context kiri compose -p kajiankami up --detach --wait app
```

5. Uji kirim email langsung dari container `app` (ganti alamat tujuan dengan inbox uji):

```powershell
docker --context kiri exec kajiankami-app-1 php -r "require 'vendor/autoload.php'; \$a=require 'bootstrap/app.php'; \$a->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); Illuminate\Support\Facades\Mail::raw('Uji Resend KajianKami', fn(\$m)=>\$m->to('uji@example.com')->subject('[Uji] Resend')); echo 'RESEND_SEND_OK';"
```

*(Opsional: lampirkan screenshot domain Resend status **verified** di `docs/screenshots/resend-verified.png`.)*

---

### Langkah 7 — Setup Backup Terenkripsi Otomatis (`age` + `rclone` → Cloudflare R2 + `systemd Timer`)

#### 7.1 Generate Keypair `age` (Di Luar Git)

```powershell
wsl -d Ubuntu-24.04 -- bash -lc 'mkdir -p ~/.config/kajiankami && chmod 700 ~/.config/kajiankami && age-keygen -o ~/.config/kajiankami/age-key.txt && chmod 600 ~/.config/kajiankami/age-key.txt && grep public ~/.config/kajiankami/age-key.txt'
```

> **Penting:** Simpan salinan offline **private key** (`~/.config/kajiankami/age-key.txt`) secara terpisah dari Cloudflare R2. Tanpa private key tersebut, file `.tar.age` tidak dapat didekripsi.

#### 7.2 Buat Bucket & API Token R2

1. Di **Cloudflare Dashboard** → **R2 Object Storage** → buat bucket private **`kajiankami-backups`**.
2. Di **Manage R2 API Tokens** → buat token dengan izin **Object Read & Write** khusus bucket `kajiankami-backups`.
3. Simpan **Access Key ID**, **Secret Access Key**, dan S3 endpoint `https://<ACCOUNT_ID>.r2.cloudflarestorage.com`.

#### 7.3 Konfigurasi `rclone` (Di Luar Git)

Isi `~/.config/rclone/rclone.conf` (`chmod 600`) — gunakan Python atau editor teks langsung agar karakter kunci tidak terpotong oleh escaping shell PowerShell:

```ini
[r2]
type = s3
provider = Cloudflare
access_key_id = <R2_ACCESS_KEY_ID>
secret_access_key = <R2_SECRET_ACCESS_KEY>
region = auto
endpoint = https://<ACCOUNT_ID>.r2.cloudflarestorage.com
no_check_bucket = true
```

Uji akses bucket:

```powershell
wsl -d Ubuntu-24.04 -- chmod 600 ~/.config/rclone/rclone.conf
wsl -d Ubuntu-24.04 -- rclone ls r2:kajiankami-backups
```

*(Catatan: `no_check_bucket = true` diperlukan untuk token yang dibatasi ke 1 bucket; perintah `rclone lsd r2:` memang akan mengembalikan `403 AccessDenied` karena tidak punya izin list seluruh bucket.)*

#### 7.4 Buat `/etc/kajiankami/backup.env`, Service, & Timer

`/etc/kajiankami/backup.env` (`chmod 600`, milik root):

```env
AGE_RECIPIENT=<AGE_PUBLIC_KEY>
RCLONE_REMOTE=r2:kajiankami-backups
COMPOSE_PROJECT_NAME=kajiankami
BACKUP_DIR=/var/backups/kajiankami
RCLONE_CONFIG=/home/<USER_WSL>/.config/rclone/rclone.conf
DOCKER_HOST=unix:///run/kiri/docker.sock
```

> **Penting untuk Kiri:** baris `DOCKER_HOST=unix:///run/kiri/docker.sock` wajib ada agar `ops/backup.sh` di dalam WSL2 berbicara langsung ke engine **Kiri** (bukan `/var/run/docker.sock` milik Docker Desktop).

`/etc/systemd/system/kajiankami-backup.service`:

```ini
[Unit]
Description=KajianKami encrypted backup to Cloudflare R2
After=network-online.target docker.service
Wants=network-online.target

[Service]
Type=oneshot
User=<USER_WSL>
WorkingDirectory=/mnt/d/Azri/TUGAS/LSV/KajianKami
EnvironmentFile=/etc/kajiankami/backup.env
ExecStart=/bin/bash /mnt/d/Azri/TUGAS/LSV/KajianKami/ops/backup.sh
```

`/etc/systemd/system/kajiankami-backup.timer` (jadwal harian `02:00 WITA` = `18:00:00 UTC`):

```ini
[Unit]
Description=Daily KajianKami encrypted backup (02:00 WITA / 18:00 UTC)

[Timer]
OnCalendar=*-*-* 18:00:00 UTC
Persistent=true
Unit=kajiankami-backup.service

[Install]
WantedBy=timers.target
```

Aktifkan timer dan jalankan 1x uji backup langsung:

```powershell
wsl -d Ubuntu-24.04 -u root -- mkdir -p /var/backups/kajiankami
wsl -d Ubuntu-24.04 -u root -- chown <USER_WSL>:<USER_WSL> /var/backups/kajiankami
wsl -d Ubuntu-24.04 -u root -- chmod 700 /var/backups/kajiankami
wsl -d Ubuntu-24.04 -u root -- systemctl daemon-reload
wsl -d Ubuntu-24.04 -u root -- systemctl enable --now kajiankami-backup.timer
wsl -d Ubuntu-24.04 -u root -- systemctl start kajiankami-backup.service
wsl -d Ubuntu-24.04 -u root -- journalctl -u kajiankami-backup.service -n 20 --no-pager
wsl -d Ubuntu-24.04 -- rclone ls r2:kajiankami-backups
```

Hasil terverifikasi pada 19 Desember 2026:

```text
Encrypted backup uploaded: r2:kajiankami-backups/kajiankami-20261219T123531Z.tar.age
Backup timing: downtime_ms=9975 capture_ms=10860 total_ms=13321
    51400 kajiankami-20261219T123531Z.tar.age
```

*(Opsional: lampirkan screenshot objek `.tar.age` di Cloudflare R2 Dashboard di `docs/screenshots/r2-backup.png`.)*

---

### Langkah 8 — Setup Uptime Kuma (Monitoring Lokal)

1. Pastikan container `kajiankami-uptime-kuma-1` sehat pada `http://127.0.0.1:3001` (jangan ekspos port `3001` ke publik).
2. Buat akun admin Uptime Kuma.
3. Tambahkan monitor HTTP: `KajianKami local /up` → `http://web/up` (atau `http://127.0.0.1:8080/up`).

---

## 4. Alur Kerja Staging → Production (Wajib Diikuti)

Jangan pernah langsung menguji perubahan di prod. Selalu mulai dari **staging (`8098`)**:

```powershell
# 1. Jalankan stack staging terisolasi (memakai Mailpit di :8025 dan DB kk_staging)
docker --context kiri compose -p kajiankami_staging --env-file .env.staging -f compose.yaml -f ops/compose.staging.yaml up --detach --wait

# 2. (Bila mengubah file Blade/PHP sementara di staging) salin & bersihkan view cache
docker --context kiri cp resources/views/<file>.blade.php kajiankami_staging-app-1:/var/www/html/resources/views/<file>.blade.php
docker --context kiri exec kajiankami_staging-app-1 php artisan view:clear

# 3. Verifikasi manual di http://127.0.0.1:8098 dan Mailpit http://127.0.0.1:8025

# 4. Setelah disetujui, rebuild & deploy ke prod (tanpa menghapus volume DB/media)
docker --context kiri compose -p kajiankami -f compose.yaml -f ops/compose.monitoring.yaml --profile monitoring up --build --detach --wait app web
```

---

## 5. Verifikasi Pasca-Deployment

```powershell
# Cek seluruh route HTTPS prod dan asset
foreach ($p in @('/up', '/', '/kajian', '/masjid', '/login', '/register', '/images/logo-kajiankami.png?v=2')) {
    $code = curl.exe -s -o NUL -w "%{http_code}" "https://kajiankami.my.id$p"
    "$p -> HTTP $code"
}

# Pastikan header cookie sesi aman (Secure; HttpOnly; SameSite=Lax)
curl.exe -s -o NUL -D - https://kajiankami.my.id/login | Select-String -Pattern '^(HTTP/|Set-Cookie:)'

# Pastikan migrasi berjalan & tidak ada Fatal error di HTML
docker --context kiri exec kajiankami-app-1 php artisan migrate:status
```

---

## 6. Pemulihan & Restore Terisolasi

Untuk menguji restore dari backup R2 tanpa menyentuh prod:

```powershell
# 1. Unduh backup terenkripsi dari R2
wsl -d Ubuntu-24.04 -- rclone copyto r2:kajiankami-backups/<NAMA_FILE>.tar.age /tmp/<NAMA_FILE>.tar.age

# 2. Restore ke project Compose baru yang terisolasi (bukan 'kajiankami')
wsl -d Ubuntu-24.04 -- bash -lc 'AGE_IDENTITY_FILE=~/.config/kajiankami/age-key.txt RESTORE_PROJECT=kajiankami_restore_test /mnt/d/Azri/TUGAS/LSV/KajianKami/ops/restore-isolated.sh /tmp/<NAMA_FILE>.tar.age'
```

*(Lihat juga [ops/README.md](ops/README.md) dan [Deployment_Runbook.md](Deployment_Runbook.md).)*

---

## 7. Troubleshooting Nyata (Lessons Learned)

| Gejala | Penyebab | Solusi |
|---|---|---|
| `HTTP 530` di `https://kajiankami.my.id` | Daemon `cloudflared` berhenti atau WSL2 hang | `wsl --shutdown`, buka ulang Kiri/WSL2, lalu `systemctl restart cloudflared-kajiankami` |
| `Wsl/Service/CreateInstance/E_FAIL` atau crash *no space on disk* | Drive `C:` penuh (`0.01 GB` free) | Kosongkan minimal 5–10 GB di `C:` dan hapus container/image lama |
| `composer install` selesai `0.1s` tapi `vendor/autoload.php` hilang | Layer `composer:2` korup (`0 bytes`) setelah build saat disk penuh | `docker --context kiri builder prune -f`, `rmi -f composer:2`, `pull composer:2`, lalu rebuild |
| `SignatureDoesNotMatch` saat `rclone ls r2:...` | Escaping PowerShell memotong karakter `secret_access_key` di heredoc | Tulis `~/.config/rclone/rclone.conf` langsung via editor / Python (pastikan panjang `access_key_id = 32`, `secret_access_key = 64`) |
| `rclone copyto` gagal `501 NotImplemented` di percobaan 1 | Quirks `rclone v1.60.1-DEV` bawaan Ubuntu | Retry otomatis `rclone` (2/3) berhasil; atau upgrade `rclone` ke rilis terbaru |
| `ops/backup.sh` tidak menemukan container di Kiri | Default socket WSL2 masih mengarah ke Docker Desktop | Tambahkan `DOCKER_HOST=unix:///run/kiri/docker.sock` di `/etc/kajiankami/backup.env` |
| `Set-Content -Encoding UTF8` merusak baris 1 `.env` | PowerShell 5.1 menambahkan UTF-8 BOM | Simpan `.env` menggunakan UTF-8 tanpa BOM |
| Popup `<dialog>` muncul di pojok kiri atas | Preflight Tailwind menimpa `margin: auto` default | Tambahkan `position: fixed; inset: 0; margin: auto;` pada elemen `<dialog>` |

---

## 8. Catatan Dokumentasi & Screenshot

Daftar di bawah adalah usulan bukti. [Dua tangkapan layar Serambi](Current_UI_Screenshots/README.md) berasal dari staging. Jangan menandainya sebagai produksi.

Untuk melengkapi arsip bukti visual (opsional), simpan tangkapan layar berikut di folder `docs/screenshots/` (pastikan **menutupi/sensor** token, API key, email pribadi bila dipublikasikan):

- `docs/screenshots/home-desktop.png` — tampilan beranda live `https://kajiankami.my.id` (sudah tersedia versi baseline audit di [Current_UI_Screenshots/home-desktop.png](Current_UI_Screenshots/home-desktop.png))
- `docs/screenshots/cloudflare-dns.png` — status zone `kajiankami.my.id` **Active** & CNAME Tunnel
- `docs/screenshots/resend-verified.png` — domain `kajiankami.my.id` **verified** di Resend
- `docs/screenshots/r2-backup.png` — objek `kajiankami-*.tar.age` di bucket `kajiankami-backups`
- `docs/screenshots/uptime-kuma.png` — monitor `/up` berwarna hijau (**Up / 200 OK**)

---

## 9. Checklist Keamanan & Gate Sebelum Data Asli

- [ ] **Rotate API Key Resend** dan **R2 Access/Secret Key** karena paparan telah dilaporkan, lalu perbarui `.env` & `~/.config/rclone/rclone.conf`.
- [ ] Simpan cadangan **private key `age`** (`~/.config/kajiankami/age-key.txt`) di luar perangkat server & terpisah dari Cloudflare R2.
- [ ] Selesaikan **Human UAT** pada [UAT_Checklist.md](UAT_Checklist.md).
- [ ] Tutup keputusan privasi & retensi dokumen KTP/SK asli (**E-04**) sebelum membuka pendaftaran sungguhan.
- [ ] Uji **reboot/logon Windows** untuk memverifikasi auto-start Kiri, `cloudflared-kajiankami.service`, dan `kajiankami-backup.timer`.
- [ ] Jalankan workflow CI `.github/workflows/wave0-foundation.yml` di tab **Actions** GitHub.

### Regresi setelah perubahan antarmuka

Jalankan Pest hanya pada proyek Docker pengujian dengan volume PostgreSQL khusus dan basis data seperti kk_ci. Gunakan APP_ENV=testing pada proses pengujian. Jangan jalankan RefreshDatabase pada staging, pratinjau atau produksi. Rute /ui-preview hanya tersedia pada lingkungan local dan testing. Contoh konfigurasi CI ada di .github/workflows/wave0-foundation.yml. Pengaman baru berlaku sesudah image dibangun ulang dengan sumber terbaru.
