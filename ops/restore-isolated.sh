#!/usr/bin/env bash
set -euo pipefail

if (( $# != 1 )); then
    printf 'Usage: %s /path/to/backup.tar.age\n' "$0" >&2
    exit 2
fi
: "${AGE_IDENTITY_FILE:?AGE_IDENTITY_FILE is required}"
: "${RESTORE_PROJECT:?RESTORE_PROJECT is required}"

archive="$1"
test -f "$archive"
test -f "$AGE_IDENTITY_FILE"
case "$RESTORE_PROJECT" in
    kajiankami|''|*[!a-z0-9_-]*)
        printf 'RESTORE_PROJECT must be a distinct lowercase test name\n' >&2
        exit 2
        ;;
esac

for command in docker age tar sha256sum mktemp; do
    command -v "$command" >/dev/null || { printf 'Missing command: %s\n' "$command" >&2; exit 1; }
done

# Refuse a project that already has a database or media volume. Never run
# pg_restore against the root project's persistent data.
if docker volume inspect "${RESTORE_PROJECT}_postgres" >/dev/null 2>&1 || \
   docker volume inspect "${RESTORE_PROJECT}_media" >/dev/null 2>&1; then
    printf 'Restore project volumes already exist; refusing overwrite\n' >&2
    exit 1
fi

work="$(mktemp -d)"
trap 'rm -rf -- "$work"' EXIT
age -d -i "$AGE_IDENTITY_FILE" -o "$work/backup.tar" "$archive"
tar -xf "$work/backup.tar" -C "$work"
(
    cd "$work"
    sha256sum -c SHA256SUMS
)

docker compose -p "$RESTORE_PROJECT" up --detach --wait db app
docker compose -p "$RESTORE_PROJECT" exec -T db sh -c \
    'pg_restore --no-owner --no-privileges -U "$POSTGRES_USER" -d "$POSTGRES_DB"' \
    < "$work/database.dump"
docker compose -p "$RESTORE_PROJECT" exec -T app \
    tar -C /var/www/html/storage/app/media -xf - < "$work/media.tar"

printf 'Isolated restore completed in Compose project %s. Inspect it, then stop with docker compose -p %s down.\n' \
    "$RESTORE_PROJECT" "$RESTORE_PROJECT"
