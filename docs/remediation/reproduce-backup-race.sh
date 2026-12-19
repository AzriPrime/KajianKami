#!/usr/bin/env bash
set -euo pipefail
cd /mnt/d/Azri/TUGAS/LSV/KajianKami

source_project=kajiankami_remediation_race_20261217
key=/tmp/kajiankami-remediation-20261217.key
archive="$(find /tmp/kajiankami-remediation-backups -maxdepth 1 -name '*.tar.age' -print -quit)"
test -f "$key" && test -n "$archive"

AGE_IDENTITY_FILE="$key" RESTORE_PROJECT="$source_project" \
    bash ops/restore-isolated.sh "$archive"

logo="$(docker compose -p "$source_project" exec -T db sh -c \
    'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB" -Atc "SELECT logo_path FROM organizers WHERE logo_path IS NOT NULL LIMIT 1"' | tr -d '\r')"
test -n "$logo"
case "$logo" in
    public-candidates/logos/*) ;;
    *) printf 'Unexpected synthetic logo path\n' >&2; exit 1 ;;
esac

work="$(mktemp -d)"
trap 'rm -rf -- "$work"' EXIT
# Reproduce the former unpaused dump/tar ordering. Current ops/backup.sh pauses
# web/app before both captures; this isolated fixture proves why that is needed.
docker compose -p "$source_project" exec -T db sh -c \
    'pg_dump -Fc -U "$POSTGRES_USER" -d "$POSTGRES_DB"' > "$work/database.dump"
docker compose -p "$source_project" exec -T app \
    rm "/var/www/html/storage/app/media/public-candidates/$logo"
docker compose -p "$source_project" exec -T app \
    tar -C /var/www/html/storage/app/media -cf - . > "$work/media.tar"

if tar -tf "$work/media.tar" | grep -Fq "./public-candidates/$logo"; then
    printf 'Unexpected: deleted synthetic logo remains in media snapshot\n' >&2
    exit 1
fi
still_referenced="$(docker compose -p "$source_project" exec -T db sh -c \
    'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB" -Atc "SELECT count(*) FROM organizers WHERE logo_path IS NOT NULL"' | tr -d '\r')"
test "$still_referenced" -ge 1
printf 'Race reproduced: DB snapshot retains logo reference, media snapshot omits file\n'
