# KajianKami UI page and route inventory

## Perubahan per 26 Desember 2026

- `/` memakai [Serambi](UI_UX_Redesign_Handoff.md) pada staging. Tamu melihat Masuk dan Daftar. Akun aktif mendapat tautan verifikasi atau dasbor sesuai status. Ajakan mendaftar hilang setelah masuk.
- `/kajian` memakai nama masjid pada kartu. Di `/masjid/{slug}` pemateri menjadi judul kartu kegiatan, dengan judul kajian sebagai cadangan. Detail publik mempertahankan topik. Dua halaman detail memuat komponen peta.
- `/admin/organizer` dan `/admin/verification` memakai nama lengkap kedua bukti. `/admin/events/create` mengisi kontak dan peta dari profil. Formulir edit menampilkan peringatan untuk kegiatan terbit.
- `/super-admin/users` dan `/super-admin/events` memakai baris ringkas serta dialog. Halaman kategori tetap pada tata letak sebelumnya. Super Admin juga dapat memoderasi dari direktori dan detail kajian.
- Nama berkas pada inventaris di bawah merujuk gambar lama. Dua bukti terbaru hanya mencakup beranda.

## Inventaris rute dan rujukan gambar awal

**18 Desember 2026 WITA.** Source: running Blade implementation, `routes/web.php`, Fortify views, E-01–E-03 final contract and E-05 addition. The current UI is the E-06A interim baseline. Each pictured page has a desktop 1440×900 and mobile 390×844 full-page PNG in [`Current_UI_Screenshots/README.md`](Current_UI_Screenshots/README.md). The suffixes below identify both `-desktop.png` and `-mobile.png`.

| Role / page | GET route (named route) | Blade template | Screenshot ID | Main interaction |
|---|---|---|---|---|
| Pengunjung: beranda | `/` (`home`) | `public/home` | `home` | Open mosque/event directories and upcoming event |
| Pengunjung: direktori masjid | `/masjid` (`mosques.index`) | `public/mosques/index` | `mosques-index`, `mosques-geo`, `mosques-empty` | GET q/province/city/GEO, reset, pagination |
| Pengunjung: profil masjid | `/masjid/{slug}` (`mosques.show`) | `public/mosques/show` | `mosques-show` | Public profile, eligible event links, guarded logo/contact/map |
| Pengunjung: direktori kajian | `/kajian` (`events.index`) | `public/events/index` | `events-index`, `events-geo`, `events-invalid-filter` | GET q/province/city/category/date/GEO, reset, pagination |
| Pengunjung: detail kajian | `/kajian/{slug}` (`events.show`) | `public/events/show` | `events-show` | Eligible details, poster, ICS, WhatsApp share, maps/online link |
| Pengunjung/penyelenggara: masuk | `/login` (`login`, Fortify) | `auth/login` | `login` | Email, password, remember, reset/register links |
| Pengunjung: daftar penyelenggara | `/register` (`register`, Fortify) | `auth/register` | `register` | Name/email/password/confirmation; organizer role fixed on server |
| Pengunjung: minta reset | `/forgot-password` (`password.request`, Fortify) | `auth/forgot-password` | `forgot-password` | Email reset link |
| Pemegang tautan: reset password | `/reset-password/{token}` (`password.reset`, Fortify) | `auth/reset-password` | `reset-password` | Token/email/new password/confirmation; synthetic token redacted in screenshot index |
| Penyelenggara belum verifikasi email | `/email/verify` (`verification.notice`, Fortify) | `auth/verify-email` | `verify-email` | Resend verification, logout |
| Penyelenggara: dashboard | `/admin` (`admin.dashboard`) | `admin/dashboard` | `admin-dashboard` | Counts and navigation |
| Penyelenggara: profil | `/admin/organizer` (`admin.organizer.show`) | `admin/organizer` | `admin-organizer` | Create/update profile; private evidence and logo upload |
| Penyelenggara: verifikasi | `/admin/verification` (`admin.verification.show`) | `admin/verification` | `admin-verification` | Submit synthetic evidence, coordinates/maps; state and reason |
| Penyelenggara: kegiatan | `/admin/events` (`admin.events.index`) | `admin/events/index` | `admin-events-index` | Draft/list, create, pagination |
| Penyelenggara: buat kegiatan | `/admin/events/create` (`admin.events.create`) | `admin/events/form` | `admin-events-create` | Validated draft form, categories, poster, alternate coordinates |
| Penyelenggara: detail kegiatan | `/admin/events/{event}` (`admin.events.show`) | `admin/events/show` | `admin-events-show`, `admin-events-draft` | Policy-gated edit/publish/unpublish/delete/status actions |
| Penyelenggara: edit kegiatan | `/admin/events/{event}/edit` (`admin.events.edit`) | `admin/events/form` | `admin-events-edit` | Validated update with old values and WITA datetime |
| Super Admin: dashboard | `/super-admin` (`super.dashboard`) | `super/dashboard` | `super-dashboard` | Counts and navigation |
| Super Admin: antrean verifikasi | `/super-admin/organizers` (`super.organizers.index`) | `super/organizers/index` | `super-organizers-index` | Pending submitted organizations; review link |
| Super Admin: review organisasi | `/super-admin/organizers/{organizer}` (`super.organizers.show`) | `super/organizers/show` | `super-organizers-show` | Private document links; approve/reject/suspend/restore by state |
| Super Admin: moderasi kegiatan | `/super-admin/events` (`super.events.index`) | `super/events/index` | `super-events-index` | Hide with reason/unhide, pagination |
| Super Admin: kategori | `/super-admin/categories` (`super.categories.index`) | `super/categories/index` | `super-categories-index` | Add, rename, activate/deactivate, pagination |
| Super Admin: akun | `/super-admin/users` (`super.users.index`) | `super/users/index` | `super-users-index` | Deactivate with reason/reactivate, pagination |
| Semua role: 403 | Wrong-role protected GET | `errors/403` | `error-403` | Live 403 response |
| Semua role: 404 | Unknown/ineligible resource | `errors/404` | `error-404` | Live 404 response |
| Semua role: 419 | Invalid/expired CSRF | `errors/419` | `error-419-template` | Rendered Blade template; CSRF behavior tested separately |
| Semua role: 500 | Unexpected server error | `errors/500` | `error-500-template` | Blade template render only; no runtime fault induced |
| Local/testing only: previews | `/ui-preview`, `/ui-preview/organizer`, `/ui-preview/super-admin` | `ui-preview`, `ui-preview-organizer`, `ui-preview-super-admin` | matching IDs | Component/state specimens; not product routes |

