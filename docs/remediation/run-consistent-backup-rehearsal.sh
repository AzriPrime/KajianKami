#!/usr/bin/env bash
set -euo pipefail
cd /mnt/d/Azri/TUGAS/LSV/KajianKami

source_project=kajiankami_audit_20261217
restore_project=kajiankami_remediation_restore_consistent_20261218
key=/tmp/kajiankami-consistent-20261218.key
backup_dir=/tmp/kajiankami-consistent-20261218-backups
remote_dir=/tmp/kajiankami-consistent-20261218-remote

test ! -e "$key" || { printf 'Synthetic key already exists; refusing reuse\n' >&2; exit 1; }
test ! -e "$backup_dir" || { printf 'Backup directory already exists; refusing reuse\n' >&2; exit 1; }
test ! -e "$remote_dir" || { printf 'Remote directory already exists; refusing reuse\n' >&2; exit 1; }
age-keygen -o "$key" >/dev/null 2>&1
recipient="$(age-keygen -y "$key")"

COMPOSE_FILE=compose.yaml:docs/review/compose.audit.yaml \
COMPOSE_PROJECT_NAME="$source_project" BACKUP_DIR="$backup_dir" \
AGE_RECIPIENT="$recipient" RCLONE_REMOTE="$remote_dir" bash ops/backup.sh

archive="$(find "$backup_dir" -maxdepth 1 -name '*.tar.age' -print -quit)"
test -n "$archive"
AGE_IDENTITY_FILE="$key" RESTORE_PROJECT="$restore_project" \
    bash ops/restore-isolated.sh "$archive"
bash docs/remediation/check-restored-media.sh "$restore_project"

curl --fail --silent --show-error http://127.0.0.1:8081/up >/dev/null
printf 'Consistent synthetic rehearsal passed; source HTTP /up restored.\n'
