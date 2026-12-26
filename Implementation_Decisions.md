# Implementation decisions

## Demo interaktif, 26 Desember 2026 WITA

Atas permintaan pemilik, demo produksi kembali membuka login, registrasi, pemulihan akun, dashboard sesuai peran, moderasi, kalender dan berbagi. PUBLIC_DEMO=true tetap menandai simulasi. Pengajuan verifikasi menggunakan dua berkas teks contoh buatan server dan tautan Google Maps. Server menolak unggahan berkas pada rute pengajuan dengan HTTP 422. E-04 untuk dokumen asli tetap terbuka.

Pest pada PostgreSQL terisolasi lulus 41 tes dengan 313 asersi. Playwright Edge pada 390 px mengonfirmasi beranda, login, registrasi, lupa sandi dan detail kajian memberi 200 lewat HTTPS. Tamu diarahkan ke login dari verifikasi. Kalender memuat label [Demo]. Pengiriman email produksi dan alur pendaftaran lengkap belum diuji ulang pada revisi ini.

## Riwayat rilis demo baca saja, 26 Desember 2026 WITA (digantikan demo interaktif)

Serambi aktif di [kajiankami.my.id](https://kajiankami.my.id) dengan izin khusus demo dan push main. Catatan sebelumnya tentang Serambi yang hanya tersedia di staging merupakan riwayat. E-04 untuk identitas asli serta penerimaan UAT dan NFR tetap terbuka.

Produksi menggunakan APP_ENV=production dan PUBLIC_DEMO=true di .env lokal. Middleware PublicDemo hanya mengizinkan pembacaan direktori dan media publik dalam grup web. Kalender dan tautan berbagi disembunyikan. Jangan mematikan mode ini pada basis data berisi simulasi. Gunakan lingkungan bersih sebelum membuka layanan nyata.

Impor transaksional menggunakan kolom publik terpilih dan media logos serta posters. Pemilik baru memakai alamat example.invalid dan sandi acak independen. Tidak ada akun superadmin yang disalin. Pemeriksaan SQL menemukan nol referensi dokumen identitas dan surat keputusan. Snapshot pg_dump pra-rilis berada sementara di /tmp/pre-serambi-2651.dump dalam container DB, daftar arsip terbaca, pemulihan belum diuji. Image sebelumnya bertag before-serambi-2651. Snapshot awal tidak memuat data demo.

**Indeks 26 Desember 2026 WITA.** [Panduan agen penulis laporan](Handoff_Agen_Penulis_Laporan.md) · [hasil pengujian](Test_Report.md) · [keputusan terbuka](Elephant_Decisions_Required.md). Catatan disusun menurut tahap. Entri terakhir memuat rekonsiliasi untuk penulis.

These are mechanical implementation details, not new product or architecture decisions. Elephant's locked decisions take precedence.

| ID | Detail chosen without separate Elephant instruction | Reason and impact | Reversal |
|---|---|---|---|
| IMP-01 | Use Docker Desktop's `desktop-linux` daemon from the verified WSL2 integration. Keep one Compose project named `kajiankami` for local root testing. | Matches the runtime explicitly selected in the Continuous Implementation Directive. Root stack has named DB/media volumes and only loopback web port 8080. | `docker compose -p kajiankami down` stops it without deleting volumes. |
| IMP-02 | Create a local `.env` from `.env.example` with random app key and DB password; never print or commit those values. | Lets the root stack run with synthetic local credentials. `.gitignore` excludes `.env`. | Replace local values after stopping the stack if needed. |
| IMP-03 | Create an empty `.env` inside the app image using `/dev/null`, while `.dockerignore` excludes the actual local `.env`. | Laravel's test bootstrap reads the file; an empty placeholder removes two Pest warnings. Compose injects the actual runtime variables. No secret is baked into either image. | Remove the `install -m 0644 /dev/null .env` Dockerfile line if the framework bootstrap changes. |
| IMP-04 | Initialize local Git metadata with no commit, remote, or push. | Makes changes inspectable and enables later workflow setup without asserting a branch or upstream that Elephant has not chosen. | Repository metadata can be reviewed before any first commit. |
| IMP-05 | Use a dedicated `wave0_root_probe` schema and two synthetic media markers for the root persistence test, then delete only those markers. | Verifies DB and media volumes across container recreation without touching user data. | Probe schema and files were removed after successful verification. |
| IMP-06 | Install Composer dependencies in a cached Docker layer from the lockfile before copying changing application source, then run package discovery after the source copy. | Avoids redownloading all packages for each Blade or PHP edit while retaining locked installs. | Revert the Dockerfile layer split if Composer requirements change. |
| IMP-07 | Use local/testing-only Blade preview routes with synthetic copy, provisional tokens, and disabled actions for public, organizer, and Super Admin shells. | Allows responsive and accessibility review without implying unapproved business routes or schema. | Replace preview content after approved UX and domain integration. |
| IMP-08 | Use PostgreSQL check constraints and immutable-field triggers for approved enums, owner and slug invariants. Use Laravel technical `migrations`, `sessions` and `password_reset_tokens` tables. | Enforces E-01 beyond form validation without adding domain tables. | Replace only through a reviewed migration. |
| IMP-09 | Generate organizer/event slugs with a random suffix; keep category slug stable after renaming. Use `Asia/Makassar` for `datetime-local` parsing and UTC `timestamptz` storage. | Avoids collisions and preserves public URLs while following E-01/E-03. | A later migration/redirect plan would be needed to change URL policy. |
| IMP-10 | Provide authenticated `admin.media.*` and `super.media.*` routes for private logo/poster previews. Public media uses the exact E-03 route names and rechecks eligibility. | Allows draft/review previews while keeping files outside the web root. | Technical preview routes can change without changing E-03 public route names. |
| IMP-11 | Use Laravel's local `log` mail transport for development verification links and an interactive Super Admin provision command. | No production credentials or hardcoded password are present. Local mail can be inspected in protected app logs. | Configure approved mail transport and credentials outside Git. |
| IMP-12 | Check active account state from the database on each authenticated web request and revoke stored sessions on deactivation. | Prevents stale in-process account objects and subsequent access after administrative deactivation. | Can optimize with an approved cache/invalidation scheme later. |
| IMP-13 | Run all `RefreshDatabase` Pest tests on the separate `kajiankami-schema-check` Compose project. Migrate root only after confirming zero existing tables. | Keeps root named volumes safe. | Test project can be stopped independently. |
| IMP-14 | Use the Laravel database session driver locally, with the approved technical `sessions` table. | Super Admin deactivation can revoke active sessions, while middleware also checks current account status. | Change via environment only after reviewing session migration and revocation behavior. |
| IMP-15 | Add guarded P1 iCalendar download and simple WhatsApp sharing, plus dashboard counts. | Uses the same public visibility scope for ICS and statistics after P0 passed; no new domain table. | Remove the technical ICS route if product priority changes. |
| IMP-16 | Require both private evidence files to exist at verification submit, approve and restore; allow only HTTPS Google Maps hosts and expected paths. | Enforces approved E-02/E-03 evidence and ADR-01 location intent with backend validation. | Change allowlist only after contract review or documented provider change. |
| IMP-17 | Log a boolean and HMAC fingerprint of free-text review/deactivation reasons instead of the raw text. | Keeps event correlation while preventing identity-like free text from reaching application logs. | E-04 still decides retention/access/deletion. |
| IMP-18 | Lock category rows in deterministic ID order inside the event write transaction. | Serializes active-category check with administrative deactivation under PostgreSQL, without a new table. | Revisit only with an equivalent database-enforced concurrency design. |
| IMP-19 | Run PHP-FPM/CLI as `www-data`, own runtime storage directories, and mark each form-action component explicitly `type="submit"`. | Prevents CLI-created cache permission failures and inert publish/moderation/filter buttons observed in browser regression. | Preserve runtime write permissions and button semantics if image/UI changes. |
| IMP-20 | Apply minimal compatible security updates in `composer.lock`: Guzzle 8.8.1, PSR-7 3.7.0, seven Symfony components 8.2.2. | Eliminates 35 advisories found on the prior lockfile; final Composer audit, Pest and Playwright pass. No root constraint or architecture change. | Re-audit before release and review later dependency changes. |
| IMP-21 | Use a separate `kajiankami_nfr_probe_20261218` Compose project/database and a guarded one-time synthetic fixture for exploratory populated-directory measurements. | Adds representative local technical evidence without resetting root/audit data or claiming E-06 NFR acceptance. The fixture requires the exact project flag, database name and empty user/event tables. | Stop the probe with `docker compose ... down` without `-v`; retain or independently review its isolated volumes. |
| IMP-22 | Quiesce Compose `web` and `app` while `pg_dump` and the media tar are captured; restore both services before age encryption and rclone upload, including on script failure. | Creates one application write boundary for the local DB/media pair. An isolated synthetic restore recovered 8 tables and 24 media references. External/CLI writers must be paused by the operator; production scheduling and retention remain E-04/E-07. | Revisit with an equivalent consistent snapshot method after operational policy is approved. |
| IMP-23 | Parameterize the k6 and Playwright GEO probes with the approved path and a synthetic result marker, and guard both to the isolated NFR loopback project. | Allows E-05 implementation and later redesign to use the same basic probe without inventing radius/order or E-06 final acceptance thresholds. | Replace parameters and extend assertions once E-05 and E-06 methods are approved. |
| IMP-24 | Add nullable paired `events.latitude`/`events.longitude` to the existing table for E-05 alternate physical venue coordinates; use organizer coordinates otherwise, 10 km default radius with coordinates, and omit online-only events from physical nearest search. | Implements Elephant's GEO decision without a sixth domain table. Server validation and database constraints enforce the pair/ranges. | Revisit only through a reviewed E-05 contract amendment and migration. |
| IMP-25 | Use Compose `unless-stopped` and app/web/DB health checks, an interactive-user logon Task Scheduler startup action, and an opt-in loopback Uptime Kuma service. | Provides local recovery and monitoring groundwork without a reboot, public exposure or production credential. | Disable the task/profile or adjust after E-07 operator policy. |

## Decisions not made here

E-01–E-03 now settle schema, route payload, transitions and public contact visibility. Private-document retention, nearest-search behavior, release domain, final UI and NFR signoff remain with Elephant. See `Elephant_Decisions_Required.md`.

Elephant subsequently approved E-06A as an interim Figma/current-UI baseline. Existing reusable Blade components and `resources/css/app.css` design tokens remain the implementation path for feature-related changes; full redesign and final UAT stay deferred. This is an Elephant decision, recorded in `Elephant_Amendment_E06A_Interim_UI_UX.md`, not an IMP-series technical choice.

## 2026-12-18 · Earthen Luxe
Blade and Tailwind use local Lora, DM Sans, Lucide and illustrative AI images. Public media still uses guarded routes. Review runs in kajiankami_audit_luxe on loopback 8096, with a separate PostgreSQL volume. The repository has no baseline commit, so the original resources were copied to a separate local backup.

### 2026-12-18 · Compact event rows
Public event lists use one responsive row per event with a guarded thumbnail, linked title, mosque or organizer, optional speaker and WITA date. Mosque cards keep their grid.

### Mosque images on event rows
Cards use the organizer's guarded public profile image (logo_path) with a generic mosque illustration if absent. Event posters remain on the detail view. The four local examples are AI illustrations.

### Regional dropdowns
Both directories and organizer forms use x-ui.region and region.js. The initial UI offers five Kalimantan provinces and Banjarmasin, Banjarbaru and Martapura in Kalimantan Selatan. Existing organizer addresses remain selectable when editing. Server contracts unchanged.

### South Kalimantan preview
Show the public mosque address and city on listing cards. The isolated kk_design preview uses 30 public venues with sources in tests/e2e/fixtures/kalsel.json. Accounts, events, speakers and shared illustrations are synthetic. Preserve existing demo slugs. Only seven sourced coordinate pairs are available for radius queries.

Public event cards use the organizer name as the heading and retain the event detail URL. Distance follows the address. Topics remain on detail pages.
Local Laravel uses Gmail SMTPS on port 465 via ignored .env. No credentials in source control.
Public navigation shows guest login/register or signed-in verification/role dashboard. Existing authorization unchanged.
Use full Indonesian names for both verification documents. Keep the sample-only warning separate.
New event form defaults to organizer contact and Google Maps link. Preserve per-event values and explicit consent for contact visibility.

### Final local QA
Include public fonts and images in Docker build context. Published edits keep publication status and explicitly warn of immediate changes. Assert directory membership using the event detail URL because one mosque can host several events. Local Kalsel fixture supports the renamed active test reviewer. Signed browser fixture additionally permits loopback 8097.
Add opt-in `TRUSTED_PROXIES` middleware configuration in `bootstrap/app.php` (blank/disabled by default for local HTTP) and document `TRUSTED_PROXIES` and `SESSION_SECURE_COOKIE` in `.env.example` so Cloudflare Tunnel HTTPS termination works safely once approved and configured.
Removed visible latitude/longitude inputs across organizer profile, verification submission, event form, Super Admin review (replaced with Google Maps link), and directory geo filter (kept hidden `near_lat`/`near_lon` populated by browser geolocation). Relaxed `VerificationEvidence::isComplete()` and `SubmitVerificationRequest` so KTP, SK Takmir, and a valid Google Maps URL satisfy verification without manual coordinates; DB columns remain intact.

### Post-handoff QA isolation
Require testing environment and an explicit test database name before Laravel test traits run. CI uses kk_ci. Keep /ui-preview restricted to local/testing. Allocate a writable Pest result cache at build time. Browser scenarios now exercise permission-based coordinates, verification without coordinate fields, both map links, moderation dialogs and direct detail takedown.

### Staging visual review — Serambi
Keep Earthen Luxe, Lora and DM Sans, the original mosque photo, navigation, CTA order and compact cards. Frame the photo with a custom SVG arch, openwork columns and pendants. Mask the repeating geometry near text and use a skyline only on the guest invitation. Decorative layers do not intercept clicks or enter the accessibility tree.


### Rekonsiliasi 26 Desember 2026 WITA

- Gunakan pengamatan per lingkungan. Penerapan sementara pada container staging tidak membuktikan rilis produksi maupun isi commit Git.
- Git lokal kini di main pada 97c01fa. Hosting telah beralih ke Kiri menurut laporan operator dan konteks aktif. Perubahan ini dicatat sebagai kondisi operasional, tanpa mengubah keputusan arsitektur yang terkunci.
- Gmail 8096 merupakan riwayat preview. Gunakan Mailpit untuk staging dan catat Resend sebagai konfigurasi utama. Hanya paket laporan yang sudah disaring boleh diserahkan ke penulis.
- Formulir verifikasi meminta dokumen contoh dan tautan peta. UI tidak meminta koordinat manual. Perlu rekonsiliasi E-05 dan pencatatan keterbatasan data sebelum klaim layanan terdekat.
- Serambi tetap di staging. Pertahankan label lingkungan pada ilustrasi laporan. Tidak ada perubahan persetujuan, rilis, domain, kredensial atau pengolahan identitas dari sesi dokumentasi.
