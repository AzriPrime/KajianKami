# Decision Register
## Elephant final authorization — 14 Desember 2026

Elephant approved `Elephant_Final_Contract_E01_E02_E03.md` v1.0 as the self-contained final specification for E-01 (five-table schema), E-02 (states/authorization), and E-03 (routes/forms/media/auth). The byte-identical approved file is stored at the repository root. The matching ERD, Data Dictionary, RBAC, State Transition Matrix, Route/Form Contract, and Feature Contracts are final. E-04 privacy, E-05 GEO, E-06 final design/NFR acceptance, and E-07 remote/release remain open. E-06A now authorizes an interim UI baseline; see the 17 December amendment below.

## Elephant Amendment E-06A — 17 Desember 2026 WITA

**APPROVED: interim UI/UX.** Figma is the interim design source; preserve the current UI and make only feature-supporting adjustments. Final visual approval does not block feature implementation. Prioritize functionality, consistency, readability, responsiveness and basic accessibility; use reusable Blade components and design tokens so later redesign does not alter business logic. Do not claim final design acceptance. Re-run visual regression after redesign; final usability and human UAT follow Elephant's final design approval. This supersedes earlier Final UI/UX prerequisites in E-06A/Phase C/Phase D/Definition of Done. Full authority: root `Elephant_Amendment_E06A_Interim_UI_UX.md`. E-06 NFR method/signoff and final design/UAT acceptance remain OPEN.

## Elephant NFR-04 status — 18 Desember 2026 WITA

**NFR-04 — Preliminary Local Verification Passed. Final Acceptance Pending.** The populated synthetic probe in `docs/performance/NFR04_Populated_Probe_2026-12-18.md` is early local evidence. Do not optimize prematurely or change the ADR-06 proposal target. Prepare k6 and Playwright for GEO, measure after GEO is implemented, and repeat after the final UI/UX redesign. E-06 still controls the final method and acceptance.

## Elephant E-05 and infrastructure continuation — 18 Desember 2026 WITA

**E-05 APPROVED.** Browser/manual geolocation, 1/5/10/25 km radius, Haversine, nearest-first sorting, alternate event location, permission-denial fallback and existing-filter integration are authorized. Root `Elephant_Decision_E05_GEO_2026-12-18.md` records the additive implementation contract. Keep PostgreSQL 18 local, Docker Media Volume, Cloudflare R2, age and rclone; **do not migrate to Neon**. Prepare WSL2/Docker startup, Task Scheduler, health checks, Uptime Kuma, CI, Tunnel, R2 and Resend locally. No reboot, commit, push, public deployment or external data transmission. Backup schedule, retention, RPO and RTO remain Elephant decisions.

## Elephant final UI/UX redesign preparation — 18 Desember 2026 WITA

**APPROVED for preparation, not visual implementation.** The local MVP may enter final redesign preparation based on `Feature_Completion_Report.md` and `Local_Infrastructure_Verification_Report.md`. Keep Docker Desktop as the container runtime; evaluation of Kiri is deferred to a future improvement. Inventory current pages, components, states and interactions; preserve business logic, schema, named route contract, stack and E-06A interim screens until Elephant approves final visual direction. Use only synthetic accounts/data in the isolated audit environment for desktop/mobile screenshots. E-06 final visual, visual regression, usability/human UAT and NFR signoff remain pending. No commit, push, reboot or deployment.

## Locked
| ID | Keputusan |
|---|---|
| DEC-01 | SaaS modular monolith, shared database/shared schema |
| DEC-02 | Laravel 13, PHP 8.4, Blade, Tailwind CSS 4, Vite; Alpine.js opsional untuk interaksi ringan |
| DEC-03 | PostgreSQL 18, Eloquent, Fortify, Gates/Policies |
| DEC-04 | Windows + WSL2 Ubuntu 24.04 LTS, Docker Compose, cloudflared, Nginx, PHP-FPM, PostgreSQL |
| DEC-05 | HTTPS via Cloudflare Tunnel; DB internal; volume persisten DB dan media |
| DEC-06 | systemd Timer, Bash, pg_dump, tar, age, rclone, Cloudflare R2; backup DB dan media |
| DEC-07 | Pest, Playwright, manual, GitHub Actions |
| DEC-08 | Jamaah tanpa akun; admin dan super admin login; kegiatan gratis; tidak ada payment |
| DEC-09 | Lima tabel domain: users, organizers, events, categories, event_categories; tabel teknis Laravel boleh mengikuti framework |
| ADR-01 | KTP pengelola tetap disimpan; lokasi masjid ditandai di Google Maps; verifikasi manual |
| ADR-01A | SK pengurus/takmir wajib, tanpa pengganti |
| ADR-02 | Satu akun satu organisasi secara tetap |
| ADR-03 | Soft delete kegiatan, slug permanen |
| ADR-04 | Logo organizer dan poster kegiatan dalam MVP; generator poster P2 |
| ADR-05 | Filter Blade GET form + reload |
| ADR-06 | NFR proposal sebagai target uji |

## Baseline teknis yang telah dirumuskan (bukan angka hukum)
KTP JPG/JPEG/PNG 2 MB; SK PDF/JPG/JPEG/PNG 5 MB; logo JPG/JPEG/PNG/WebP 2 MB; poster format sama 5 MB. Private storage KTP/SK; media publik hanya logo/poster yang memenuhi aturan visibilitas. Nama acak, validasi server. Backup awal 02:00 WITA dan retensi 14 hari adalah rencana operasional, bukan jaminan.

## Open / blocker register
| ID | Keputusan terbuka | Blocker | Aman dikerjakan |
|---|---|---|---|
| O-01 | Retensi setelah akun ditutup, dasar pemrosesan, prosedur penghapusan termasuk backup | Penyimpanan KTP/SK sungguhan / go-live | Synthetic fixtures, private storage tests |
| O-02 | CLOSED by Elephant E-05 decision, 18 Desember 2026 | GEO implementation authorized | Browser/manual location, radius and alternate event coordinates |
| O-03 | CLOSED by Elephant Final Contract E-01/E-02/E-03 v1.0 | Domain migration and integrated forms authorized subject to tests and existing data safety | Implement Wave 1–4 |
| O-04 | Docker Desktop with WSL2 backend is selected and locally verified; Git upstream/branch, startup/recovery ownership, and shared-file review remain open | Remote CI/PR and operational handoff | Local Git metadata, root Compose and test evidence |
| O-05 | Final redesign/Figma signoff, target browser rinci, metode ukur dan penerimaan NFR-04, usability/human UAT final | Final visual dan acceptance pengukuran/akhir; **tidak memblokir fitur** menurut E-06A | Figma interim, UI saat ini, komponen/tokens, penyesuaian fitur, tes aksesibilitas dasar |

O-02 and O-03 are closed. O-01, O-05 and remaining O-04 operational decisions remain open. If an older draft conflicts with the approved E-05 addition, the newer Elephant decision controls that GEO scope. No backup schedule is approved.
