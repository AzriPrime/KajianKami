# Local Infrastructure Verification Report

**Pembaruan 26 Desember 2026 WITA.** Kiri kini melayani origin utama dan staging. Docker Desktop adalah lingkungan yang diuji pada bagian historis. [Panduan agen penulis laporan](Handoff_Agen_Penulis_Laporan.md) memuat bukti terbaru.

## Baseline terdahulu

**18 Desember 2026 WITA.** Local services and controlled backup are verified with synthetic data. This report does not approve public release or set a backup schedule, retention, RPO or RTO.

| Check | Actual result | Limit |
|---|---|---|
| PostgreSQL 18, PHP-FPM app, Nginx web | Root DB/app/web all Docker `healthy`; each has `restart=unless-stopped`; web bound to `127.0.0.1:8080`, DB internal | No reboot performed |
| WSL2/Docker startup | Windows `KajianKami-Local-Startup` at-logon task registered; manual task invocation returned `LastTaskResult=0`, task returned Ready | Logon trigger and post-host-reboot recovery untested by Elephant instruction |
| Uptime Kuma | Container `healthy` on `127.0.0.1:3001`; initial admin setup completed by Elephant. HTTP monitor `KajianKami local /up` (#1) targets `http://web/up` every 60 seconds; first heartbeat was **Up, 200 OK, 23 ms** at 17:44:34 WITA on 18 Desember | Local observation only; notifications/alert recipients not configured, no long-term uptime claim |
| Backup lock/failure | Second invocation rejected while lock held; injected post-quiescence failure rejected; audit source HTTP recovered | External/CLI writers must be paused by operator |
| Backup/restore gate rehearsal | Encrypted local age+rclone backup; isolated restore 8 tables, 28/28 media references across logo/poster/KTP/SK | No R2 or scheduled run |
| Timing, gate rehearsal | Downtime 8,813 ms; capture 9,031 ms; backup total 10,431 ms; restore 20,929 ms | Local sample only; not RPO/RTO or production SLA |
| systemd timer | Example service present; timer uses `__ELEPHANT_APPROVED_SCHEDULE__`; `systemctl is-enabled` returned `not-found` | Deliberately not installed/enabled; no approved schedule |
| Dependency/CI | Vite build, Composer audit, npm production audit passed; GitHub Actions workflow includes Pest/Playwright/audits | No remote, commit or CI run |

## Startup test procedure after Elephant authorizes a host reboot

1. Before the maintenance window, record `docker compose -p kajiankami ps`, root table counts, media reference count, Task Scheduler LastTaskResult and `/up` response. Ensure a recent isolated encrypted restore rehearsal; do not reset any existing volume.
2. Reboot only with explicit Elephant authorization. At the same interactive Windows user logon, let `KajianKami-Local-Startup` run; do not launch a second startup command concurrently.
3. Record task LastRunTime/LastTaskResult, `wsl --list --verbose`, `docker info`, `docker compose -p kajiankami ps`, health statuses and restart policies. Check `http://127.0.0.1:8080/up` and `127.0.0.1:3001` locally.
4. Compare DB table/counts and media references with the pre-reboot record. If startup fails, inspect Task Scheduler history and `docker compose logs`; use `ops/windows/start-local-stack.ps1` manually only after identifying the failure. Preserve volumes; never use `down --volumes` on the root project.
5. Record elapsed recovery time and exact errors in this report. Do not infer automatic startup success from the manual task result above.

No reboot was performed in this gate.

Docker Desktop and WSL were found stopped when the monitoring tab was reopened later the same day. Starting Docker Desktop and the Ubuntu WSL distribution restored the daemon and the root stack through the existing restart policy; root DB/app/web and Uptime Kuma returned `healthy` without deleting volumes. This is a manual recovery observation, not a host-reboot or at-logon trigger test.
