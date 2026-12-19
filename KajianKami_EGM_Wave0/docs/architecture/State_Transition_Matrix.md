# KajianKami — Final State Transition Matrix

Source: approved root Elephant_Final_Contract_E01_E02_E03.md v1.0. This E-02 text is normative.

## E-02 — State transitions and authorization

Use authenticated server ownership, Policies/Gates, default deny, transactional state changes with concurrency protection. Anonymous Jamaah no account. Active, email-verified organizer admins only for business dashboard. Super Admin cannot be created through registration. All role/status/reviewer/owner fields server-controlled.

### Organizer verification
| From | To | Actor / condition |
|---|---|---|
| pending | verified | Super Admin; submitted, complete evidence and manual review |
| pending | rejected | Super Admin; submitted; reason mandatory |
| rejected | pending | Owner resubmits complete evidence |
| verified | pending | System when protected profile/evidence changes |
| verified | suspended | Super Admin; reason mandatory |
| suspended | verified | Super Admin after review of complete evidence |

New profile pending, submitted_at NULL. Owner may submit pending complete profile; set submitted_at. Queue only pending with submitted_at. For changes to evidence or protected fields while pending, invalidate submission and require resubmission. Rejected owner may correct data then explicitly resubmit. Verified changes to name/type/address/province/city/district/coordinates/maps/KTP/SK trigger pending, clear active approval and submission metadata, hide public content until resubmission and approval. Description/logo/contact/public flag changes do not trigger re-verification. Slug never changes. Verified_by/at reflect current approval, not historical audit. Rejection and suspension notes retained for owner display until next relevant action; protected log records transition actor/time/reason. Review updates must not approve stale submissions. Suspended organizer read-only dashboard, own evidence and reasons; no profile, evidence or event mutations. Account inactive: deny login and subsequent authenticated access, revoke sessions where supported, hide content. Super Admin may deactivate/reactivate organizer accounts, not self or other Super Admin accounts through this MVP endpoint. Reason mandatory for deactivation. No hard deletion.

### Events
- Owner active and verified: draft -> published if complete; published -> draft (unpublish). Owner cannot change moderation status. Hidden stays hidden across edits/unpublish/republish. Set published_at when publishing; clear when unpublishing.
- Pending/rejected owners may create/edit their own drafts, but cannot publish or modify published events while not verified. Suspended owners read-only. Verified owners may edit published events directly with validation, no new approval.
- Execution transitions: scheduled -> postponed/canceled/completed; postponed -> scheduled (new schedule required)/canceled. Completed allowed only when start time reached. Canceled/completed terminal for execution state, no reopen; new event instead. Rescheduling scheduled events allowed with valid dates; retain slug. Explicit status actions, not mass assignment. For pending/rejected owners only draft event actions permitted. For suspended no mutation.
- Soft delete only owner, subject to account/organization permissions above; no restore UI or endpoint. Super Admin moderates rather than deletes. Soft-deleted records inaccessible through normal routes; slug not reusable.
- Super Admin hide/unhide; hide reason mandatory. Unhide changes moderation only; does not publish or restore organizer. Record moderation actor/time and reason. Reject/suspend/deactivate reasons mandatory. Other transitions forbidden.
- Public organizer eligible only when verified and owner account active. Public event eligible only when organizer eligible AND published AND visible AND deleted_at IS NULL. Reuse same scope for lists, detail, media, counts, share/ICS. Upcoming = scheduled with starts_at >= now. Postponed separate labeled state; archive = past scheduled, completed or canceled. Canceled detail remains accessible at original URL if eligible. No automatic completion assumed.
- Category management Super Admin only; deactivate/reactivate through update, preserve history.
- Private KTP/SK: owner or authorized Super Admin only. No unrelated tenant access.

### HTTP behavior
Unauthenticated private request -> login redirect; wrong role -> 403; foreign tenant resource -> 404; nonexistent or publicly ineligible resource -> 404; invalid input -> validation error redirect; invalid CSRF -> 419. Denied state transition -> 403 if forbidden actor/state, validation error for invalid data. No mutation on failure. Public forms use GET and no authentication. Server-side checks required even if UI hides controls.
