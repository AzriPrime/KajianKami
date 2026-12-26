# Current UI screenshots — synthetic local baseline

## Bukti Serambi pada staging 8098 · 26 Desember 2026 WITA

| Beranda | Ukuran viewport | Berkas halaman penuh |
|---|---|---|
| [Desktop](serambi-staging-desktop.png) | 1440 × 1000 | 1440 × 1842 piksel |
| [Ponsel](serambi-staging-mobile.png) | 390 × 1000, skala 2 | 780 × 4216 piksel |

Gambar ini diambil sebagai tamu. Nama masjid merujuk data publik, jadwal dan pemateri berupa contoh. Gambar profil dapat berupa ilustrasi regional. Gunakan [panduan laporan](../Handoff_Agen_Penulis_Laporan.md) untuk keterangan gambar.

## Arsip awal · 18 Desember 2026

Captured at 1440×900 desktop and 390×844 mobile against isolated audit Compose on 18 Desember 2026 WITA. Full-page PNGs. Fixture accounts and content use `@example.test` and synthetic labels; the generated password and reset token were held only in process memory.
The 419 and 500 images are rendered Blade templates; no runtime fault was induced. 403 and 404 are live HTTP responses. These images record the interim E-06A UI, not approved final design.

| Page | Viewport | Path/state | HTTP | Screenshot | Note |
|---|---|---|---:|---|---|
| home | desktop | / | 200 | [home-desktop.png](home-desktop.png) |  |
| mosques-index | desktop | /masjid | 200 | [mosques-index-desktop.png](mosques-index-desktop.png) |  |
| mosques-show | desktop | /masjid/masjid-contoh-sintetis-makassar | 200 | [mosques-show-desktop.png](mosques-show-desktop.png) |  |
| events-index | desktop | /kajian | 200 | [events-index-desktop.png](events-index-desktop.png) |  |
| events-show | desktop | /kajian/kajian-desain-sintetis-makassar | 200 | [events-show-desktop.png](events-show-desktop.png) |  |
| mosques-geo | desktop | /masjid?near_lat=-5.147665&near_lon=119.432732&radius=5 | 200 | [mosques-geo-desktop.png](mosques-geo-desktop.png) |  |
| events-geo | desktop | /kajian?near_lat=-5.147665&near_lon=119.432732&radius=5 | 200 | [events-geo-desktop.png](events-geo-desktop.png) |  |
| mosques-empty | desktop | /masjid?q=tidak-ada-hasil-desain | 200 | [mosques-empty-desktop.png](mosques-empty-desktop.png) |  |
| events-invalid-filter | desktop | /kajian?radius=3&near_lat=-5.1&near_lon=119.4 | 200 | [events-invalid-filter-desktop.png](events-invalid-filter-desktop.png) |  |
| login | desktop | /login | 200 | [login-desktop.png](login-desktop.png) |  |
| register | desktop | /register | 200 | [register-desktop.png](register-desktop.png) |  |
| forgot-password | desktop | /forgot-password | 200 | [forgot-password-desktop.png](forgot-password-desktop.png) |  |
| reset-password | desktop | /reset-password/{synthetic-token}?email=synthetic@example.test | 200 | [reset-password-desktop.png](reset-password-desktop.png) |  |
| ui-preview | desktop | /ui-preview | 200 | [ui-preview-desktop.png](ui-preview-desktop.png) |  |
| ui-preview-organizer | desktop | /ui-preview/organizer | 200 | [ui-preview-organizer-desktop.png](ui-preview-organizer-desktop.png) |  |
| ui-preview-super-admin | desktop | /ui-preview/super-admin | 200 | [ui-preview-super-admin-desktop.png](ui-preview-super-admin-desktop.png) |  |
| error-404 | desktop | /halaman-tidak-ada-desain | 404 | [error-404-desktop.png](error-404-desktop.png) |  |
| error-419-template | desktop | rendered Blade template | template | [error-419-template-desktop.png](error-419-template-desktop.png) | CSRF behavior verified in regression; no runtime fault induced |
| error-500-template | desktop | rendered Blade template | template | [error-500-template-desktop.png](error-500-template-desktop.png) | No runtime fault induced |
| admin-dashboard | desktop | /admin | 200 | [admin-dashboard-desktop.png](admin-dashboard-desktop.png) |  |
| admin-organizer | desktop | /admin/organizer | 200 | [admin-organizer-desktop.png](admin-organizer-desktop.png) |  |
| admin-verification | desktop | /admin/verification | 200 | [admin-verification-desktop.png](admin-verification-desktop.png) |  |
| admin-events-index | desktop | /admin/events | 200 | [admin-events-index-desktop.png](admin-events-index-desktop.png) |  |
| admin-events-create | desktop | /admin/events/create | 200 | [admin-events-create-desktop.png](admin-events-create-desktop.png) |  |
| admin-events-show | desktop | /admin/events/10 | 200 | [admin-events-show-desktop.png](admin-events-show-desktop.png) |  |
| admin-events-edit | desktop | /admin/events/10/edit | 200 | [admin-events-edit-desktop.png](admin-events-edit-desktop.png) |  |
| admin-events-draft | desktop | /admin/events/11 | 200 | [admin-events-draft-desktop.png](admin-events-draft-desktop.png) |  |
| error-403 | desktop | /super-admin | 403 | [error-403-desktop.png](error-403-desktop.png) |  |
| verify-email | desktop | /email/verify | 200 | [verify-email-desktop.png](verify-email-desktop.png) |  |
| super-dashboard | desktop | /super-admin | 200 | [super-dashboard-desktop.png](super-dashboard-desktop.png) |  |
| super-organizers-index | desktop | /super-admin/organizers | 200 | [super-organizers-index-desktop.png](super-organizers-index-desktop.png) |  |
| super-organizers-show | desktop | /super-admin/organizers/12 | 200 | [super-organizers-show-desktop.png](super-organizers-show-desktop.png) |  |
| super-events-index | desktop | /super-admin/events | 200 | [super-events-index-desktop.png](super-events-index-desktop.png) |  |
| super-categories-index | desktop | /super-admin/categories | 200 | [super-categories-index-desktop.png](super-categories-index-desktop.png) |  |
| super-users-index | desktop | /super-admin/users | 200 | [super-users-index-desktop.png](super-users-index-desktop.png) |  |
| home | mobile | / | 200 | [home-mobile.png](home-mobile.png) |  |
| mosques-index | mobile | /masjid | 200 | [mosques-index-mobile.png](mosques-index-mobile.png) |  |
| mosques-show | mobile | /masjid/masjid-contoh-sintetis-makassar | 200 | [mosques-show-mobile.png](mosques-show-mobile.png) |  |
| events-index | mobile | /kajian | 200 | [events-index-mobile.png](events-index-mobile.png) |  |
| events-show | mobile | /kajian/kajian-desain-sintetis-makassar | 200 | [events-show-mobile.png](events-show-mobile.png) |  |
| mosques-geo | mobile | /masjid?near_lat=-5.147665&near_lon=119.432732&radius=5 | 200 | [mosques-geo-mobile.png](mosques-geo-mobile.png) |  |
| events-geo | mobile | /kajian?near_lat=-5.147665&near_lon=119.432732&radius=5 | 200 | [events-geo-mobile.png](events-geo-mobile.png) |  |
| mosques-empty | mobile | /masjid?q=tidak-ada-hasil-desain | 200 | [mosques-empty-mobile.png](mosques-empty-mobile.png) |  |
| events-invalid-filter | mobile | /kajian?radius=3&near_lat=-5.1&near_lon=119.4 | 200 | [events-invalid-filter-mobile.png](events-invalid-filter-mobile.png) |  |
| login | mobile | /login | 200 | [login-mobile.png](login-mobile.png) |  |
| register | mobile | /register | 200 | [register-mobile.png](register-mobile.png) |  |
| forgot-password | mobile | /forgot-password | 200 | [forgot-password-mobile.png](forgot-password-mobile.png) |  |
| reset-password | mobile | /reset-password/{synthetic-token}?email=synthetic@example.test | 200 | [reset-password-mobile.png](reset-password-mobile.png) |  |
| ui-preview | mobile | /ui-preview | 200 | [ui-preview-mobile.png](ui-preview-mobile.png) |  |
| ui-preview-organizer | mobile | /ui-preview/organizer | 200 | [ui-preview-organizer-mobile.png](ui-preview-organizer-mobile.png) |  |
| ui-preview-super-admin | mobile | /ui-preview/super-admin | 200 | [ui-preview-super-admin-mobile.png](ui-preview-super-admin-mobile.png) |  |
| error-404 | mobile | /halaman-tidak-ada-desain | 404 | [error-404-mobile.png](error-404-mobile.png) |  |
| error-419-template | mobile | rendered Blade template | template | [error-419-template-mobile.png](error-419-template-mobile.png) | CSRF behavior verified in regression; no runtime fault induced |
| error-500-template | mobile | rendered Blade template | template | [error-500-template-mobile.png](error-500-template-mobile.png) | No runtime fault induced |
| admin-dashboard | mobile | /admin | 200 | [admin-dashboard-mobile.png](admin-dashboard-mobile.png) |  |
| admin-organizer | mobile | /admin/organizer | 200 | [admin-organizer-mobile.png](admin-organizer-mobile.png) |  |
| admin-verification | mobile | /admin/verification | 200 | [admin-verification-mobile.png](admin-verification-mobile.png) |  |
| admin-events-index | mobile | /admin/events | 200 | [admin-events-index-mobile.png](admin-events-index-mobile.png) |  |
| admin-events-create | mobile | /admin/events/create | 200 | [admin-events-create-mobile.png](admin-events-create-mobile.png) |  |
| admin-events-show | mobile | /admin/events/10 | 200 | [admin-events-show-mobile.png](admin-events-show-mobile.png) |  |
| admin-events-edit | mobile | /admin/events/10/edit | 200 | [admin-events-edit-mobile.png](admin-events-edit-mobile.png) |  |
| admin-events-draft | mobile | /admin/events/11 | 200 | [admin-events-draft-mobile.png](admin-events-draft-mobile.png) |  |
| error-403 | mobile | /super-admin | 403 | [error-403-mobile.png](error-403-mobile.png) |  |
| verify-email | mobile | /email/verify | 200 | [verify-email-mobile.png](verify-email-mobile.png) |  |
| super-dashboard | mobile | /super-admin | 200 | [super-dashboard-mobile.png](super-dashboard-mobile.png) |  |
| super-organizers-index | mobile | /super-admin/organizers | 200 | [super-organizers-index-mobile.png](super-organizers-index-mobile.png) |  |
| super-organizers-show | mobile | /super-admin/organizers/12 | 200 | [super-organizers-show-mobile.png](super-organizers-show-mobile.png) |  |
| super-events-index | mobile | /super-admin/events | 200 | [super-events-index-mobile.png](super-events-index-mobile.png) |  |
| super-categories-index | mobile | /super-admin/categories | 200 | [super-categories-index-mobile.png](super-categories-index-mobile.png) |  |
| super-users-index | mobile | /super-admin/users | 200 | [super-users-index-mobile.png](super-users-index-mobile.png) |  |
