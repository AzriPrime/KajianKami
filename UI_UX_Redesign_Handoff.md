# UI/UX Redesign Handoff

## Serambi · usulan visual staging, 26 Desember 2026 WITA

[Desktop](Current_UI_Screenshots/serambi-staging-desktop.png) · [Ponsel](Current_UI_Screenshots/serambi-staging-mobile.png) · [Buka staging](http://127.0.0.1:8098/)

Desain dikerjakan langsung di Blade, Tailwind dan CSS. Acuan visual berupa geometri Islam, pola gelap bertingkat, siluet masjid dan lengkung arsitektur. Foto masjid lama dipertahankan. Bingkai setengah lingkaran horizontal diganti bukaan lengkung berpilar, detail anyaman dan lentera pada SVG. Pola memudar di dekat teks. Siluet kubah hanya menghias ajakan mendaftar bagi tamu.

| Token Earthen Luxe | Warna | Pemakaian |
|---|---|---|
| Alabaster | `#EAE7E2` | Bidang netral dan garis bingkai |
| Silken | `#D0C2B5` | Ornamen lengkung dan lentera |
| Moss | `#8E9E84` | Pola dan aksen |
| Smoked Taupe | `#7D6F62` | Aksen sekunder |
| Dark Juniper | `#37473D` | Hero, tombol utama, footer |
| Onyx | `#222222` | Teks utama |
| Warm White | `#FAF9F6` | Dasar halaman |

Judul memakai Lora dan isi memakai DM Sans. Pada desktop, judul dan dua tombol di kiri, foto di kanan. Pada layar hingga 780 piksel, teks dan tombol mendahului foto. Kartu tetap horizontal. [Sumber CSS](resources/css/app.css) dan [komponen Serambi](resources/views/components/ui/serambi.blade.php) menjadi acuan implementasi.

**Batas versi.** Origin 8080 masih memakai foto dengan bingkai lama. Serambi tersedia di source lokal dan container staging 8098. Belum ada sinkronisasi Figma, promosi produksi atau persetujuan visual akhir pada iterasi ini.

## Arahan awal 18 Desember 2026

**Preparation status: READY FOR FINAL UI/UX REDESIGN.** This authorizes design work from the documented baseline; Elephant's final visual direction still governs implementation and acceptance.

**18 Desember 2026 WITA. Current UI is interim under Elephant Amendment E-06A.** No visual redesign was performed in this gate. Figma/current screens remain the interim source until Elephant approves the final design.

## Preserve behavior during redesign

- Keep the E-01–E-03 named routes, field keys, server-side authorization and five-table domain, plus the E-05 GEO GET keys `near_lat`, `near_lon`, `radius` and alternate event coordinate pair. Never move business validation into browser-only code.
- Preserve registration/email verification, organizer verification with private evidence, Super Admin review, event state/moderation, anonymous directory access, guarded media, share/ICS and dashboard counts.
- Preserve browser permission denial and city fallback after permission denial, four radius choices, distance labels, no horizontal overflow, keyboard focus and readable contrast. Browser location is used only on a visitor action; the GET submit transmits the coordinates.
- Use existing reusable Blade components in `resources/views/components`, design tokens in `resources/css/app.css`, and the small `resources/js/geo.js` module. Avoid hardcoded style changes that couple design to business logic.

## Final design acceptance work

Map each approved Figma frame/variant to public, auth, organizer and Super Admin pages. Cover empty/error/loading, long content, 390 px/mobile and desktop, focus/keyboard, screen-reader labels, color contrast, permission denied, GEO results, forms and private media states. After implementation, repeat visual regression, full Pest/Playwright, populated k6/Playwright NFR-04 on comparable synthetic data, accessibility checks and human usability/UAT. Elephant retains final visual, browser target, NFR method and signoff decisions under E-06.

Functional baseline: [`Backend_Baseline.md`](Backend_Baseline.md). Feature gate: [`Feature_Completion_Report.md`](Feature_Completion_Report.md). No real KTP/SK or public go-live before E-04.

## Designer handoff package — 18 Desember 2026 WITA

- [`UI_Page_Inventory.md`](UI_Page_Inventory.md): role → named route → Blade template → screenshot mapping, plus non-page actions and frontend interactions.
- [`UI_Component_Inventory.md`](UI_Component_Inventory.md): layout/component APIs, design tokens, GEO hooks and reuse candidates.
- [`UI_State_Matrix.md`](UI_State_Matrix.md): normal, empty, loading, error, success, unauthorized and blocked states. Loading/disabled visual treatment has explicit design gaps; do not infer an async API.
- [`Current_UI_Screenshots/README.md`](Current_UI_Screenshots/README.md): **70** full-page PNGs at 1440×900 and 390×844. The 419/500 images are Blade template renders; 403/404 are live responses. Images show only synthetic local data and the interim UI.
- [`Backend_Baseline.md`](Backend_Baseline.md): functional/authorization invariants, schema/route markers and prior regression evidence.

For each proposed final Figma frame, provide the corresponding inventory page ID, desktop/mobile layout, all applicable state variants, component/token mapping, form field and action names, focus/keyboard behavior, long-content behavior, media fallback, and acceptance screenshot. The final visual direction and any new interaction contract need Elephant approval before implementation. Keep Docker Desktop; Kiri evaluation is postponed as a future improvement. Do not include real identity documents, secrets or public deployment in the design review.

The synthetic audit fixture script is intentionally not run on the root database. Its ephemeral password is not recorded; rerun the capture script when refreshed screenshots are needed. The pending-review links use synthetic placeholder document paths, so the screenshots demonstrate link placement rather than successful document download. The existing verification and private-media regression tests remain the functional evidence.

**Preparation verification:** `php -l tests/e2e/design-fixture.php` and `node --check tests/e2e/capture-design-baseline.mjs` passed. The capture script completed 70 PNGs with HTTP 200 on normal pages and live 403/404 responses. Repeat isolated Pest: **39 passed, 299 assertions**; audit Playwright: **8 passed, 1 conditional NFR skip**. Existing route/migration SHA-256 markers in `Backend_Baseline.md` are unchanged. No visual redesign, business/schema/route edit, commit, push, reboot or deployment occurred.
