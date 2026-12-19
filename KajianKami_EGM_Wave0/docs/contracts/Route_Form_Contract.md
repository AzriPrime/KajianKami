# KajianKami — Final Route and Form Contract

Source: approved root Elephant_Final_Contract_E01_E02_E03.md v1.0. This E-03 text is normative.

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

**E-05 additive GET/form contract (18 Desember 2026):** `/masjid` and `/kajian` accept optional paired `near_lat` (-90..90), `near_lon` (-180..180), and `radius` (1, 5, 10, 25 km; default 10 with coordinates). They combine with existing GET filters and pagination. Organizer event create/update also accept optional paired `latitude`/`longitude` for an alternate physical location; absent pair uses organizer coordinates for GEO. Existing named routes stay unchanged.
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

### Technical preview routes implemented

The approved public and business route names above remain unchanged. The following authenticated routes serve draft/review logo and poster previews from the private media disk with `private, no-store` and `nosniff` headers. Owner routes require verified organizer login and enforce tenant ownership; reviewer routes require Super Admin login.

| Method | URI | Name |
|---|---|---|
| GET | /admin/media/logo | admin.media.logo |
| GET | /admin/media/poster/{event} | admin.media.poster |
| GET | /super-admin/media/logo/{organizer} | super.media.logo |
| GET | /super-admin/media/poster/{event} | super.media.poster |

P1 after the approved P0 contract: `GET /kajian/{slug}/kalender.ics` (`events.ics`) downloads an iCalendar file only for currently public-eligible events. The public detail also exposes the canonical URL through WhatsApp sharing. These do not alter any E-03 route.
