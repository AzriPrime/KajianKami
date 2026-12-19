# KajianKami — Elephant Final Contract E-01 / E-02 / E-03

Version 1.0 — 14 December 2026. Effective upon Elephant submitting this document as approval to Codex. This is a self-contained specification, not a reference to another chat. Preserve existing implementation and locked ADRs. Root: `D:\Azri\TUGAS\LSV\KajianKami`.

## E-01 — Schema

PostgreSQL 18; exactly five domain tables. Laravel technical tables allowed. All IDs bigint identity primary keys unless noted. All timestamps below are timestamptz; UTC storage, Asia/Makassar input/output. `created_at` and `updated_at` NOT NULL default CURRENT_TIMESTAMP, application maintains updated_at. Fields marked `?` nullable default NULL; others NOT NULL. No implicit defaults unless specified. All FK ON DELETE RESTRICT. No hard-delete domain endpoints. No payment fields or separate NIK field.

### users
| Field | Type | Constraint/default |
|---|---|---|
| id | bigint | PK identity |
| name | varchar(150) | required |
| email | varchar(255) | unique, lowercase normalized; DB check lowercase |
| password | varchar(255) | hash only |
| role | varchar(30) | default organizer_admin; CHECK organizer_admin,super_admin |
| is_active | boolean | true |
| email_verified_at | timestamptz? | NULL |
| remember_token | varchar(100)? | NULL |
| created_at | timestamptz | current timestamp |
| updated_at | timestamptz | current timestamp |

### organizers
| Field | Type | Constraint/default |
|---|---|---|
| id | bigint | PK identity |
| user_id | bigint | FK users, unique, immutable |
| name | varchar(200) | required |
| slug | varchar(255) | unique, immutable, never reused |
| type | varchar(30) | CHECK masjid,majelis_taklim,komunitas |
| description | text? | NULL |
| province | varchar(100) | required |
| city | varchar(100) | required |
| district | varchar(100)? | NULL |
| address | text | required |
| contact | varchar(100)? | NULL |
| is_contact_public | boolean | false |
| logo_path | varchar(255)? | NULL |
| latitude | decimal(9,6)? | CHECK -90..90 |
| longitude | decimal(9,6)? | CHECK -180..180 |
| google_maps_url | text? | NULL |
| ktp_path | varchar(255)? | private |
| sk_takmir_path | varchar(255)? | private |
| verification_status | varchar(20) | pending; CHECK pending,verified,rejected,suspended |
| verification_notes | text? | NULL |
| verification_submitted_at | timestamptz? | NULL |
| verified_by | bigint? | FK users |
| verified_at | timestamptz? | NULL |
| created_at | timestamptz | current timestamp |
| updated_at | timestamptz | current timestamp |

One organizer per account for life. Profile required fields are mandatory at creation; evidence and coordinates required at verification submission. Both coordinates must be supplied together. Submission timestamp distinguishes unsubmitted pending profiles from review queue. No social links required for MVP. Owner name comes from users.name; do not invent NIK fields. All organizer types must meet the same existing KTP, SK takmir and mosque-location requirement; do not waive evidence for non-mosque types.

### events
| Field | Type | Constraint/default |
|---|---|---|
| id | bigint | PK identity |
| organizer_id | bigint | FK organizers |
| title | varchar(200) | required |
| slug | varchar(255) | unique, immutable, never reused |
| theme | varchar(200)? | NULL |
| description | text? | NULL |
| speaker | varchar(200)? | NULL |
| starts_at | timestamptz | required |
| ends_at | timestamptz? | CHECK ends_at >= starts_at |
| mode | varchar(20) | offline; CHECK offline,online,hybrid |
| venue | varchar(255)? | NULL |
| map_url | text? | NULL |
| online_url | text? | NULL |
| contact | varchar(100)? | NULL |
| is_contact_public | boolean | false |
| poster_path | varchar(255)? | NULL |
| publication_status | varchar(20) | draft; CHECK draft,published |
| event_status | varchar(20) | scheduled; CHECK scheduled,postponed,canceled,completed |
| moderation_status | varchar(20) | visible; CHECK visible,hidden |
| moderation_notes | text? | NULL |
| moderated_by | bigint? | FK users |
| moderated_at | timestamptz? | NULL |
| published_at | timestamptz? | NULL |
| created_at | timestamptz | current timestamp |
| updated_at | timestamptz | current timestamp |
| deleted_at | timestamptz? | NULL |

Offline requires physical venue; online requires online URL; hybrid requires both. Enforce these on publish and edits to published events; allow incomplete draft location. Dates parsed explicitly in WITA; UTC storage. Slug unchanged on editing or rescheduling.

