# Keputusan Elephant yang tetap diperlukan

**26 Desember 2026.** Arsip evaluasi. Gunakan [indeks konsolidasi](../../Handoff_Agen_Penulis_Laporan.md) untuk status implementasi dan keputusan terkini.

**17 Desember 2026 WITA.** E-01, E-02, E-03 tetap APPROVED tanpa revisi; E-06A kini APPROVED untuk baseline UI interim. Lihat [amendemen Elephant](../../Elephant_Amendment_E06A_Interim_UI_UX.md), [register aktif](../../Elephant_Decisions_Required.md), dan [audit pending](../review/Elephant_Decisions_Pending.md). Pekerjaan fitur dapat berlanjut tanpa signoff visual final.

| ID | Keputusan yang dibutuhkan | Batas saat ini |
|---|---|---|
| **E-04** | Dasar hukum, notice/consent, akses, retensi KTP/SK dan log, penghapusan termasuk siklus backup, serta privacy gate publik. | Hanya data sintetis. Tidak memproses identitas asli atau go-live. |
| **E-05** | **CLOSED by Elephant, 18 Desember 2026.** Browser/manual, four radii, Haversine, nearest-first, alternate event location and denied-permission fallback. | Local implementation and regression passed; final visual/UAT remains E-06. |
| **E-06 remaining** | Final redesign/visual signoff, browser targets, dataset/metode/penerimaan NFR, post-redesign visual regression, usability dan human UAT final. | E-06A telah mengesahkan Figma/current UI sebagai baseline interim; gate akhir ini tidak memblokir fitur. |
| **E-07** | Owner/startup Windows–WSL–Docker, remote/reviewer/branch/CI, strategi konsistensi backup serta RPO/RTO/R2, monitoring dan release governance. | Backup lokal dapat inkonsisten saat write; tidak ada commit/push atau deploy. |

Kredensial Cloudflare, R2 dan Resend production tetap dependensi konfigurasi setelah keputusan operasional terkait. Tidak ada permintaan izin terpisah untuk detail Laravel minor yang sudah ditangani pada remediation. Baris E-07 tentang backup inkonsisten menggambarkan kondisi sebelum quiescence/locking; pemulihan sintetis lokal kini lulus, sedangkan kebijakan produksi tetap terbuka.
