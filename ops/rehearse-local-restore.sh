#!/usr/bin/env bash
set -euo pipefail

# Synthetic local rehearsal only. No R2, public deployment or real identity files.
source_project="${COMPOSE_PROJECT_NAME:-kajiankami}"
test "$source_project" = kajiankami
work="$(mktemp -d /tmp/kajiankami-restore-rehearsal.XXXXXXXX)"
project="kajiankami_restore_check_$(date -u +%Y%m%d%H%M%S)_$$"
restored=false
cleanup() {
    if "$restored"; then
        docker compose -p "$project" down --volumes >/dev/null
    fi
    case "$work" in /tmp/kajiankami-restore-rehearsal.*) rm -rf -- "$work" ;; esac
}
trap cleanup EXIT

age-keygen -o "$work/identity.txt" >/dev/null 2>&1
recipient="$(age-keygen -y "$work/identity.txt")"
mkdir -p "$work/backup" "$work/remote"
AGE_RECIPIENT="$recipient" RCLONE_REMOTE="$work/remote" BACKUP_DIR="$work/backup" \
    COMPOSE_PROJECT_NAME="$source_project" bash ops/backup.sh
archive="$(find "$work/backup" -maxdepth 1 -type f -name '*.tar.age' -print -quit)"
test -n "$archive"
AGE_IDENTITY_FILE="$work/identity.txt" RESTORE_PROJECT="$project" bash ops/restore-isolated.sh "$archive"
restored=true

source_count="$(docker compose -p "$source_project" exec -T db sh -c 'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB" -Atc "SELECT count(*) FROM information_schema.tables WHERE table_schema = '\''public'\''"' | tr -d '\r')"
restore_count="$(docker compose -p "$project" exec -T db sh -c 'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB" -Atc "SELECT count(*) FROM information_schema.tables WHERE table_schema = '\''public'\''"' | tr -d '\r')"
test "$source_count" = "$restore_count"
test "$restore_count" -ge 8
docker compose -p "$project" exec -T app php artisan migrate:status >/dev/null
printf 'Isolated restore verified: %s public tables, migrations current.\n' "$restore_count"
