# Findings Register — audit independen KajianKami

**Historical audit snapshot:** E-05/GEO findings below were closed locally after Elephant's 18 Desember 2026 decision. See root `Feature_Completion_Report.md`; original findings remain as audit evidence.

**Post-audit status note, 17 Desember 2026:** RV-14 was `BLOCKED` at audit time. E-06A later approved the interim Figma/current-UI baseline, making the current finding `PARTIAL`; final redesign, NFR acceptance, and final usability/human UAT remain open. See `docs/remediation/Findings_Resolution_Matrix.md`.

17 Desember 2026 WITA. Status menunjukkan hasil audit, bukan status keputusan Elephant. `FAIL` berbasis inspeksi source dan/atau bukti visual; kasus yang belum direproduksi lewat HTTP ditandai eksplisit. Hanya data sintetis dipakai. Kontrak utama: [`Elephant_Final_Contract_E01_E02_E03.md`](../../Elephant_Final_Contract_E01_E02_E03.md). Role: PM = Project Manager & System Analyst; UX = UI/UX Designer; FE = Frontend Developer; BE = Backend & Database Developer; QA = DevOps & QA Engineer.

| ID | Kategori | Severity | Status | Role | Persetujuan Elephant? |
|---|---|---|---|---|---|
| RV-01 | Verifikasi / integritas media | HIGH | FAIL | BE | Tidak untuk koreksi sesuai E-02/E-03; E-04 untuk kebijakan retensi |
| RV-02 | Transisi verifikasi | HIGH | FAIL | BE | Tidak; aturan E-02 sudah jelas |
| RV-03 | UI / aksesibilitas | MEDIUM | FAIL | FE, UX | Tidak untuk perbaikan keterbacaan; E-06 untuk desain final |
| RV-04 | Log / privasi | MEDIUM | PARTIAL | BE, QA | E-04 untuk retensi dan akses log; sanitasi teknis tidak |
| RV-05 | Backup / konsistensi | MEDIUM | PARTIAL | QA, BE | Ya untuk strategi produksi E-07/E-04 |
| RV-06 | Cakupan test dan UAT | MEDIUM | PARTIAL | QA, PM | UAT/signoff Elephant; test tambahan tidak |
| RV-07 | Provenans sumber NFR | INFORMATIONAL | PASS | PM, QA | Tidak; E-06 tetap untuk metode/signoff |
| RV-08 | Advisory dependensi PHP | MEDIUM | BLOCKED | QA | Tidak untuk menjalankan ulang; perubahan versi perlu tinjauan |
| RV-09 | Race kategori aktif | MEDIUM | PARTIAL | BE, QA | Tidak untuk menjamin invariant E-01 |
| RV-10 | Copy pencarian terdekat | LOW | PARTIAL | UX, PM | Ya bila mengubah janji fitur E-05 |
| RV-11 | Startup otomatis | LOW | BLOCKED | QA | Ya, E-07 |
| RV-12 | Privasi dokumen identitas | INFORMATIONAL | BLOCKED | PM, QA | Ya, E-04 |
| RV-13 | Kajian terdekat | INFORMATIONAL | BLOCKED | PM, UX, BE | Ya, E-05 |
| RV-14 | Desain dan penerimaan NFR | INFORMATIONAL | BLOCKED | PM, UX, QA | Ya, E-06 |
| RV-15 | Governance rilis | INFORMATIONAL | BLOCKED | PM, QA | Ya, E-07 |
| RV-16 | Validasi lokasi | MEDIUM | FAIL | BE, QA | Tidak; ADR-01 dan E-02 sudah jelas |

## Bukti dan tindakan per temuan

### RV-01 — path bukti dianggap cukup untuk approval

- **Kontrak:** E-02 `pending -> verified` memerlukan bukti lengkap dan review manual; E-03 mewajibkan delivery privat dan koordinasi DB/file (`Elephant_Final_Contract_E01_E02_E03.md:108-120,198-206`).
- **Lokasi:** `app/Http/Controllers/VerificationController.php:43-49`; `app/Http/Controllers/SuperAdmin/OrganizerReviewController.php:68-78`; pembanding `VerificationController.php:77-86` yang memeriksa `Storage::exists` saat download.
- **Harapan:** submit dan approval hanya dapat memakai dokumen yang benar-benar tersedia dan dapat direview.
- **Aktual/bukti:** kondisi `complete` hanya memeriksa string `ktp_path`/`sk_takmir_path`; file yang hilang tetap dapat memenuhi syarat transisi. Factory `database/factories/OrganizerFactory.php` dapat mengisi path sintetis. Ini dibuktikan secara statis; simulasi file hilang pada endpoint belum dilakukan.
- **Dampak:** status verified dapat disahkan tanpa bukti yang dapat dibuka; detail dokumen lalu 404.
- **Rekomendasi:** cek keberadaan file privat di titik submit dan approve/restore, tangani kegagalan storage secara transaksional, tambah regresi file hilang. Jangan menghapus dokumen identitas sebelum E-04.

