# Design handoff — UI/UX task contract
## Amendment E-06A — interim baseline approved, 17 Desember 2026 WITA

Figma is the interim source of interface design. Preserve the UI currently available and adjust it only as needed for new features. Final visual approval is no longer a dependency for feature implementation. Use reusable Blade components and design tokens; prioritize functionality, consistency, readability, responsiveness and basic accessibility. Avoid hardcoded styling that would tie business logic to the later redesign. The current interface is not a final design approval. After Elephant approves the final redesign, repeat visual regression and then perform final usability testing and human UAT. This amendment supersedes any earlier Final UI/UX gate in this draft handoff. The existing screen inventory below remains useful for feature completeness.

Existing wireframe not treated as high fidelity approval. UI/UX owns Figma; PM approves tokens and page states before FE final styling. Design mobile and desktop for public and both admin roles; use Bahasa Indonesia. No new features hidden in mockups.
| Screen group | Required components/states |
|---|---|
| Home | navigation, search entry, agenda, links to directory; no-account access |
| Mosque directory/profile | city/name filter, cards/logo, empty, pagination, schedule/archive, map/contact if public |
| Event directory/detail | date/city/category/search, poster, speaker/time WITA, status badge; canceled banner, empty/reset |
| Auth | login, signup, password reset, email status, field errors, disabled/loading |
| Organizer profile/onboarding | profile fields per approved dictionary, logo, single organization |
| Verification | KTP and SK upload, privacy notice, map pin input mock, missing/invalid evidence, pending/verified/rejected/suspended, rejection reason |
| Event admin | list/create/edit, category multi-select, poster, draft/publish eligibility, cancel/delete distinction, validation and confirmation |
| Super Admin | organization and verification list/detail, private document review, approve/reject reason, moderation and category/account screens |
| System | empty/error/success/403/404/419/500, accessible focus, labels, navigation, mobile tables |

Handoff checklist: frame ID/link, desktop/mobile, token values, component variants, field keys mapped to approved route contract, empty/errors, keyboard focus, long text/wrapping, acceptance screenshot. Elephant E-05 now approves GEO behavior and radius; the current Blade UI is interim under E-06A. FE should preserve existing screens and reusable components until final redesign, then repeat visual regression and human UAT.
