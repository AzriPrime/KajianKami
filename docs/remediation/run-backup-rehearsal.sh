#!/usr/bin/env bash
set -euo pipefail
cd /mnt/d/Azri/TUGAS/LSV/KajianKami

source_project=kajiankami_audit_20261217
restore_project=kajiankami_remediation_restore_20261217
key=/tmp/kajiankami-remediation-20261217.key
backup_dir=/tmp/kajiankami-remediation-backups
remote_dir=/tmp/kajiankami-remediation-remote

test ! -e "$key" || { printf 'Key already exists; refusing to overwrite\n' >&2; exit 1; }
age-keygen -o "$key" >/dev/null 2>&1
recipient="$(age-keygen -y "$key")"

COMPOSE_PROJECT_NAME="$source_project" BACKUP_DIR="$backup_dir" \
AGE_RECIPIENT="$recipient" RCLONE_REMOTE="$remote_dir" bash ops/backup.sh

archive="$(find "$backup_dir" -maxdepth 1 -name '*.tar.age' -print -quit)"
test -n "$archive"
AGE_IDENTITY_FILE="$key" RESTORE_PROJECT="$restore_project" \
    bash ops/restore-isolated.sh "$archive"

bash docs/remediation/check-restored-media.sh "$restore_project"
