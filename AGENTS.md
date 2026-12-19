# KajianKami execution notes

Read the locked decisions in `KajianKami_EGM_Wave0/docs/decisions/Decision_Register.md` and the relevant PRD, architecture, data dictionary, RBAC, feature, route, design, task, and test documents before editing a module. The attached Continuous Implementation Directive from Elephant governs this implementation. The EGM package remains a draft handoff where it says DRAFT or OPEN.

- Do not commit or push without Elephant's approval. The local Git repository has no commits yet.
- Preserve the five domain tables and the locked Laravel, PostgreSQL, Blade, Tailwind, Docker Desktop, and WSL2 stack.
- `Elephant_Final_Contract_E01_E02_E03.md` in the root is the approved final E-01–E-03 contract. Domain migrations have run on the empty local root database. Do not use real identity documents or publish the site until E-04 privacy and deployment gates are closed.
- `Elephant_Amendment_E06A_Interim_UI_UX.md` approves Figma/current UI as the interim design baseline. Preserve current screens, adjust only for new features through reusable Blade components and design tokens, and continue feature work without final visual approval. Final redesign, repeat visual regression, usability/human UAT and NFR signoff remain later E-06 gates.
- Use synthetic fixtures and an isolated test database. Do not reset a database containing user data.
- Validate and authorize private operations on the server. Default deny access to other tenants and verification documents.
- Record implementation details in `Implementation_Decisions.md`, progress in `Implementation_Progress.md`, and unresolved product decisions in `Elephant_Decisions_Required.md`.
- Run the relevant lint, Pest, Playwright, and runtime checks before claiming a gate passed. Record exact results and limits.

The package's `KajianKami_EGM_Wave0/AGENTS.md` contains the role handoff format and draft ownership plan. This root file adds the active project guardrails without changing the package.