### RV-02 — PATCH valid dapat membatalkan approval tanpa perubahan field terlindungi

- **Kontrak:** E-02 hanya perubahan nama/jenis/alamat/wilayah/koordinat/maps/KTP/SK membatalkan persetujuan (`Elephant_Final_Contract_E01_E02_E03.md:108-120`).
- **Lokasi:** `app/Http/Controllers/OrganizerController.php:65-84`; `app/Http/Requests/UpdateOrganizerRequest.php:17-23` dan `StoreOrganizerRequest.php:27-34` menjadikan beberapa field opsional.
- **Harapan:** field opsional yang tidak dikirim pada PATCH tidak dihitung berubah.
- **Aktual/bukti:** loop membandingkan nilai tersimpan dengan `($input[$key] ?? '')`, lalu `forceFill($input)` tidak mengubah field yang absen. Misalnya `district` tersimpan nonkosong, PATCH dengan field wajib saja dan tanpa `district` membuat `$changed=true` walau `district` tetap sama. Inspeksi source memastikan cabang ini; belum ada regresi HTTP khusus.
- **Dampak:** verified turun ke pending, konten publik tersembunyi dan perlu review ulang tanpa perubahan identitas.
- **Rekomendasi:** bandingkan hanya field tervalidasi yang hadir dan normalisasi tipe sebelum perbandingan; tambah test partial PATCH dan perubahan nonterlindungi.

### RV-03 — CTA utama tidak terbaca

- **Kontrak:** E-03 halaman publik dapat dipakai; handoff `KajianKami_EGM_Wave0/docs/design/Figma_Handoff.md:4-16` meminta keterbacaan/fokus.
- **Lokasi:** `resources/views/public/home.blade.php:2`; `resources/css/app.css:6-12`.
- **Harapan:** tombol primer memiliki latar kontras terhadap teks putih.
- **Aktual/bukti:** kelas `bg-brand-800` dipakai tetapi token `--color-brand-800` tidak didefinisikan; computed style Chromium CTA adalah background `rgba(0, 0, 0, 0)` dan teks `rgb(255, 255, 255)`. Screenshot desktop dan 390px memperlihatkan teks putih nyaris hilang: [`public-home-desktop.png`](public-home-desktop.png), [`public-home-mobile.png`](public-home-mobile.png). Playwright yang ada tidak menguji kontras.
- **Dampak:** jalur utama ke direktori kajian sulit ditemukan.
- **Rekomendasi:** gunakan token yang ada atau definisikan token yang sah, uji computed style dan kontras pada kedua viewport.

### RV-04 — alasan bebas disalin ke log aplikasi

- **Kontrak:** E-01/E-03 meminta log terstruktur terlindungi tanpa payload sensitif (`Elephant_Final_Contract_E01_E02_E03.md:101-103,198-206`).
- **Lokasi:** `app/Http/Controllers/SuperAdmin/OrganizerReviewController.php:99-105`; `app/Http/Controllers/SuperAdmin/UserStatusController.php:37-45`.
- **Harapan:** log tidak memuat nomor identitas atau isi dokumen yang mungkin diketik pada `reason`.
- **Aktual/bukti:** nilai `reason` bebas (hingga 2000 karakter) dikirim mentah ke `Log::info`. Output Pest memperlihatkan alasan sintetis pada stderr; tidak ditemukan kebocoran dokumen asli. Risiko bergantung pada input operator.
- **Dampak:** PII dapat tersebar ke log, backup log, dan sistem observabilitas.
- **Rekomendasi:** batasi/sanitasi alasan pada log, tentukan akses/retensi log melalui E-04, uji tidak ada identitas dalam keluaran log.

### RV-05 — snapshot DB dan media tidak konsisten saat ada write

- **Kontrak:** DEC-06 backup DB/media, NFR recoverability; `ops/backup.sh:23-28` sendiri menyatakan snapshot sekuensial.
- **Lokasi:** `ops/backup.sh:23-38`.
- **Harapan:** restore produksi mengacu pada pasangan DB dan media yang konsisten.
- **Aktual/bukti:** audit age → rclone lokal → checksum → restore proyek baru lulus, delapan tabel pulih; tetapi `pg_dump` selesai sebelum `tar` media, tanpa penguncian/snapshot bersama. Media audit kosong, sehingga pemulihan konten media belum terbukti.
- **Dampak:** referensi file dapat yatim/hilang setelah restore dari backup di tengah upload.
- **Rekomendasi:** putuskan strategi konsistensi dan retensi produksi, jalankan rehearsal dengan upload sintetis bersamaan, validasi remote restore.

