# KajianKami deployment and recovery runbook — local MVP

## Operasi per 26 Desember 2026 WITA

Gunakan [deployment.md](deployment.md) untuk arsitektur, pemilihan konteks Kiri dan langkah pemulihan. Bagian lama di bawah hanya merekam tahap Docker Desktop. Jangan menggunakan instruksi start, stop atau migrasi lama pada host aktif.

| Sasaran | Proyek | Pengecekan tanpa perubahan |
|---|---|---|
| Origin utama | `kajiankami` | `docker --context kiri ps --filter name=kajiankami-` dan HTTP lokal 8080 |
| Staging | `kajiankami_staging` | `docker --context kiri ps --filter name=kajiankami_staging-`, HTTP lokal 8098, Mailpit 8025 |
| Layanan WSL2 | Ubuntu 24.04 | `systemctl is-active cloudflared-kajiankami.service kajiankami-backup.timer` dan `systemctl list-timers kajiankami-backup.timer` |

Jangan mempromosikan Serambi tanpa persetujuan. Periksa perubahan dalam container sebelum menggantinya. Cocokkan image dengan source dan simpan rencana pemulihan. Penggantian container dapat membuang salinan Blade dan aset sementara. Jangan hapus volume atau jalankan Pest pada kedua proyek tersebut.

Status terakhir, risiko konfigurasi dan verifikasi pemulihan tercatat di [integrasi](External_Integration_Checklist.md) dan [Known_Issues.md](Known_Issues.md).

## Arsip operasional Docker Desktop

**Current mode: local MVP.** E-01–E-03 are approved and implemented. Public release remains blocked by E-04 privacy and operational release gates. This runbook does not authorize go-live.

## Local start and stop

1. Verify Windows, WSL2 Ubuntu 24.04, systemd, Docker Desktop WSL2 backend and port 8080. Use one daemon (`desktop-linux`).
2. Protect `.env` locally. Set unique `APP_KEY` and DB password; never commit it.
3. Run `docker compose -p kajiankami config --quiet` and `docker compose -p kajiankami up --build --detach --wait` from the repository root.
4. For a fresh empty database only, run `docker compose -p kajiankami exec -T app php artisan migrate --force` and `docker compose -p kajiankami exec -T app php artisan db:seed --force`. Provision Super Admin interactively with `docker compose -p kajiankami exec app php artisan kajiankami:provision-super-admin`.
5. Check `http://127.0.0.1:8080/up`, then `docker compose -p kajiankami exec -T app php artisan migrate:status` and `docker compose -p kajiankami ps`.
6. Stop with `docker compose -p kajiankami down`. Named DB/media volumes persist. Never use `down --volumes` on data to retain.

The root stack was built and migrated on 14 Desember 2026. After a host restart on 17 Desember, Docker Desktop and WSL were stopped. `docker desktop start` followed by `docker compose -p kajiankami up --detach --wait` restored healthy services; 8 tables, 4 categories and both migrations persisted, and `/up` returned HTTP 200. Automatic startup has **not** been configured or tested; E-07 controls the operating owner and policy.

## Pending external setup

- Domain and Cloudflare tunnel: use `ops/cloudflared/config.yml.example` only after approval. Keep token/credentials private. Verify HTTPS end-to-end, trusted proxy handling, secure cookies, and that PostgreSQL stays internal.
- Email: local mail sandbox for development. Resend production credentials may be configured only when supplied and approved.
- Backups: age/rclone are installed in WSL. `ops/backup.sh` now requires running web/app services, pauses both for DB/media capture, resumes them even on failure, then encrypts/uploads. The isolated synthetic rehearsal restored eight tables and 24 media references and verified source `/up` after restart. Expect a brief HTTP outage during capture; ensure no CLI/external writer runs then. Configure a private R2 destination, retention, schedule, recovery objectives and operator ownership under E-04/E-07, then rehearse remote restore before enabling the example systemd timer. No R2 upload or scheduled backup has been tested.
- GitHub Actions: connect an approved remote/branch, create the first commit only with Elephant's approval, then run `.github/workflows/wave0-foundation.yml` and inspect its result.

## Release gate

Do not reset a database with user data. Apply future reviewed migrations only after backup/rehearsal. Local automated authorization, tenant isolation, media and isolated restore checks passed; manual end-to-end UAT and final performance acceptance remain. Before public release, close E-04 privacy/retention/deletion, E-06 signoff and operational credentials/ownership, then obtain Elephant release approval. Record failures and rollback steps with the actual environment.

## Local infrastructure update — 18 Desember 2026 WITA

The root Compose stack now has `unless-stopped` restart policies and healthy DB/app/web checks. `KajianKami-Local-Startup` is registered as a Windows at-logon task for the interactive user; its manual execution returned result 0. An actual reboot/logon trigger was not tested by Elephant's instruction. Uptime Kuma is optional via `docker compose -f compose.yaml -f ops/compose.monitoring.yaml -p kajiankami --profile monitoring up --detach --wait uptime-kuma`; its container is healthy on `127.0.0.1:3001`. The first-run admin credential and local `/up` monitors still need setup; do not expose its port.

Before the E-05 additive root migration, an encrypted local backup restored eight tables in a fresh temporary project. Root migration then ran successfully, with user/organizer/event counts remaining 0/0/0. The isolated GEO test project passed 39 Pest tests/299 assertions; root browser GEO tests and populated NFR browser/k6 passed. The complete actual results are in `KajianKami_Final_Implementation_Report.md` and `docs/performance/NFR04_GEO_Probe_2026-12-18.md`. Backup timer template has no approved schedule, and R2/Tunnel/Resend remain inactive pending E-04/E-07 and credentials.
