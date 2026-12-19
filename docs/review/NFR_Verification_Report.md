# NFR Verification Report

**Post-audit update, 18 Desember 2026:** The empty-directory baseline below was supplemented with an isolated populated probe (60 organizers, 1,200 events, 180/180 HTTP 200, maximum 362 ms on loopback). See `docs/performance/NFR04_Populated_Probe_2026-12-18.md`. It remains exploratory; E-06 method and acceptance are still open.

17 Desember 2026 WITA. ADR-06 menetapkan proposal KajianKami sebagai sumber utama target NFR. Sumber yang tersedia ialah proposal lama `C:\Users\LENOVO LOQ\Downloads\Proposal_UTS_LSV_PengajianOS_BAB_I-V_Lengkap.docx` (isi berjudul KajianKami; modifikasi 5 November 2026), bagian *Analisis Kebutuhan Nonfungsional*, paragraf ekstraksi 312–345. Elephant mengklarifikasi bahwa dokumen ini versi lama dan **tidak ada versi proposal lebih baru**. NFR-01–10 cocok dengan ringkasan `KajianKami_EGM_Wave0/docs/planning/PRD.md:24-25`; targetnya dapat dipakai menurut ADR-06 tanpa menganggap usulan arsitektur lama tetap berlaku. E-06 masih OPEN. Pengujian lokal pada direktori kosong tidak menjadi bukti penerimaan performance.

| Dimensi | Target dari proposal lama yang tersedia | Metode/tool dan hasil aktual | Status / batas |
|---|---|---|---|
| Performance (NFR-04) | usulan awal halaman daftar hasil ≤3 detik untuk 20 pengguna serentak di jaringan stabil; bukan SLA | Node `Promise.all` 20 GET `/kajian?q=sintetis`: 20/20 HTTP 200; maksimum 312 ms, wall 356 ms | PARTIAL; satu run, DB kosong, tanpa p95/data/alat ukur disetujui E-06 |
| Security (NFR-01/10) | HTTPS publik, sesi aman, pembatasan login, validasi, RBAC/ownership; kontak publik hanya jika ditetapkan | source Fortify/Policy/FormRequest, Pest 18/18, `/storage/secret.txt` 404 | PARTIAL; HTTPS publik belum ada, RV-01/04, advisory PHP blocked |
| Reliability (NFR-02/08) | DB/file bertahan setelah restart container; status/FK tanpa jadwal yatim/duplikat | migration up/down/up isolasi; 5 domain + 3 teknis, 79 constraint, 21 indeks, 3 trigger; backup restore delapan tabel | PARTIAL; restart container audit/media payload dan concurrent write belum diuji |
| Availability (NFR-05) | dapat digunakan selama demo; restart/recovery terdokumentasi | Compose audit web/app/db up, DB healthy, `/up` 200; pemulihan manual root tercatat `Deployment_Runbook.md` | PARTIAL; sesi demo penuh, reboot otomatis, failure injection belum diuji |
| Usability (NFR-03) | navigasi Indonesia, responsif, pengunjung tanpa akun | desktop/390px screenshot; 4 Playwright pass; CTA kontras gagal RV-03 | FAIL pada keterbacaan CTA; human UAT belum ada |
| Compatibility (NFR-09) | Compose dapat dipindah ke host Linux kompatibel | WSL2 Ubuntu-24.04 systemd running, Docker Compose audit build/start/restore | PARTIAL; portabilitas host Linux lain belum diuji |
| Maintainability (NFR-06) | repository Git, env, log kesalahan, panduan instalasi | root README/runbook, `.env.example`, 63 PHP files syntax OK, test suite; repo lokal belum commit | PARTIAL; remote CI/reviewer E-07 belum ada |
| Recoverability (NFR-07) | pencadangan DB terjadwal dan minimal satu uji restore | age encrypted local DB/media backup, rclone local, checksum, isolated pg_restore exit 0 | PARTIAL; timer produksi/R2/retensi/restore media nonempty belum diuji |

Tidak ada keputusan angka baru. Dataset, metrik, profil jaringan, browser target, dan prosedur signoff menunggu E-06. NFR produksi tetap `BLOCKED` hingga metode penerimaan disetujui dan gate E-04/E-07 diselesaikan. Proposal lama juga menyebut VM VirtualBox; Decision Register yang lebih baru mengunci Docker Desktop/WSL2, sehingga ini tidak dinilai drift implementasi.
