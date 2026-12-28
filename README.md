# KajianKami

KajianKami adalah direktori masjid dan kajian gratis. Jemaah dapat mencari kegiatan berdasarkan lokasi, melihat jadwal, dan mengunduh berkas kalender tanpa membuat akun.

- **Pengurus** mengelola profil organisasi, mengajukan verifikasi, dan menerbitkan kegiatan.
- **Super Admin** meninjau pengajuan, memoderasi kegiatan, serta mengelola akun dan kategori.

Aplikasi menggunakan Laravel 13, Blade, Tailwind CSS, Vite, dan PostgreSQL 18. Docker Compose menjalankan Nginx, PHP-FPM, dan database.

## Menjalankan aplikasi secara lokal

Siapkan Docker Compose dan pilih konteks Docker lokal yang terpisah dari produksi. Gunakan salinan repositori baru. Contoh berikut memakai PowerShell.

```powershell
Copy-Item .env.example .env
```

Di file `.env`, tetapkan `DB_PASSWORD` yang unik dan isi `APP_KEY` dengan hasil perintah berikut.

```powershell
node -e "console.log('base64:' + require('node:crypto').randomBytes(32).toString('base64'))"
```

Jalankan layanan dan migrasi pada database lokal baru.

```powershell
docker compose -p kk_local up -d --build --wait
docker compose -p kk_local exec app php artisan migrate
```

Buka [beranda lokal](http://127.0.0.1:8080). Untuk membuat akun Super Admin lokal, jalankan perintah berikut dan ikuti petunjuk pengisian sandi.

```powershell
docker compose -p kk_local exec app php artisan kajiankami:provision-super-admin admin@example.test
```

## Pengujian

Pengujian fitur menggunakan Pest dan pengujian browser menggunakan Playwright. Gunakan database PostgreSQL khusus pengujian, misalnya `kk_test`, dengan `APP_ENV=testing`. Beberapa tes membuat ulang tabel. Jangan arahkan tes ke database yang menyimpan data pengguna.

Lihat [alur CI](.github/workflows/wave0-foundation.yml) untuk langkah pengujian terisolasi dan [panduan operasi](ops/README.md) untuk prosedur pencadangan.

Gunakan data fiktif untuk demonstrasi. Simpan kredensial, dokumen identitas, dan cadangan di luar Git.
