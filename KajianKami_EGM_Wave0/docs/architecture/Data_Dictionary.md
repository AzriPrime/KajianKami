# KajianKami — Final Data Dictionary

Source: approved root Elephant_Final_Contract_E01_E02_E03.md v1.0. This E-01 text is normative and matches ERD.dbml; SQL CHECKs and expression indexes are implemented in the migration.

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

**E-05 addition (18 Desember 2026):** `events.latitude decimal(9,6) NULL CHECK -90..90` and `events.longitude decimal(9,6) NULL CHECK -180..180` form a nullable pair with a database pair constraint. They are alternate physical event coordinates; when absent, public GEO uses the organizer's verified coordinate pair. No new domain table. Source: `Elephant_Decision_E05_GEO_2026-12-18.md` at repository root.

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
