#!/usr/bin/env bash
set -euo pipefail
cd /mnt/d/Azri/TUGAS/LSV/KajianKami
project="${1:?Provide isolated restore project name}"
case "$project" in
    kajiankami_remediation_restore_*) ;;
    *) printf 'Refusing non-remediation project\n' >&2; exit 2 ;;
esac

sql="SELECT 'organizer_logo' AS kind, logo_path AS path FROM organizers WHERE logo_path IS NOT NULL
UNION ALL SELECT 'ktp', ktp_path FROM organizers WHERE ktp_path IS NOT NULL
UNION ALL SELECT 'sk_takmir', sk_takmir_path FROM organizers WHERE sk_takmir_path IS NOT NULL
UNION ALL SELECT 'event_poster', poster_path FROM events WHERE poster_path IS NOT NULL;"
paths_file="$(mktemp)"
trap 'rm -f -- "$paths_file"' EXIT
docker compose -p "$project" exec -T db sh -c \
    'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB" -At -F "|" -c "$1"' sh "$sql" > "$paths_file"

count=0
declare -A kinds=()
while IFS='|' read -r kind path; do
    test -n "$kind" && test -n "$path"
    case "$path" in
        /*|*../*) printf 'Unsafe media path: %s\n' "$path" >&2; exit 1 ;;
    esac
    if [[ "$kind" == organizer_logo || "$kind" == event_poster ]]; then
        root=/var/www/html/storage/app/media/public-candidates
    else
        root=/var/www/html/storage/app/media/verification
    fi
    docker compose -p "$project" exec -T app test -f "$root/$path" </dev/null
    kinds["$kind"]=1
    count=$((count + 1))
done < "$paths_file"

for kind in organizer_logo ktp sk_takmir event_poster; do
    test "${kinds[$kind]:-}" = 1 || { printf 'Missing media kind: %s\n' "$kind" >&2; exit 1; }
done
printf 'Restored media references: %s, all four kinds present\n' "$count"
docker compose -p "$project" exec -T db sh -c \
    'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB" -Atc "SELECT count(*) FROM pg_tables WHERE schemaname = current_schema()"'