### RV-06 — otomatisasi belum membuktikan acceptance end-to-end

- **Kontrak:** E-03 form/route lengkap, `KajianKami_EGM_Wave0/docs/testing/Test_Plan.md`, `UAT_Checklist.md:3-20`.
- **Lokasi:** `tests/Feature/*.php`, `tests/e2e/foundation.spec.js:3-43`, `UAT_Checklist.md:8-18`.
- **Harapan:** kriteria normal, invalid, unauthorized, edge dan workflow manusia diverifikasi sebelum UAT final.
- **Aktual/bukti:** Pest 18/18 (165 assertions), Playwright 4/4 lulus; browser hanya mencakup publik kosong dan preview UI. UAT-01–08 belum diuji manusia, dan tidak ada browser journey auth→verifikasi→publikasi atau bukti file hilang/partial PATCH. Ini gap coverage, bukan kegagalan test yang sudah ada.
- **Dampak:** regresi integrasi dan usability dapat lolos meski CI hijau.
- **Rekomendasi:** perluas skenario browser sintetis dan matriks regresi, lalu human UAT setelah RV-01–03 ditangani.

### RV-07 — sumber proposal lama telah diklarifikasi Elephant

- **Kontrak:** ADR-06 di `Decision_Register.md:23-24`; proposal adalah sumber utama NFR menurut mandat audit.
- **Lokasi:** `KajianKami_EGM_Wave0/docs/planning/PRD.md:24-25`; proposal lama `C:\Users\LENOVO LOQ\Downloads\Proposal_UTS_LSV_PengajianOS_BAB_I-V_Lengkap.docx`, bagian *Analisis Kebutuhan Nonfungsional*, paragraf hasil ekstraksi 312–345 (judul isi “KAJIANKAMI”, file dimodifikasi 5 November 2026).
- **Harapan:** target NFR-01–10 memakai sumber proposal yang tersedia sesuai ADR-06, tanpa menganggapnya rancangan produk/arsitektur terkini.
- **Aktual/bukti:** dokumen lama ditemukan di Downloads. Elephant mengklarifikasi bahwa PengajianOS adalah versi lama dan **tidak ada versi proposal yang lebih baru**. NFR-01–10 cocok dengan ringkasan PRD, termasuk ≤3 detik/20 pengguna. Keputusan arsitektur lebih baru tetap mengungguli usulan lama yang bertentangan.
- **Dampak:** tidak ada blocker pencarian versi proposal; metode ukur dan penerimaan NFR masih E-06.
- **Rekomendasi:** pertahankan rujukan versi lama dan catat klarifikasi ini; jangan meminta proposal baru sebagai prasyarat. Tetapkan metode/dataset/signoff melalui E-06.

### RV-08 — advisory PHP belum dapat diverifikasi

- **Kontrak:** NFR-01 keamanan dan release gate.
- **Lokasi:** `composer.lock`; percobaan `composer audit --locked --no-interaction` dalam app audit.
- **Harapan:** advisory paket locked terperiksa dari sumber mutakhir.
- **Aktual/bukti:** exit 1: koneksi `repo.packagist.org` port 443 timeout; cache lokal mungkin usang. `npm audit --omit=dev` exit 0, 0 vulnerabilities, hanya scope npm production.
- **Dampak:** status kerentanan dependensi PHP tidak diketahui.
- **Rekomendasi:** ulangi audit ketika jaringan advisory tersedia; tinjau hasil dan perubahan versi terkontrol.

### RV-09 — kategori dapat dinonaktifkan antara cek dan attach

- **Kontrak:** `Feature_Contracts.md` EVENT: kategori tidak aktif tidak boleh baru ditautkan; E-02 mensyaratkan state change dengan proteksi concurrency.
- **Lokasi:** `app/Support/EventInput.php:28-37`; `app/Http/Controllers/EventController.php:43-64,93-109`; `app/Http/Controllers/SuperAdmin/CategoryController.php` update.
- **Harapan:** kategori tetap aktif pada saat pivot baru ditulis.
- **Aktual/bukti:** create memeriksa status sebelum transaksi; update di transaksi namun tidak mengunci baris kategori. Concurrent admin deactivate dapat melewati cek sebelum `sync`. Race belum direproduksi; invariant tidak dijaga DB.
- **Dampak:** kategori baru dapat terpasang setelah dinonaktifkan pada interleaving tertentu.
- **Rekomendasi:** serialisasikan pemeriksaan/attach dengan lock kategori atau mekanisme setara; regresi concurrency.

### RV-10 — copy menyiratkan pencarian terdekat

