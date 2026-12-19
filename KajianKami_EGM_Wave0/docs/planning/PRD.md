# PRD — baseline konsolidasi
Sumber: PRD 29 Oktober bagian 1–6, proposal FR-01–14/NFR-01–10 dan amendemen Elephant. Inventaris berikut bukan penomoran FR baru yang telah disahkan.
| Requirement | Prioritas | Scope |
|---|---|---|
| FR-01 | P0 | Registrasi, login/logout, sesi, reset password; verifikasi email sesuai kontrak auth |
| FR-02 | P0 | Profil satu organisasi, nama, alamat/wilayah, kontak, logo |
| FR-03 | P0 | Create/read/update/soft delete event milik sendiri, upload poster |
| FR-04 | P0 | Draft/publish; scheduled/postponed/canceled/completed terpisah |
| FR-05 | P0 | Direktori masjid menurut kota dan nama |
| FR-06 | P0 | Jadwal mendatang/arsip per masjid |
| FR-07 | P0 | Pencarian judul/tema/pemateri; filter tanggal, kota, kategori |
| FR-08 | P0 | Detail publik, waktu, tempat, pemateri, penyelenggara, status, tautan peta |
| FR-09 | P0 | Ownership server-side, isolasi tenant |
| FR-10 | P0 | Super Admin: akun, organisasi, kategori, moderasi |
| FR-11 | P1 | Share URL/WhatsApp |
| FR-12 | P1 | Ekspor .ics |
| FR-13 | P1 | Statistik dashboard ringkas |
| FR-14 | P2 | Generator poster template |
| VER | P0 | Verifikasi KTP, SK wajib, pin Google Maps, approve/reject/suspend |
| GEO | APPROVED E-05; VERIFIED LOCALLY | Browser/manual coordinates, radius 1/5/10/25 km, Haversine nearest-first, alternate event location, denial fallback; final UX remains E-06 |

PRD lama memuat field tambahan deskripsi, kontak, wilayah kecamatan, media sosial, tipe kegiatan offline/online/hybrid. Pertahankan sebagai kandidat kontrak sesuai sumber; detail field perlu persetujuan data dictionary. Biaya C16 dibatalkan secara eksplisit; seluruh kegiatan gratis. Tidak ada multi-organisasi, akun jamaah, payment gateway, mobile native, chatbot, OCR, integrasi Dukcapil/SIMAS, notifikasi atau recurring schedules sebagai P0.

## NFR
NFR-01 HTTPS, session, throttle, input, RBAC/ownership; NFR-02 DB dan file bertahan setelah restart; NFR-03 Indonesia, responsive, jamaah tanpa akun; NFR-04 halaman hasil <=3 detik pada 20 concurrent users, jaringan uji stabil (target bukan SLA); NFR-05 tersedia selama demo dan recovery tercatat; NFR-06 Git/env/log/panduan; NFR-07 backup terjadwal dan minimal satu restore; NFR-08 integritas referensial dan duplikasi tak diinginkan; NFR-09 Compose portabel Linux; NFR-10 kontak publik hanya jika ditetapkan untuk publikasi.
