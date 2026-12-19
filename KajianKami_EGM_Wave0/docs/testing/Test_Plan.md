# QA gate — P0 / NFR
**E-06A amendment, 17 Desember 2026 WITA:** Current UI/Figma is the approved interim baseline. Functional and basic accessibility/responsive testing may proceed without final visual signoff. Repeat visual regression after the final redesign; final usability testing and human UAT follow Elephant's final design approval. NFR-04 method/dataset/signoff remains open.

Pest owns feature/authorization assertions; Playwright owns critical browser paths; manual covers visual/usability and deployment checks. All tests use isolated DB and synthetic identity files. Status NOT RUN until evidence exists.
| Case | Coverage | Expected |
|---|---|---|
| TC-A01–04 | register/login/logout/reset | valid flow; invalid, duplicate, inactive denied |
| TC-O01–03 | create org, second org, cross tenant | unique ownership; deny foreign access |
| TC-V01–04 | missing KTP/SK/pin; complete submission | reject each missing; complete pending |
| TC-V05–08 | approve/reject/self-approve/doc access | authorized only; reason stored; private docs inaccessible cross-tenant/public |
| TC-E01–04 | create/edit/delete, validation | draft, owner only, soft delete, valid times/categories |
| TC-E05–08 | publish verified/pending/rejected/suspended | only verified can publish; denial no mutation |
| TC-E09–11 | cancel, immutable slug, moderation | canceled detail reachable if eligible; slug unchanged; hidden inaccessible |
| TC-D01–04 | list/search/filter/pagination | correct scope, query retained, empty state, no duplicate |
| TC-S01–03 | super admin guards/category/account | deny non-superadmin; preserve history; deactivate blocks access |
| TC-M01–04 | valid/invalid uploads, restart, private media | format/size checks, persistence, no disclosure |
| TC-G01–03 | nearest location | E-05 APPROVED; automated synthetic PostgreSQL tests cover Haversine/radius/order, alternate location, invalid coordinates, permission denial and city fallback. Final UI/NFR acceptance remains E-06. |
| TC-I01–04 | HTTPS, internal DB, restart, backup/restore | access works, DB not public, volume data intact, isolated restore |

Playwright minimum: public directory → detail; organizer login → draft; pending publication rejected; super admin verifies → organizer publishes. Backend independently verifies direct forbidden requests. NFR-04 measure search page <=3 s with 20 concurrent users on stable test network; define timing metric and dataset before run, report failures rather than change target. NFR-01..10 trace to PRD and record command/environment/date/evidence. Browser compatibility target needs PM review. No real KTP in QA. Release gate: all critical P0 AC evidenced, no unresolved critical access defect, successful restore, operational privacy gate signed off, PM approval.
