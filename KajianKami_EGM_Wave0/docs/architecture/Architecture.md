# Architecture — locked baseline
```mermaid
flowchart TB
 U[Browser] -->|HTTPS| CF[Cloudflare DNS / HTTPS]
 subgraph WSL[WSL2 - Ubuntu 24.04 LTS]
 subgraph D[Docker Compose]
 T[cloudflared] -->|HTTP internal| N[Nginx]
 N -->|FastCGI| A[Laravel 13 PHP-FPM / Blade Tailwind]
 A -->|SQL internal| P[(PostgreSQL 18)]
 A --- M[(Media volume)]
 P --- V[(Database volume)]
 end
 B[systemd Timer + Bash / pg_dump tar age rclone]
 end
 CF <-->|Encrypted tunnel| T
 P -.-> B
 M -.-> B
 B -.-> R[(Private Cloudflare R2)]
```
WSL2 berjalan pada Windows host. Nginx menyajikan static assets dari build Vite dan public media yang diizinkan; private verification storage tidak boleh masuk document root. PHP-FPM dan Nginx harus berbagi akses path aplikasi/aset yang konsisten. Tidak publish port PostgreSQL ke host/internet. Elephant memilih Docker Desktop dengan WSL2 backend sebagai runtime tunggal dan verifikasi lokalnya lulus. WSL2 tidak menjamin uptime ketika Windows mati/sleep; uji startup Windows, WSL2, Docker, tunnel dan timer. aaPanel tidak ditampilkan pada diagram. Elephant memilih Fortify dan local mail sandbox; Resend digunakan untuk production hanya apabila kredensial tersedia. Jangan mengganti stack.