### categories
| Field | Type | Constraint/default |
|---|---|---|
| id | bigint | PK identity |
| name | varchar(100) | case-insensitive unique (unique index lower(name)) |
| slug | varchar(150) | unique, immutable |
| is_active | boolean | true |
| created_at | timestamptz | current timestamp |
| updated_at | timestamptz | current timestamp |

Deactivate, never hard delete. Inactive categories remain attached historically; cannot be newly attached, including to existing events. Allow retaining an existing inactive association during edits.

### event_categories
`event_id bigint NOT NULL REFERENCES events(id) ON DELETE RESTRICT`, `category_id bigint NOT NULL REFERENCES categories(id) ON DELETE RESTRICT`; composite PK (event_id,category_id). No timestamps required.

### Constraints / indexes
Unique slug per respective table including soft-deleted rows; normalized unique email; unique organizers.user_id. Status and mode checks plus PHP backed enums. Index organizers(city,name), organizers(verification_status,verification_submitted_at), events(organizer_id,starts_at), events(publication_status,moderation_status,starts_at), event_categories(category_id). Validate query plans. Technical tables sessions/password_reset_tokens/migrations allowed. No new domain table for audit: use current-state reviewer fields and structured protected application logs (no sensitive payloads); not a full immutable audit trail.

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

## E-03 — Routes, forms and media

Blade server-rendered; no separate REST API. Named routes exactly below. Fortify owns login/logout/register/reset/email verification; verify email before business dashboard. Password min 8, hashing and throttling per Fortify. Public registration always organizer_admin. Local mail sandbox/log transport; Resend proposed production provider only with approved credentials/domain (do not add paid dependency or expose secrets). Super Admin provisioning through secure Artisan command with interactive secret input, no hardcoded credentials or public signup.

### Public routes
| Method | URI | Name |
|---|---|---|
| GET | / | home |
| GET | /masjid | mosques.index |
| GET | /masjid/{slug} | mosques.show |
| GET | /kajian | events.index |
| GET | /kajian/{slug} | events.show |
| GET | /media/logo/{slug} | media.logo |
| GET | /media/poster/{slug} | media.poster |

### Organizer routes
| Method | URI | Name |
|---|---|---|
| GET | /admin | admin.dashboard |
| GET | /admin/organizer | admin.organizer.show |
| POST | /admin/organizer | admin.organizer.store |
| PATCH | /admin/organizer | admin.organizer.update |
| GET | /admin/verification | admin.verification.show |
| POST | /admin/verification/submit | admin.verification.submit |
| GET | /admin/verification/documents/{type} | admin.verification.document |
| GET | /admin/events | admin.events.index |
| GET | /admin/events/create | admin.events.create |
| POST | /admin/events | admin.events.store |
| GET | /admin/events/{event} | admin.events.show |
| GET | /admin/events/{event}/edit | admin.events.edit |
| PATCH | /admin/events/{event} | admin.events.update |
| DELETE | /admin/events/{event} | admin.events.destroy |
| PATCH | /admin/events/{event}/publish | admin.events.publish |
| PATCH | /admin/events/{event}/unpublish | admin.events.unpublish |
| PATCH | /admin/events/{event}/status | admin.events.status |

### Super Admin routes
| Method | URI | Name |
|---|---|---|
| GET | /super-admin | super.dashboard |
| GET | /super-admin/organizers | super.organizers.index |
| GET | /super-admin/organizers/{organizer} | super.organizers.show |
| PATCH | /super-admin/organizers/{organizer}/approve | super.organizers.approve |
| PATCH | /super-admin/organizers/{organizer}/reject | super.organizers.reject |
| PATCH | /super-admin/organizers/{organizer}/suspend | super.organizers.suspend |
| PATCH | /super-admin/organizers/{organizer}/restore | super.organizers.restore |
| GET | /super-admin/organizers/{organizer}/documents/{type} | super.organizers.document |
| GET | /super-admin/events | super.events.index |
| PATCH | /super-admin/events/{event}/hide | super.events.hide |
| PATCH | /super-admin/events/{event}/unhide | super.events.unhide |
| GET | /super-admin/categories | super.categories.index |
| POST | /super-admin/categories | super.categories.store |
| PATCH | /super-admin/categories/{category} | super.categories.update |
| GET | /super-admin/users | super.users.index |
| PATCH | /super-admin/users/{user}/status | super.users.status |

