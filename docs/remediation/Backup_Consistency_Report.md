# Backup dan konsistensi DB/media

**17 Desember 2026 WITA.** Hanya proyek Compose dan media **sintetis** digunakan. Tidak ada R2 atau dokumen identitas asli. Skrip eksekusi: `run-backup-rehearsal.sh`, `check-restored-media.sh`, `reproduce-backup-race.sh`; backup produksi dasar berada di `ops/backup.sh` dan `ops/restore-isolated.sh`.

## Rehearsal tanpa race

Sumber `kajiankami_audit_20261217` berisi logo, poster, KTP dan SK sintetis hasil browser journey. `pg_dump -Fc` dan `tar` media dikemas dengan SHA-256, dienkripsi memakai `age`, disalin oleh `rclone` ke path lokal `/tmp/kajiankami-remediation-remote`, dan dipulihkan ke proyek baru `kajiankami_remediation_restore_20261217`. Output: `database.dump: OK`, `media.tar: OK`; database memiliki **8 tabel**; **12 referensi media** dari keempat jenis menunjuk file yang ada. Skrip restore menolak volume proyek yang sudah ada. Kunci age berada di `/tmp` WSL, tidak di repository.

Validasi pertama sempat berhenti karena checker mencari logo/poster pada root media yang salah dan `docker compose exec` membaca stdin loop. Setelah checker memakai root disk yang benar dan stdin `/dev/null`, seluruh 12 referensi lulus. Ini koreksi alat uji; backup/restore tidak diulang atau diubah.

## Race yang direproduksi

Data snapshot sintetis dipulihkan lagi ke proyek `kajiankami_remediation_race_20261217`. Skrip menjalankan urutan yang sama dengan backup nyata: dump DB, hapus **satu logo sintetis** di antara langkah, lalu tar media. DB snapshot masih menyimpan referensi logo, sedangkan media snapshot tidak memuat file tersebut. Output: `Race reproduced: DB snapshot retains logo reference, media snapshot omits file`. Penghapusan hanya terjadi pada proyek race terisolasi; source audit, root, dan restore kontrol tetap utuh.

## Penilaian dan rekomendasi

RV-05 tetap **PARTIAL**. Backup sekuensial lulus saat tidak ada perubahan, tetapi tidak menjamin pasangan DB/file konsisten saat upload, penggantian, atau penghapusan media. Untuk produksi, Elephant perlu memilih strategi yang menjaga write boundary bersama, misalnya jeda write terkontrol selama snapshot atau desain media immutable dengan manifest/penanda commit yang divalidasi saat restore. Nilai RPO/RTO, jadwal, enkripsi/kunci, retensi, masa hapus backup, lokasi R2, dan owner operasi membutuhkan E-04/E-07. Rekomendasi ini belum menjadi keputusan atau implementasi produksi.

## Tindak lanjut teknis — 18 Desember 2026 WITA

`ops/backup.sh` sekarang menjeda `web` dan `app` sebelum `pg_dump` dan `tar` media, lalu menghidupkan keduanya sebelum enkripsi/unggah. Trap juga mencoba menghidupkan kembali layanan bila proses gagal. Proyek Compose audit sintetis adalah satu-satunya sumber rehearsal; tidak ada reset volume. `run-consistent-backup-rehearsal.sh` membuat kunci/arsip/tujuan rclone **lokal** baru dan memulihkan arsip ke proyek restore baru. Hasil aktual: perintah exit 0, SHA-256 database/media OK, **8 tabel**, **24/24 referensi media** empat jenis ada, dan sumber `/up` kembali sukses. Ini menghilangkan race antar-write aplikasi HTTP selama capture pada topologi Compose sekarang. Race awal tetap merupakan bukti kegagalan urutan lama/bypass jeda.

Batas: operator harus menjeda penulis CLI/eksternal lain; rehearsal tidak menguji kegagalan restart yang diinduksi, R2, timer, retensi, RPO/RTO, atau kebijakan privasi. Jeda web/app menyebabkan downtime singkat saat snapshot. RV-05 tetap **PARTIAL untuk produksi** sampai E-04/E-07 memilih dan menguji operasi akhirnya.
