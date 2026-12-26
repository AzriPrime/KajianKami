# Contract reconciliation — approved E-01/E-02/E-03

## Perbedaan antara kontrak dan implementasi per 26 Desember 2026

| Acuan | Implementasi teramati | Keputusan lanjutan |
|---|---|---|
| [E-05](Elephant_Decision_E05_GEO_2026-12-18.md) | UI hanya meminta lokasi perangkat. Koordinat GET tetap berpasangan dan radius tersedia. Pengajuan verifikasi kini membutuhkan dua bukti dan Google Maps tanpa mewajibkan titik. | Selaraskan persyaratan dengan Elephant. Jangan menyatakan ekstraksi otomatis koordinat dari tautan. |
| [E-06A](Elephant_Amendment_E06A_Interim_UI_UX.md) | Earthen Luxe dan revisi Serambi dibuat langsung di Blade. | Simpan Figma sebagai acuan awal. Minta evaluasi manusia atas kandidat terbaru sebelum promosi. |
| Infrastruktur awal dan E-07 | Docker Desktop tercatat dalam keputusan awal. Kiri dipakai sekarang untuk layanan utama dan staging. Git main memiliki baseline lokal. | Catat implementasi aktual tanpa mengubah keputusan terkunci. Pastikan pemilik operasi, proses review, startup dan strategi pemulihan. |
| E-04 | Ada bukti deployment teknis sebelum penutupan formal persetujuan data asli. | Akses publik dan kewenangan mengumpulkan dokumen harus dievaluasi terpisah. |

[Daftar keputusan yang diperlukan](Elephant_Decisions_Required.md) · [Temuan](Known_Issues.md)

## Rekonsiliasi historis

Elephant approved `Elephant_Final_Contract_E01_E02_E03.md` v1.0 on 14 Desember 2026. That byte-identical root file supersedes conflicting draft details in the Wave 0 package. The updated documents below reproduce its approved sections or map them without changing their meaning.

| Contract | Final location | Reconciliation result |
|---|---|---|
| Five-table domain schema | `KajianKami_EGM_Wave0/docs/architecture/ERD.dbml` and `Data_Dictionary.md` | Same fields, types, nullability, defaults, FK RESTRICT, uniqueness, indexes and CHECK intent. DBML notes express SQL CHECKs and lower(name) index; migration enforces them. UTC `timestamptz` storage, WITA input/display. |
| RBAC and state changes | `RBAC_Matrix.md`, `State_Transition_Matrix.md` | E-02 text copied exactly into both final documents. Policies, default deny, foreign tenant 404 and wrong-role 403 are normative. |
| Routes/forms/media/auth | `Route_Form_Contract.md` | E-03 text copied exactly. Fortify auth, exact named business routes, fields, pagination, delivery and upload rules are normative. |
| Module mapping | `Feature_Contracts.md` | Summarizes AUTH, ORG, VER, EVENT, DIRECTORY, SUPER ADMIN and MEDIA against the final contract. |
| Product/operations | `Decision_Register.md`, PRD, Architecture, Runbook | Locked decisions retained; O-02/E-05 and O-03 closed. E-04 privacy, E-06 final visual/NFR and E-07 remote/ownership remain separate. |

The prior draft had `timestamp` versus `timestamptz`, missing organizer administrative fields/contact flag, incomplete audit metadata, and ambiguous status/HTTP behaviors. The approved final contract resolves these. No payment, NIK, separate audit table, React/Inertia/Livewire, Redis, or additional domain table is introduced. Laravel technical sessions/password reset/migrations are allowed. The migration passed on an isolated PostgreSQL database and then ran on the empty root database after a zero-table check.

**E-05 additive reconciliation, 18 Desember 2026:** `Elephant_Decision_E05_GEO_2026-12-18.md` closes the earlier OPEN GEO decision. Two paired event coordinate columns were added to the existing events table; ERD, Data Dictionary, Route/Form and Feature Contracts reflect them. All 44 named routes in the current Route/Form Contract matched Laravel `route:list` by name, method and URI; no duplicate route names. PostgreSQL retains five domain plus three technical tables. The historical E-01–E-03 approval file remains byte-identical to Elephant's original authorization and describes E-05 as open **at that time**.
