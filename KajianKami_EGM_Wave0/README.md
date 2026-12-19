# KajianKami — Wave 0 / Implementation Foundation
Tanggal baseline: 14 Desember 2026. Otoritas: Elephant (PM & System Analyst).
Status: paket handoff DRAFT FOR ELEPHANT REVIEW; keputusan terdahulu tetap berlaku. Tidak ada kode aplikasi atau repository Git yang diubah.

## Urutan baca
1. [AGENTS.md](AGENTS.md) — instruksi seluruh agent.
2. [Decision Register](docs/decisions/Decision_Register.md) — keputusan dan blocker.
3. [PRD](docs/planning/PRD.md) — scope, FR dan NFR.
4. [Architecture](docs/architecture/Architecture.md), [ERD draft](docs/architecture/ERD.dbml), [Data Dictionary](docs/architecture/Data_Dictionary.md), [RBAC](docs/architecture/RBAC_Matrix.md).
5. [Feature Contracts](docs/contracts/Feature_Contracts.md), [Route/Form](docs/contracts/Route_Form_Contract.md), [Design Handoff](docs/design/Figma_Handoff.md).
6. [Wave 0 tasks](docs/tasks/Wave0.md) dan [QA gates](docs/testing/Test_Plan.md), [Operations](docs/operations/Runbook.md).

## Cara menggunakan
Salin folder docs dan AGENTS.md ke root repo setelah Elephant meninjau konflik dengan dokumen yang sudah ada; jangan overwrite tanpa diff. Setiap Goldfish membuka fresh chat/agent dan menerima AGENTS.md + kontrak task + kontrak yang direferensikan, bukan seluruh percakapan PM. Satu task satu PR. Tidak boleh menganggap draft interface telah disahkan. Mulai task foundation independen saja.

## Sumber dan urutan
Keputusan Elephant 11–14 Desember 2026 mengungguli PRD draft 29 Oktober 2026 (nama lama PengajianOS) dan proposal UTS. ERD sumber: KajianKami_ERD_Final_5_Tabel.dbml. PRD sumber: PRD_PengajianOS_Progress_29_Oktober_2026.pdf, bagian 1–6. Draft ini mempertahankan lima tabel dan menandai penambahan field sebagai usulan, bukan migration final. PRD lama C16 tentang biaya sudah tidak berlaku; GPS/radius lama opsional, kini fitur terdekat diminta tetapi prioritas belum diputuskan. Timeline wave adalah dependensi, bukan perubahan durasi proyek.
