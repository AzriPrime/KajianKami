# UAT checklist — synthetic local demo

Mark a case complete only after a human test on an approved implementation. Use synthetic names, documents, and media. Do not use a real KTP or public URL before E-04.

| Case | Expected user outcome | Status |
|---|---|---|
| UAT-00 | Local health page and UI preview load on desktop/mobile (320/390/768/1024/1440 px) | Automated 60/60 responsive checks (8096 & 8097) and `/up` 200 pass; human review pending |
| UAT-01 | Admin registers, verifies email, logs in and out, resets password | Email verification confirmed via Gmail SMTP on 8096 (`SMTP_SEND_OK` + user #62 verified 2026-12-19); full human reset/login/logout pass pending |
| UAT-02 | Admin creates exactly one mosque profile and edits allowed fields | Automated Playwright/Pest pass; human review pending |
| UAT-03 | Admin submits synthetic KTP/SK (full Indonesian labels) and Google Maps location | Automated Playwright/Pest pass; human review pending |
| UAT-04 | Super Admin privately reviews, rejects with reason or approves | Automated Playwright/Pest pass; human review pending |
| UAT-05 | Pending/rejected admin can draft but cannot publish; verified can publish | Automated Playwright/Pest pass; human review pending |
| UAT-06 | Suspended organizer and hidden event disappear from public results | Automated Playwright/Pest pass; human review pending |
| UAT-07 | Admin creates, edits (published edit warns immediate change), cancels, and soft-deletes an event; slug remains stable | Automated Playwright/Pest pass; human review pending |
| UAT-08 | Anonymous visitor searches/filters mosque and kajian directories with pagination and Kalimantan/3-city dropdowns | Automated checks pass (10 unique addresses per city on 8096; note: `kk_design` currently has 1 category); human review pending |
| UAT-09 | Direct foreign/private URLs are denied; KTP/SK never appear as public assets | Pest role/tenant/media checks and direct `/storage/` 404 pass; human review pending |
| UAT-10 | Backup and isolated restore recover synthetic DB/media | Automated encrypted local restore passed (8 tables, 28/28 media refs); human review pending |
| UAT-11 | 20 concurrent search requests meet the approved 3-second metric | Exploratory k6 on fresh QA 8097: 60/60 HTTP 200, avg 303.77 ms, p95 429.72 ms, max 435.58 ms; final method/dataset and human signoff pending E-06 |
| UAT-12 | GEO nearest search: browser permission granted/denied, manual coordinates, 1/5/10/25 km radii, alternate event coordinates, combined filters | Automated Pest GEO + Playwright GEO pass (including populated stack 8082); human review pending |
| UAT-13 | Earthen Luxe redesign: mosque-first compact rows (image, mosque name, date, speaker, address), guest Masuk/Daftar nav, signed-in verification/dashboard nav | Automated Playwright checks pass at 320–1440 px; final visual/human acceptance pending E-06 |

Latest automated baseline (18–19 Desember 2026 WITA): 79 PHP files linted, Pest **39/39 (302 assertions)**, Playwright Chromium **10/10** on QA 8097 plus populated GEO **1/1** on 8082, Composer locked audit and `npm audit --omit=dev` reported 0 advisories in scope. Preview stack `8096` verified Gmail SMTPS send (`kajiankami913@gmail.com`) and all 7 public/auth routes return HTTP 200.

All rows above remain unaccepted as **human UAT** until a reviewer executes the synthetic workflow. Automated evidence is recorded separately in `Test_Report.md` and `Implementation_Progress.md`.
