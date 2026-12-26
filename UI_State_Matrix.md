# KajianKami UI state matrix

## Kondisi tambahan per 26 Desember 2026

| Kondisi | Respons |
|---|---|
| Izin lokasi ditolak | Tampilkan status dan pertahankan filter kota. Tidak ada input koordinat manual yang terlihat. |
| Masjid tanpa titik | Data tetap dapat ditemukan melalui wilayah jika memenuhi syarat publik. Jarak membutuhkan titik yang tersedia. |
| Pengurus belum memverifikasi email | Tautan verifikasi tersedia. Pengguna bisa meminta tautan baru atau keluar. |
| Kontak disalin dari profil | Kontak awal masih dapat diedit dan tidak otomatis dibagikan. |
| Kegiatan disembunyikan | Setelah tindakan dari detail, arahkan ke direktori. Pengunjung tidak dapat membuka detail maupun poster tersembunyi. |
| Peta tidak memiliki kueri yang dapat dipakai | Komponen mempertahankan tautan bila URL tersedia tanpa memaksakan iframe. |
| Pengunjung sudah masuk | Blok ajakan tamu tidak tampil. Header menyesuaikan peran. |

## Matriks awal

**18 Desember 2026 WITA.** `Live` means the current Blade/runtime has a visible variant. `Contract` means the backend/HTTP behavior exists and redesign must give it a visual treatment. `Design gap` means the final designer must specify the state; the preparation phase does not implement it.

| Page group | Normal | Empty | Loading | Error | Success | Unauthorized | Disabled/blocked |
|---|---|---|---|---|---|---|---|
| Home | Live counts and upcoming cards | Live no-upcoming copy | Document navigation only; design gap for skeleton | 500 template | — | Public | — |
| Mosque directory/profile | Live cards, filters, pagination, GEO distance, public detail | Live `Masjid tidak ditemukan`; profile event list empty | GEO `Meminta izin…` text live; GET navigation native | Live invalid-filter alert; missing/ineligible 404 | GEO coordinates-filled status live | Public | Device location unavailable/denied uses city fallback |
| Event directory/detail | Live cards, filters, WITA/status labels, distance, detail/share/ICS | Live `Kajian tidak ditemukan` | GEO request text live; GET navigation native | Live invalid-filter alert; missing/hidden/draft 404 | GEO coordinates-filled status live | Public | Online-only events excluded from physical GEO; unavailable media guarded |
| Login/register/reset | Live Fortify forms | — | Native submit; spinner design gap | Live error bag/field errors, invalid credentials/reset token | Live session status/redirect | Protected destinations redirect login | Inactive account denied; submit-button disabled/loading design gap |
| Email verification | Live verification notice, resend, logout | — | Native submit | Invalid/expired link handled by Fortify | Live `verification-link-sent` alert; verified redirect | Guest redirect | Business dashboard blocked until verified |
| Organizer dashboard/profile | Live counts/profile form | Live no-organization path | Native submit | Live field errors; wrong role 403 | Live flash status | Guest login redirect; other role 403; foreign tenant 404 | Suspended read-only contract; inactive account denied |
| Organizer verification | Live pending/verified/rejected/suspended status and reason | Live no-profile empty state | Native submit | Live evidence error and field errors | Live submitted flash/waiting notice | Guest login redirect; other role 403 | Submit form only pending/rejected and not already submitted; suspended read-only |
| Organizer event list/create/edit/detail | Live list, draft form, preview, policy-gated actions/status | Live `Belum ada kegiatan` | Native submit | Live field errors; invalid transition 403; foreign resource 404 | Live flash on create/update/state | Guest login redirect; other role 403; foreign tenant 404 | Publish/edit/status/delete controls gated by Policy/state; no independent disabled-button copy |
| Super Admin dashboard/queue/review | Live counts, submitted queue, reason actions, private links | Live `Tidak ada pengajuan` | Native submit | Invalid/review-stale transitions and private-media denial | Live review flash | Guest login redirect; organizer 403 | Buttons/forms shown by verification state; reasons required |
| Super Admin moderation/categories/users | Live lists and forms, activation/moderation controls | Live moderation empty; other lists can have zero cards | Native submit | Validation/error bag; forbidden self/Super Admin status | Live action flash | Guest login redirect; organizer 403 | Hide/deactivate need reason; category inactive state; self/Super Admin status prohibited |
| System errors | 403/404/419/500 Blade templates | — | — | Live 403/404 screenshots; rendered 419/500 specimens | — | 403 wrong role, 404 private/hidden resource, 419 CSRF | No actions beyond return-home link |

## State design requirements

1. Preserve server authority. Hiding or disabling a control is visual feedback only; Policies, Form Requests and middleware remain the enforcement point.
2. Specify keyboard focus, label and error association, long Indonesian copy, mobile wrapping, 390 px and desktop for each final component variant.
3. Add deliberate visual feedback for native form submission and slow navigation if approved, without making it a prerequisite for backend validation or assuming an async API.
4. Keep GEO permission prompting on explicit click. Denial/unavailable must leave city filtering usable; `aria-live` text must remain understandable.
5. Test status combinations: pending submitted/unsubmitted, rejected with reason, verified, suspended; draft/published, visible/hidden, scheduled/postponed/canceled/completed; active/inactive account and category. Public detail for canceled remains accessible if otherwise eligible.
6. Repeat 403/404/419/500 and field-error visual regression after final redesign. The 419 and 500 screenshots here are template renders, not proof of live failure paths.
