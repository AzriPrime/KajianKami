#!/usr/bin/env bash
set -euo pipefail

# Local runtime backup. Set AGE_RECIPIENT and RCLONE_REMOTE in a private
# environment file; do not place credentials or age identities in this repo.
: "${AGE_RECIPIENT:?AGE_RECIPIENT is required}"
: "${RCLONE_REMOTE:?RCLONE_REMOTE is required}"

COMPOSE_PROJECT_NAME="${COMPOSE_PROJECT_NAME:-kajiankami}"
BACKUP_DIR="${BACKUP_DIR:-/var/backups/kajiankami}"
umask 077
mkdir -p -- "$BACKUP_DIR"

for command in docker age rclone tar sha256sum mktemp flock date; do
    command -v "$command" >/dev/null || { printf 'Missing command: %s\n' "$command" >&2; exit 1; }
done
exec 9> "$BACKUP_DIR/.backup.lock"
flock -n 9 || { printf 'Another backup is already running for %s\n' "$BACKUP_DIR" >&2; exit 1; }

started_ms="$(date +%s%3N)"
stamp="$(date -u +%Y%m%dT%H%M%SZ)"
archive="$BACKUP_DIR/kajiankami-$stamp.tar.age"
work="$(mktemp -d "$BACKUP_DIR/.work.XXXXXXXX")"
quiesced=0
resume_services() {
    if (( quiesced )); then
        docker compose -p "$COMPOSE_PROJECT_NAME" up --detach --wait app web
        downtime_ms=$(( $(date +%s%3N) - quiesced_ms ))
        quiesced=0
    fi
}
cleanup() {
    result=$?
    trap - EXIT
    if ! resume_services; then
        printf 'CRITICAL: app/web restart failed for project %s\n' "$COMPOSE_PROJECT_NAME" >&2
        result=1
    fi
    rm -rf -- "$work"
    exit "$result"
}
trap cleanup EXIT
trap 'exit 130' INT
trap 'exit 143' TERM

# The application has no queue worker and the database is on Compose's internal
# network. Stop both HTTP entry and PHP-FPM before the two snapshots, then start
# them again before encryption/upload. This creates a shared write boundary for
# application writes and media uploads. External/CLI writers must also be paused
# by the operator; production scheduling, downtime and retention remain E-07/E-04.
for service in app web; do
    running="$(docker compose -p "$COMPOSE_PROJECT_NAME" ps --status running --services "$service")"
    test "$running" = "$service" || {
        printf 'Refusing backup: %s is not running in project %s\n' "$service" "$COMPOSE_PROJECT_NAME" >&2
        exit 1
    }
done
quiesced=1
quiesced_ms="$(date +%s%3N)"
docker compose -p "$COMPOSE_PROJECT_NAME" stop web app
if [[ "${BACKUP_TEST_FAIL_AFTER_QUIESCE:-}" == 1 ]]; then
    case "$COMPOSE_PROJECT_NAME" in
        kajiankami_audit_*|kajiankami_backup_test_*) printf 'Synthetic failure injected after quiescence\n' >&2; exit 79 ;;
        *) printf 'Failure injection refused outside an isolated test project\n' >&2; exit 2 ;;
    esac
fi
docker compose -p "$COMPOSE_PROJECT_NAME" exec -T db sh -c \
    'pg_dump -Fc -U "$POSTGRES_USER" -d "$POSTGRES_DB"' > "$work/database.dump"
docker compose -p "$COMPOSE_PROJECT_NAME" run --rm --no-deps -T app \
    tar -C /var/www/html/storage/app/media -cf - . > "$work/media.tar"
resume_services
capture_ms=$(( $(date +%s%3N) - started_ms ))

(
    cd "$work"
    sha256sum database.dump media.tar > SHA256SUMS
    tar -cf - database.dump media.tar SHA256SUMS
) | age -r "$AGE_RECIPIENT" -o "$archive"

remote="${RCLONE_REMOTE%/}/$(basename "$archive")"
rclone copyto "$archive" "$remote"
rclone lsjson --stat "$remote" >/dev/null
printf 'Encrypted backup uploaded: %s\n' "$remote"
printf 'Backup timing: downtime_ms=%s capture_ms=%s total_ms=%s\n' \
    "$downtime_ms" "$capture_ms" "$(( $(date +%s%3N) - started_ms ))"
