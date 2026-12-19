# Goldfish execution contract
Elephant (PM) satu-satunya otoritas scope, arsitektur, schema, route, status dan perubahan kebijakan. Baca Decision Register, PRD, kontrak fitur terkait, data dictionary, RBAC, dan task sebelum mulai. LOCKED = wajib; DRAFT = usulan tidak boleh dikodekan sebagai kontrak final; OPEN = eskalasi; READY = siap sesuai dependensi; BLOCKED = jangan implementasikan bagian terdampak.

## Prosedur
- Inspeksi repository dan branch; laporkan kondisi awal. Jangan overwrite pekerjaan lain. Satu task/branch/PR; jangan merge main tanpa PM. Git workflow rinci masih draft.
- Sebelum edit, tulis daftar file yang disentuh dan kontrak input/output. Gunakan perubahan minimum; tidak menambah framework, dependency, service, tabel atau enum tanpa persetujuan.
- Jika kontrak tidak lengkap atau bertentangan: BLOCKED — DECISION REQUIRED. Laporkan task ID, bukti konflik, opsi, dampak, pekerjaan aman. Jangan menebak.
- Backend adalah otoritas validasi dan izin; UI hanya mencerminkan. Semua operasi privat harus memeriksa role, akun aktif, ownership; default deny.
- Tidak ada KTP asli, SK asli, token, password, atau secret di repo/log/test/screenshot. Gunakan fixtures sintetis. Jangan jalankan operasi destruktif pada database production.
- Handoff: task ID, branch/PR, file changed, AC per ID, test command + hasil aktual, bukti, blocker, usulan perubahan. Status akhir READY FOR ELEPHANT REVIEW; hanya PM menerima Done.

## Ownership (rencana path, verifikasi repository dulu)
PM docs/ dan AGENTS.md; UX Figma dan design spec; FE resources/views, resources/css dan UI JS; BE app, routes, database, tests/Feature; DevOps Dockerfile/Compose/Nginx/CI/backup/tests/e2e. Shared composer/package/env files perlu koordinasi dan satu penulis. Jangan edit file role lain tanpa persetujuan.
