#!/usr/bin/env bash
set -euo pipefail
cd /mnt/d/Azri/TUGAS/LSV/KajianKami
project="${1:-kajiankami_remediation_finaltests_20261217}"
result="$(mktemp)"
trap 'rm -f -- "$result"' EXIT
if ! docker compose -p "$project" exec -T app sh -c \
    'find app tests database routes config -type f -name "*.php" -print0 | xargs -0 -n1 php -l' > "$result"; then
    cat "$result"
    exit 1
fi
printf 'PHP syntax OK: %s files\n' "$(wc -l < "$result")"
