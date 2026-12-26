# Integrasi eksternal · 26 Desember 2026 WITA

| Integrasi | Bukti | Belum ditutup |
|---|---|---|
| Kiri dan WSL2 Ubuntu 24.04 | Delapan container sehat melalui konteks kiri. Docker Desktop merupakan lingkungan awal. | Uji sesudah reboot dan login, kapasitas drive, pemilik operasi. |
| Cloudflare Tunnel | Layanan systemd aktif. Deployment sebelumnya melaporkan HTTPS domain utama dan www. | Periksa ulang akses eksternal, redirect, proxy dan pembatasan rute contoh. |
| Resend | Origin utama dikonfigurasi ke smtp.resend.com port 465. Uji kirim dilaporkan berhasil. | Rotasi kunci, konfirmasi penerimaan dan pemantauan kegagalan setelah rotasi. |
| Mailpit dan Gmail | Staging mengirim ke Mailpit. Verifikasi dan reset melalui kotak uji pernah lulus. Gmail SMTPS adalah riwayat preview 8096. | Jangan menyamakan kotak lokal dengan pengiriman ke penyedia eksternal. |
| R2, age, rclone | Upload terenkripsi dilaporkan berhasil. Timer aktif dengan jadwal 02.00 WITA. | Rotasi akses R2, escrow offline kunci privat, uji unduh, dekripsi, restore, retensi dan pemantauan berkala. |
| Uptime Kuma | Container lokal sehat. | Uji notifikasi dan penanggung jawab. Status container tidak mengukur uptime layanan publik. |
| GitHub | main dan referensi lokal origin/main pada 97c01fa. Workflow lokal menggunakan kk_ci. | Tinjau perubahan termasuk berkas baru dan rahasia, persetujuan commit/push serta bukti Actions. |
| Google Maps | Tautan peta dan iframe berbasis kueri bila tersedia, tanpa API key pada komponen. | Tinjau pemuatan pihak ketiga, presisi lokasi dan privasi koordinat dalam query GET. |

Lihat [runbook](deployment.md) dan [risiko](Known_Issues.md). Tidak ada kredensial yang diperlukan untuk membaca laporan.
