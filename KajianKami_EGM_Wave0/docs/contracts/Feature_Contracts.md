# KajianKami — Final Feature Contracts

Elephant approved `Elephant_Final_Contract_E01_E02_E03.md` v1.0. That root file is normative for every field, transition, route, form, media rule and HTTP response. The module summary below maps the final contract to the MVP without changing it.

| Module | Inputs and outputs | Mandatory server invariants |
|---|---|---|
| AUTH / FR-01 | Fortify registration, login/logout, reset and email verification; local mail sandbox. | Registration creates `organizer_admin` only. Email lowercase, password hash, active/verified account, session/CSRF/throttle. Super Admin via secure interactive Artisan command. Resend only when production credentials/domain approved. |
| ORG / FR-02/09 | One owner profile using exact E-01 organizer fields, logo and optional public contact. | `user_id` and slug server-controlled, unique and immutable. Protected field/evidence changes invalidate current approval as E-02 states. Suspended read-only. |
| VER | Synthetic KTP/SK, Google Maps URL and coordinate pair, submit/review/reject/approve/suspend/restore. | KTP/SK private, exact E-03 MIME/size checks, owner/reviewer-only streaming. Queue only submitted pending profiles. Reason and concurrency checks. No real documents before E-04. |
| EVENT / FR-03/04 | Owner draft/create/edit, poster, category pivot, publish/unpublish, execution state, soft delete. | Owner from session; publish only verified; exact mode/location and status transitions; immutable slug, independent moderation. Inactive category cannot be newly attached. |
| DIRECTORY / FR-05–08 + E-05 GEO | Public home, mosque/event lists/detail, GET filters, 12 per page, WITA dates and labels; optional browser/manual coordinates, 1/5/10/25 km radius and Haversine nearest-first results. | Shared eligibility scopes for list/detail/media/count/share; no draft/hidden/deleted/suspended/inactive owner leakage. Preserve GET filters. Event alternate coordinates override organizer coordinates; online-only events excluded from physical GEO. Denied browser permission leaves manual/city fallback. |
| SUPER ADMIN / FR-10 | Verification, event moderation, categories and organizer-account activation. | Role policy, reason where required, protected structured logs without sensitive payload. No self/other-super-admin deactivation through MVP route. No hard deletion. |
| MEDIA | Controlled logo/poster and private evidence streaming. | No public symlink; `/storage/` direct 404; current visibility check; no-store; random names and safe MIME/extension/size; coordinate DB/file failures. |
| P1 sharing/calendar/statistics | Canonical event URL, WhatsApp share link, guarded ICS download and dashboard counts. | ICS and counts reuse current public eligibility; no private contact or evidence is included. |

The exact route names and form keys are in `Route_Form_Contract.md`, copied from E-03. The exact status/HTTP rules are in `State_Transition_Matrix.md` and `RBAC_Matrix.md`, copied from E-02. `Data_Dictionary.md` is the canonical E-01 field dictionary. This mapping introduces no additional domain table or product rule.