## Non-page route and delivery inventory

- Fortify POST/PATCH actions: login, logout, register, reset link/password, verification resend/confirm. Preserve Fortify throttling, active-account and email-verification gates.
- Organizer writes: profile POST/PATCH, verification POST, event POST/PATCH/DELETE, publish/unpublish/status PATCH. Super Admin writes: approve/reject/suspend/restore, hide/unhide, category POST/PATCH, user status PATCH. These redirect to the pages above; they are not separate visual pages.
- Media/ICS responses: `media.logo`, `media.poster`, `events.ics`, `admin.media.logo`, `admin.media.poster`, `admin.verification.document`, `super.media.logo`, `super.media.poster`, `super.organizers.document`. Preserve eligibility, tenant checks, private delivery and cache headers; they are not page templates.
- `foundation.blade.php` is a legacy foundation specimen, not routed. The three `/ui-preview` routes exist only in `local`/`testing`.

## Interaction inventory

| Interaction | Implementation | Design dependency |
|---|---|---|
| Directory filtering | Blade GET forms; server validation, query preservation, 12/page | Keep keys, reset and visible feedback |
| GEO | `x-ui.geo-filter`, `resources/js/geo.js`; click requests browser position, hidden coordinate pair and 1/5/10/25 km; server Haversine | Keep permission denied fallback, status live region, pairing and nearest labels |
| Forms | Blade POST + CSRF, method spoofing, Form Requests/Fortify, `old()` and error bag | Keep name attributes, multipart encoding, field errors and PRG success |
| Auth | Fortify session flows, verified-email and active-user middleware | Keep protected redirects, status/error messaging and password reset |
| State actions | Policy-gated controls on event detail and Super Admin review/moderation | Keep allowed transitions and mandatory reason fields |
| Media/share | Guarded route URLs, ICS download and external WhatsApp link | Keep current eligibility and no public evidence exposure |

The screenshots show a representative populated synthetic state, plus empty/invalid filter/GEO variants. They do not imply every state has a dedicated screenshot. See `UI_State_Matrix.md` for the complete state checklist.