### Form keys and behavior
- Organizer create/update: name,type,description,province,city,district,address,contact,is_contact_public,logo,latitude,longitude,google_maps_url. Evidence keys ktp,sk_takmir accepted through protected organizer update/verification submit; submit verifies stored or newly provided evidence. Never accept filesystem paths from client. Document type allowlist ktp,sk_takmir.
- Events create/update: title,theme,description,speaker,starts_at,ends_at,mode,venue,map_url,online_url,contact,is_contact_public,poster,category_ids[]. Status action: event_status; starts_at/ends_at when rescheduling postponed. Publish/unpublish no status payload.
- Super Admin rejection/hide/suspend/deactivation: reason; account status: is_active; categories: name,is_active (slug generated server-side). Approval/restore/unhide no arbitrary status payload.
- Fortify standard keys name,email,password,password_confirmation,remember,token as applicable. Normalize email before validation. CSRF, method spoofing PATCH/DELETE, multipart uploads, Form Requests, explicit allowlists. Reject/ignore unauthorized mass-assignment fields without mutation. Validation uses error bag and old() excluding passwords/files/sensitive data. Success redirects to relevant detail/list and flash message in Indonesian. Use POST/Redirect/GET.
- Contact only displayed publicly when explicit flag true; default false, no fallback leaking account email. No public evidence URLs, user IDs or private metadata.
- Pagination: public 12, dashboards 15. GET query keys q,province,city,page for both directories; category,date_from,date_to for events. q searches mosque name or event title/theme/speaker respectively. category uses category slug; date_from/to are inclusive WITA calendar dates, validate ordering. Preserve filters on pagination, reset clears filters. Invalid GET filters show validation feedback without redirect loops.
- Pages: public home, mosque list/detail, event list/detail, upcoming/archive/postponed/canceled labels, empty/reset and error pages; auth login/register/reset/email status; organizer dashboard/profile/verification/events list/create/edit/detail; Super Admin dashboard/organizer queue/detail/documents/events/categories/users. Provisional Blade components when approved Figma unavailable; no claim of visual approval.

### Media
| File | Allowlist | Max | Disk |
|---|---|---|---|
| KTP | JPG/JPEG/PNG | 2 MB | verification |
| SK takmir | PDF/JPG/JPEG/PNG | 5 MB | verification |
| logo | JPG/JPEG/PNG/WebP | 2 MB | media |
| poster | JPG/JPEG/PNG/WebP | 5 MB | media |

Use server-side content/MIME/extension/size checks, random filenames, no executable files, outside public document root. Keep /storage/ direct access disabled. Logo/poster public controllers check current eligibility, return 404 otherwise; use no-store to avoid stale public visibility. For private dashboard previews, use authenticated owner/reviewer-authorized media delivery separate from public route (technical route names may follow conventions and must be documented). Private evidence Cache-Control: private, no-store; no public symlink; attachment delivery safe content type and nosniff. Coordinate DB and filesystem updates: write new file, commit reference, handle failure/cleanup, do not delete existing identity evidence contrary to retention gate. Synthetic evidence only; no real KTP/SK until E-04 approval. No secret/identity material in logs, fixtures or Git.

## Execution mandate

Upon Elephant approval, mark E-01/E-02/E-03 APPROVED; update Decision Register, ERD.dbml, Data Dictionary, RBAC, State Transition Matrix, Route/Form Contract, Feature Contracts, Contract Reconciliation, Elephant Decisions Required and traceability matrix. Preserve prior decisions and all existing work. This file includes a few mechanical clarifications of the earlier review (queue invalidation, form keys, inactive account handling, audit logging limitations, controlled previews, conditional validation); submitting it approves those too. No new domain table, paid feature or new architectural dependency.

Complete Wave 0 on actual root: keep lockfiles, fix Pest warnings without secrets, clean build/smoke/Pest/Playwright/persistence. Then implement migrations, models, factories, synthetic seeders and Wave 1 auth/organization; Wave 2 verification/authorization; Wave 3 events/moderation; Wave 4 public directory; Wave 5 integration, local deployment, security and recovery tests. Run regression per wave. Continue without intermediate PM handoffs. Do not run destructive operations on existing user data. Do not commit/push without explicit approval. Use local Git metadata only if appropriate and preserve existing repo. Document command/exit/test counts and failures.

E-04 remains open: real identity documents, retention/deletion/backup expiry, privacy notice and public go-live blocked. E-05 remains open: nearest search priority/radius/alternate event location; coordinates for verification still required. E-06 remains open: final Figma and NFR method/signoff; provisional UI and local performance probe allowed (3 sec/20 concurrent target). E-07 remains open: remote Git, reviewer and operational handoff. Cloudflare/R2/email production depend on credentials. Isolate these blockers; finish all independent work. Existing P1 share URL/WhatsApp/ICS/statistics after P0 as capacity permits, no P2 expansion. No false test or release claims.

Produce KajianKami_Final_Implementation_Report.md with DONE/PARTIAL/BLOCKED/NOT STARTED/NOT TESTED, actual evidence, changed files, assumptions/decisions and remaining blockers. Local demo readiness is distinct from public release. No need to return to Elephant for every wave. Stop only for genuine blockers that cannot be isolated or when all authorized work is complete.
