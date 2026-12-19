#!/usr/bin/env bash
set -euo pipefail
cd /mnt/d/Azri/TUGAS/LSV/KajianKami
project=kajiankami_remediation_schema_20261217
if docker volume inspect "${project}_postgres" >/dev/null 2>&1 || \
   docker volume inspect "${project}_media" >/dev/null 2>&1; then
    printf 'Schema-check volume already exists; refusing rollback\n' >&2
    exit 1
fi

docker compose -p "$project" up --build --detach --wait db app >/dev/null
table_count() {
    docker compose -p "$project" exec -T db sh -c \
        'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB" -Atc "SELECT count(*) FROM pg_tables WHERE schemaname = current_schema()"' | tr -d '\r'
}

test "$(table_count)" = 0
docker compose -p "$project" exec -T app php artisan migrate --force --no-interaction >/dev/null
test "$(table_count)" = 8
docker compose -p "$project" exec -T app php artisan migrate:rollback --force --no-interaction >/dev/null
test "$(table_count)" = 1 # Laravel keeps the migration ledger after rollback.
docker compose -p "$project" exec -T app php artisan migrate --force --no-interaction >/dev/null
test "$(table_count)" = 8
printf 'Migration fresh/rollback/remigrate OK: 0 -> 8 -> 1 -> 8 tables\n'
