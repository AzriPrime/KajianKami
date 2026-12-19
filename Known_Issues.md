# KajianKami known issues and open gates

| ID | Status | Scope / next owner action |
|---|---|---|
| E-04 | BLOCKED | Elephant must decide real KTP/SK privacy basis, notice, retention/deletion across backups and public release. Synthetic evidence only. |
| E-05 | APPROVED; LOCAL TESTS PASS | GEO with browser/manual coordinates, four radii, Haversine, alternate event location and denied-permission fallback passed Pest/Playwright. Final visual/NFR signoff remains E-06. |
| E-06A | APPROVED INTERIM | Figma is the interim UI source; keep current UI and make feature-supporting adjustments via Blade components/tokens. Final visual approval does not block implementation. |
| E-06 remainder | OPEN FINAL ACCEPTANCE | NFR-04 is **Preliminary Local Verification Passed; Final Acceptance Pending** per Elephant. Final redesign/signoff, post-redesign visual regression, usability/human UAT, and NFR-04 method/dataset/signoff remain open. Current UI is interim. |
| E-07 | BLOCKED | Git remote/branch/reviewer, operating owner and startup policy. No commit or push has occurred. |
| OPS-01 | PARTIAL | R2, Cloudflare tunnel, Resend production mail and backup timer need credentials/approved production configuration. Local backup/restore works. |
| OPS-02 | LOCAL VERIFIED; PRODUCTION PARTIAL | Quiesced backup rejects concurrent invocation; injected failure restored HTTP; encrypted restore passed with 8 tables and 24/24 synthetic media references. Operator must pause any external/CLI writer; schedule, R2, retention and recovery policy still need E-04/E-07 before live data. |
| OPS-03 | LOCAL PARTIAL | Docker/Compose restart and health checks configured. Windows logon task registered and manual run result 0; no actual reboot/logon trigger test per Elephant. Remote CI and operational owner remain E-07. |
| UAT-01 | PARTIAL | Expanded automation passes 39 Pest tests/302 assertions and 10 Playwright tests (plus 1/1 populated GEO on 8082), including synthetic end-to-end workflow. Gmail SMTPS send verified on preview `8096` and user #62 verified email on 2026-12-19. Human acceptance and final visual design remain open. See `UAT_Checklist.md` and `Implementation_Progress.md`. |
| PREVIEW-CAT | NOTE | Preview DB `kk_design` (`8096`) currently has 1 category (`categories=1`), unlike the root DB (4 generic categories). Seed extra categories if testing multi-category filter UX in UAT. |

The previous E-01–E-03 missing-specification issue is closed by the approved root contract and completed migrations. Do not put real identity documents or public traffic on this local MVP before E-04 and release gates close.
