#!/usr/bin/env bash
set -euo pipefail
cd /mnt/d/Azri/TUGAS/LSV/KajianKami

project=kajiankami_audit_20261217
tag="${BACKUP_TEST_TAG:-20261218}"
[[ "$tag" =~ ^[a-z0-9_]+$ ]] || { printf 'Invalid rehearsal tag\n' >&2; exit 2; }
restore_project="kajiankami_remediation_restore_failuretest_$tag"
work="/tmp/kajiankami-backup-failuretest-$tag"
test ! -e "$work" || { printf 'Rehearsal path exists; refusing overwrite\n' >&2; exit 1; }
mkdir -m 700 "$work"
age-keygen -o "$work/key" > /dev/null 2>&1
recipient="$(age-keygen -y "$work/key")"
export COMPOSE_FILE=compose.yaml:docs/review/compose.audit.yaml
export COMPOSE_PROJECT_NAME="$project" BACKUP_DIR="$work/backups"
export AGE_RECIPIENT="$recipient" RCLONE_REMOTE="$work/remote"
mkdir -m 700 "$BACKUP_DIR"

exec 8> "$BACKUP_DIR/.backup.lock"
flock -n 8
if bash ops/backup.sh > "$work/locked.log" 2>&1; then
    printf 'Concurrent backup was not rejected\n' >&2; exit 1
fi
grep -q 'Another backup is already running' "$work/locked.log"
flock -u 8
printf 'Concurrent backup rejected.\n'

if BACKUP_TEST_FAIL_AFTER_QUIESCE=1 bash ops/backup.sh > "$work/failure.log" 2>&1; then
    printf 'Injected failure unexpectedly succeeded\n' >&2; exit 1
fi
grep -q 'Synthetic failure injected' "$work/failure.log"
test "$(curl --silent --output /dev/null --write-out '%{http_code}' http://127.0.0.1:8081/up)" = 200
printf 'Injected failure rejected; source HTTP service recovered.\n'

bash ops/backup.sh > "$work/success.log" 2>&1
archive="$(find "$BACKUP_DIR" -maxdepth 1 -name '*.tar.age' -print -quit)"
test -n "$archive"
restore_started="$(date +%s%3N)"
AGE_IDENTITY_FILE="$work/key" RESTORE_PROJECT="$restore_project" \
    bash ops/restore-isolated.sh "$archive" > "$work/restore.log" 2>&1
restore_ms=$(( $(date +%s%3N) - restore_started ))
bash docs/remediation/check-restored-media.sh "$restore_project" > "$work/integrity.log"
grep -E 'Backup timing:' "$work/success.log"
cat "$work/integrity.log"
printf 'Restore timing: restore_ms=%s\n' "$restore_ms"