- **Kontrak:** E-05 GEO tetap OPEN (`Elephant_Final_Contract_E01_E02_E03.md:214`).
- **Lokasi:** `resources/views/public/home.blade.php:2`.
- **Harapan:** teks publik sesuai kemampuan direktori yang saat ini berbasis filter kota, tanpa klaim lokasi pengguna.
- **Aktual/bukti:** judul “di sekitar Anda” pada halaman yang belum meminta lokasi/mengurutkan jarak. Ini potensi salah persepsi, bukan implementasi GEO tersembunyi.
- **Dampak:** ekspektasi pengguna melampaui fitur saat ini.
- **Rekomendasi:** tinjau copy sementara bersama UX/PM; keputusan fitur terdekat tetap E-05.

### RV-11 — restart policy belum ditentukan

- **Kontrak:** E-07 operational governance; `Deployment_Runbook.md:18-20` menyatakan automatic startup belum diuji.
- **Lokasi:** `compose.yaml:1-54` tanpa `restart:`; contoh systemd hanya untuk backup.
- **Harapan:** pemilik dan kebijakan start ulang disetujui sebelum operasional berkelanjutan.
- **Aktual/bukti:** pemulihan manual pernah berhasil; otomatisasi setelah reboot belum diuji.
- **Dampak:** layanan bisa tetap mati setelah reboot/daemon restart.
- **Rekomendasi:** Elephant tetapkan owner dan kebijakan E-07, kemudian implementasi dan uji reboot.

### RV-12–RV-15 — blocker keputusan yang sah

- **RV-12 E-04:** `Elephant_Decisions_Required.md:7` dan final contract `:214`; real KTP/SK, notice, retensi, penghapusan dan go-live harus menunggu keputusan. **Harapan:** privacy gate tertutup sebelum data asli/publikasi. **Aktual:** open; synthetic/private checks saja. **Dampak:** production blocked. **Rekomendasi:** opsi pada `Elephant_Decisions_Pending.md`.
- **RV-13 E-05:** `Elephant_Decisions_Required.md:8`; `PublicDirectoryController.php:61-103` hanya filter biasa. **Harapan:** fitur terdekat jika diprioritaskan dan kriterianya disahkan. **Aktual:** open dan tidak diimplementasi. **Dampak:** GEO tidak dapat diterima. **Rekomendasi:** keputusan prioritas/sumber lokasi/radius/fallback.
- **RV-14 E-06:** `Elephant_Decisions_Required.md:9`; `resources/css/app.css:1-25`; `tests/e2e/foundation.spec.js`. **Harapan:** Figma dan metode NFR final. **Aktual:** UI provisional; probe 20 request direktori kosong maksimum 312 ms, bukan acceptance. **Dampak:** desain/NFR belum signoff. **Rekomendasi:** setujui artefak dan metode E-06.
- **RV-15 E-07:** `Elephant_Decisions_Required.md:10`; `.github/workflows/wave0-foundation.yml:1-41`; `compose.yaml`. **Harapan:** remote/reviewer/CI/owner/monitoring dan release governance. **Aktual:** repo tanpa commit, workflow belum dijalankan remote, R2/tunnel/email produksi belum dikonfigurasi. **Dampak:** rilis publik blocked. **Rekomendasi:** keputusan E-07 sebelum integrasi dan handoff.

### RV-16 — URL lokasi bukan dibatasi ke Google Maps

- **Kontrak:** ADR-01 dalam `Decision_Register.md:18-19` menetapkan lokasi masjid ditandai di Google Maps; E-02 mensyaratkan maps URL saat submit; E-03 `google_maps_url` untuk profil dan verifikasi (`Elephant_Final_Contract_E01_E02_E03.md:108-120,189-198`).
- **Lokasi:** `app/Http/Requests/StoreOrganizerRequest.php:35`, `SubmitVerificationRequest.php:24`, `VerificationController.php:44-48`, `resources/views/public/mosques/show.blade.php:6`.
- **Harapan:** tautan yang dipakai sebagai bukti lokasi dan ditampilkan sebagai “Lihat peta” mengarah ke host Google Maps yang disetujui.
- **Aktual/bukti:** validasi `url` menerima URL web umum; submit hanya memeriksa nilai tidak kosong, lalu view publik menautkannya. Inspeksi statis; URL domain lain belum diuji melalui endpoint.
- **Dampak:** lokasi dapat disahkan dengan tautan yang tidak menunjukkan Google Maps, dan pengunjung dapat diarahkan ke situs lain.
- **Rekomendasi:** validasi host HTTPS Google Maps yang diizinkan, normalisasi format tautan, uji domain lain dan redirect; jangan memperluas ke provider baru tanpa keputusan Elephant.
