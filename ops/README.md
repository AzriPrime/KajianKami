# Operations templates

The files here are preparation for a **future** private deployment. The local foundation does not have an approved public release or real identity documents. Do not enable the tunnel, timer, or R2 upload until the privacy, retention, credential, and consistency gates are reviewed.

## Backup

`backup.sh` uses Docker Compose to export a PostgreSQL custom-format dump and tar the persistent media volume, checks local hashes, encrypts the bundle with age, then sends it to a private rclone remote. It requires `AGE_RECIPIENT`, `RCLONE_REMOTE`, and optionally `BACKUP_DIR` and `COMPOSE_PROJECT_NAME` in a private environment. It does not delete old backups because retention and deletion across backups are unresolved. It logs only the remote object path. Place the age private identity outside the repository and protect it separately from R2 credentials.

The script now takes a nonblocking backup lock, pauses `web` and `app` around DB/media capture, resumes them on success or failure, and logs local downtime/capture/total timing. On an isolated synthetic audit project, a held lock rejected a second backup, an injected failure resumed HTTP, and an encrypted restore recovered eight tables and 24 media references. External/CLI writers must also be paused by the operator. R2 upload, retention, production recovery objectives, and schedule remain unapproved or untested.

## Restore rehearsal

`restore-isolated.sh /path/to/backup.tar.age` requires `AGE_IDENTITY_FILE` and a unique `RESTORE_PROJECT` other than `kajiankami`. It refuses existing target volumes, checks the encrypted archive and hashes, creates only that new Compose project's DB/app services, restores the dump and media, and leaves the target running for inspection. Stop it with `docker compose -p "$RESTORE_PROJECT" down` after checking results; preserve or remove its isolated volumes deliberately. Never point it at a live project.

The example systemd service reads `/etc/kajiankami/backup.env`; its timer contains `__ELEPHANT_APPROVED_SCHEDULE__` and must not be enabled until Elephant selects a schedule. Replace paths and service account for the actual WSL installation. Run `systemd-analyze calendar` and a synthetic full backup/restore before enabling the timer. WSL2 uptime depends on Windows, Docker Desktop, and host sleep state.

## Tunnel

`cloudflared/config.yml.example` is a placeholder for an approved hostname/tunnel. It is not active. Keep tunnel credentials outside the repository. Verify HTTPS, proxy headers, session cookie security, and access controls before any public hostname is enabled.

## Local startup and monitoring

`compose.yaml` gives DB, app, and web `unless-stopped` restart policies and health checks. `ops/windows/start-local-stack.ps1` is registered as the current user's `KajianKami-Local-Startup` Task Scheduler action at logon; no reboot test was performed. It starts Docker Desktop, WSL Ubuntu, then Compose. `ops/compose.monitoring.yaml` provides Uptime Kuma on `127.0.0.1:3001` under the `monitoring` profile; its container is locally healthy. Complete first-run admin setup and add only local `/up` monitors before claiming end-to-end monitoring. Do not expose port 3001 publicly.
