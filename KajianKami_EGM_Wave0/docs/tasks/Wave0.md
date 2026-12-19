# Wave 0 — dispatch queue
**E-06A update (17 Desember 2026):** The Figma/current UI baseline is approved for interim implementation. “Approved Figma” or final styling signoff in historical task rows below is no longer a feature dependency. Preserve current screens, use Blade components/tokens, and defer full redesign and final usability/UAT until Elephant's final design approval. See root `Elephant_Amendment_E06A_Interim_UI_UX.md`.

IDs correspond to INIT tasks in phase gate; not proof of implementation. Each task must report file ownership, actual commands, AC and evidence. READY tasks can start independently only after repository coordination where needed.
| ID | Owner | Action and deliverable | Dependency / acceptance | Status |
|---|---|---|---|---|
| INIT-PM-01/02 | PM | reconcile decision register and PRD | compare latest decisions, sign version | REVIEW |
| INIT-PM-03/04 | PM + BE | review ERD and dictionary | approve every proposed field/type/null/default/index; no silent schema | REVIEW |
| INIT-PM-05/06 | PM + BE | approve RBAC/route contract | state edge cases, names, fields, redirects resolved | REVIEW |
| INIT-PM-07/08 | PM | repo ownership and AGENTS | inspect repo; approve branches/PR reviewers | READY |
| INIT-PM-09–12 | PM | issue backlog, CR, AC, freeze | trace task to FR/contract, record version | READY after reviews |
| INIT-UX-01–03 | UX | audit Figma, sitemap and flows | page inventory; label missing states | READY |
| INIT-UX-04–10 | UX | tokens, component library, layout shells, state/handoff | mobile/desktop, accessible, PM signoff before FE final | READY draft |
| INIT-FE-01–03 | FE | Blade/Tailwind/Vite smoke page | depends coordinated Laravel skeleton; npm build evidence | READY after skeleton |
| INIT-FE-04–07 | FE | public/admin shells, reusable fields/alerts | no invented route or DB field; static fixtures | READY after skeleton |
| INIT-FE-08–10 | FE | tokens/responsive/components docs | approved Figma | PARTIAL |
| INIT-BE-01/02/06/07/09 | BE | Laravel/PHP/Fortify/Policies/Pest foundation | framework boot, route:list, initial tests; no domain migration yet | READY after repo coordination |
| INIT-BE-03/08/10 | BE | PostgreSQL connection/test DB/env | DevOps Compose; isolated testing, no credentials in Git | READY after DB service |
| INIT-BE-04/05/12 | BE | draft migration/models/routes | approved schema and interface before merge/execute | BLOCKED final |
| INIT-BE-11 | BE | public/private storage setup | synthetic media only; authorize downloads | READY foundation |
| INIT-DQ-01/02 | DevOps QA | host and runtime setup | WSL2 version/systemd/Docker proof; PM runtime selection before final setup | PARTIAL |
| INIT-DQ-03–08 | DevOps QA | Dockerfile/Nginx/DB/network/volumes/env | agreed runtime and Laravel path; compose config/up evidence; no public DB | READY draft |
| INIT-DQ-09–11 | DevOps QA | CI, Playwright, test matrix | coordinated skeleton; test run evidence | READY draft |
| INIT-DQ-12–14 | DevOps QA | setup guide, smoke/fresh install | clean isolated install, commands reproducible | after foundation |

## Next waves
W1 auth/organization; W2 verification/authorization; W3 event CRUD and publication; W4 public directory; W5 integration, deployment and release. P0 first; P1 only PM authorization; GEO priority open. Wave is dependency order not calendar or sprint.

## First handoff messages
PM → UX: audit page inventory and prepare design tokens/normal/error/mobile states. PM → BE: inspect repo, prepare Laravel/Fortify/Pest skeleton, review data dictionary; no final migration. PM → FE: coordinate skeleton with BE, create Blade/Tailwind layout and sample components after repo ready; no unapproved form binding. PM → DevOps QA: inspect host and runtime, prepare Compose/CI/test plan draft, verify private storage and internal DB. Each role sends report using AGENTS.md; PM accepts only after evidence.
