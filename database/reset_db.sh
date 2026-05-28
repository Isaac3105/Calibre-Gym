#!/usr/bin/env bash
set -euo pipefail

# Usage:
#   ./database/reset_db.sh [path/to/db.sqlite]
#
# Default:
#   ./database/reset_db.sh database/gym.sqlite

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
INIT_SQL="$ROOT_DIR/database/init.sql"
SEED_SQL="$ROOT_DIR/database/seed.sql"

if [[ -n "${1:-}" ]]; then
  if [[ "$1" = /* ]]; then
    DB_PATH="$1"
  else
    DB_PATH="$ROOT_DIR/$1"
  fi
else
  DB_PATH="$ROOT_DIR/database/gym.sqlite"
fi

mkdir -p "$(dirname "$DB_PATH")"
rm -f "$DB_PATH"

sqlite3 "$DB_PATH" < "$INIT_SQL"
sqlite3 "$DB_PATH" < "$SEED_SQL"

echo "Database created and seeded at: $DB_PATH"

