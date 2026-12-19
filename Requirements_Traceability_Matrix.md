# Requirements traceability — approved E-01/E-02/E-03

| Requirement | Implementation | Evidence | Status |
|---|---|---|---|
| E-01 five-table schema and UTC storage | Two migrations, models, factories, category seeder | Isolated and root migration; `migrate:status`; PostgreSQL table/type inspection | DONE locally |
| E-02 authz and transitions | Policies, middleware, transactional organizer/event/review controllers | Pest ownership, state and inactive-account cases | DONE locally |
| E-03 Fortify and exact business routes | Fortify actions/views, `routes/web.php`, interactive provision command | `route:list --json`, auth feature tests, HTTP smoke | DONE locally |
| E-03 upload/media privacy | Private media disks, MIME/extension/size validation, guarded delivery | Pest private evidence/media and direct `/storage/` 404 | DONE locally |
| FR-01/02/09 organizer and verification | Organizer and verification forms/controllers | Pest organizer/verification tests | DONE locally |
| FR-03/04 event workflow | Event CRUD, publish/status, moderation, category administration | Pest event/administration tests | DONE locally |
| FR-05/06/07/08 ordinary directory | Home, mosque/event query scopes, filters, pagination, WITA dates | Pest public directory and Playwright | DONE locally |
| NFR-03 interim responsive UI / E-06A | Current Blade/Tailwind components, design tokens and public/admin layouts; Figma interim source | Vite build, desktop/mobile Playwright and contrast checks | INTERIM APPROVED E-06A; final redesign/UAT open, no feature blocker |
| NFR-08 DB integrity | FK RESTRICT, CHECKs, unique indexes, immutable fields trigger | Migration and domain feature tests | DONE locally |
| Recovery | Encrypted local backup and isolated restore | `ops/rehearse-local-restore.sh` exit 0; 8 tables verified | PARTIAL production consistency/R2 |
| GEO nearest / E-05 | Browser/manual coordinates, 1/5/10/25 km radius, Haversine, nearest-first, alternate event location and denied-permission fallback | `GeoDirectoryTest.php` 4/4, GEO Playwright 3/3, populated k6 60/60 HTTP | DONE locally; final UI/NFR E-06 pending |
| NFR-04 load target | Empty-directory root probe max 301 ms; later isolated populated probe 60 organizers/1,200 events, 180/180 HTTP 200, max 362 ms | `docs/performance/NFR04_Populated_Probe_2026-12-18.md`; loopback synthetic data, method/dataset/signoff not approved | PARTIAL; E-06 final acceptance open, not a feature blocker |
| Privacy/public release | Synthetic evidence only, no public deployment | Local-only runtime | BLOCKED E-04 |
| Remote CI/operations | Workflow and templates prepared | No remote run | BLOCKED E-07 |
