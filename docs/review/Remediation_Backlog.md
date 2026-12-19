# Remediation Backlog — untuk keputusan setelah audit

**Historical backlog:** E-05 GEO was approved and locally implemented after this audit; prior GEO BLOCKED language below is retained only as the 17 December planning state. See root `Feature_Completion_Report.md` for current evidence.

**Post-audit E-06A note, 17 Desember 2026:** Interim Figma/current UI is approved. Any final visual signoff dependency below now applies only to redesign and final usability/human UAT, not feature fixes or synthetic functional UAT. See root `Elephant_Amendment_E06A_Interim_UI_UX.md`.

Audit tidak mengubah source. Prioritas mengikuti dampak terhadap kontrak dan UAT; seluruh pekerjaan berikut adalah rekomendasi, belum dilaksanakan. Role resmi dan dependensi dicatat agar satu blocker tidak menahan pekerjaan independen.

| Prioritas | Role utama | Pekerjaan / temuan | Dependensi | Persetujuan Elephant |
|---|---|---|---|---|
| P0 | Backend & Database Developer | RV-01: pastikan file KTP/SK benar-benar ada saat submit/approve/restore; regresi storage hilang | E-02/E-03 sudah approved; gunakan sintetis | Tidak untuk koreksi teknis; E-04 untuk penghapusan |
| P0 | Backend & Database Developer | RV-02: perbaiki deteksi perubahan partial PATCH dan regresi verified/nonprotected | E-02 sudah approved | Tidak |
| P0 | Backend & Database Developer | RV-16: validasi host HTTPS Google Maps pada profil/submit dan tambah test domain lain | ADR-01/E-02 approved | Tidak |
| P0 | Frontend Developer + UI/UX Designer | RV-03: perbaiki CTA `bg-brand-800` tak terdefinisi, uji kontras desktop/mobile | independen dari desain final | Tidak untuk bug; E-06 untuk final visual |
| P1 | DevOps & QA Engineer | RV-06: perluas Pest/Playwright untuk missing evidence, partial PATCH, auth→verifikasi→publikasi, denial, P1 ICS/share/count | setelah RV-01/02 fix; sintetis | Tidak |
| P1 | Backend & Database Developer + DevOps & QA Engineer | RV-09: jaga kategori aktif saat attach di transaksi dan uji race | E-01/E-02 approved | Tidak |
| P1 | Backend & Database Developer + DevOps & QA Engineer | RV-04: sanitasi/kurangi alasan pada log, kontrol akses stderr | retensi log final E-04 | Perubahan teknis tidak; retensi E-04 ya |
| P2 | Project Manager & System Analyst | RV-07: catat proposal lama sebagai satu-satunya versi tersedia dan jaga rujukan NFR sesuai ADR-06 | klarifikasi Elephant sudah diterima | Tidak; E-06 tetap memerlukan keputusan metode |
| P1 | DevOps & QA Engineer | RV-08: ulang `composer audit` saat Packagist reachable; triage advisory | akses network | Tidak untuk pemeriksaan; update paket review |
| P1 | DevOps & QA Engineer + Backend & Database Developer | RV-05: uji backup media nonempty dan write serentak, desain snapshot konsisten | E-07/E-04 untuk retensi dan operasi | Ya untuk strategi produksi |
| P1 | Project Manager & System Analyst + DevOps & QA Engineer | jalankan human UAT sintetis dan dokumentasi signoff | RV-01–03, E-06 untuk final | Ya untuk penerimaan |
| P2 | UI/UX Designer + Project Manager & System Analyst | RV-10: tinjau copy “di sekitar Anda” sesuai ruang lingkup saat ini | E-05 untuk janji GEO | Ya jika mengubah kontrak GEO |
| P2 | DevOps & QA Engineer | RV-11: uji startup otomatis dan pemulihan host | E-07 owner/kebijakan | Ya |
| Gate | Project Manager & System Analyst | RV-12–15: putuskan E-04 privacy, E-05 GEO, E-06 desain/NFR, E-07 governance | Elephant | Ya |

## Pembagian lima role

1. **Project Manager & System Analyst:** catat provenans proposal lama, tangani E-04–07, acceptance matrix, keputusan konflik, human UAT/signoff; tidak mengubah status keputusan selama audit.
2. **UI/UX Designer:** perbaiki keterbacaan dan copy provisional, siapkan Figma/states/keyboard/contrast untuk E-06; GEO hanya eksplorasi sampai E-05.
3. **Frontend Developer:** perbaiki kelas warna, uji halaman dan formulir sebenarnya pada desktop/mobile, tambah visual/keyboard regression.
4. **Backend & Database Developer:** benahi RV-01/02/09, pastikan transisi/backend default deny dan invariant media, bantu log/backup consistency.
5. **DevOps & QA Engineer:** perluas test, advisory, backup/restore, CI/monitoring/startup setelah E-07, catat hasil aktual.

Urutan yang disarankan: RV-01/02/03/16 → regresi sintetis → human UAT lokal → keputusan E-04/E-06/E-07 → rehearsal release. E-05 dapat dikerjakan terpisah setelah prioritasnya disetujui. Tidak ada instruksi commit, push, atau deployment dalam backlog ini.
