#!/usr/bin/env bash
set -euo pipefail
cd /mnt/d/Azri/TUGAS/LSV/KajianKami
key=/tmp/kajiankami-audit-20261217.key
test -f "$key" || age-keygen -o "$key" >/dev/null 2>&1
recipient="$(age-keygen -y "$key")"
COMPOSE_PROJECT_NAME=kajiankami_audit_20261217 \
BACKUP_DIR=/tmp/kajiankami-audit-backups \
AGE_RECIPIENT="$recipient" \
RCLONE_REMOTE=/tmp/kajiankami-audit-remote \
bash ops/backup.sh
archive="$(find /tmp/kajiankami-audit-backups -maxdepth 1 -name '*.tar.age' -print -quit)"
test -n "$archive"
AGE_IDENTITY_FILE="$key" RESTORE_PROJECT=kajiankami_audit_restore_20261217 \
bash ops/restore-isolated.sh "$archive"
docker compose -p kajiankami_audit_restore_20261217 exec -T db sh -c \
  'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB" -Atc "SELECT count(*) FROM pg_tables WHERE schemaname = current_schema()"'
