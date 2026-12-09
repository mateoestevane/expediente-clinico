#!/usr/bin/env bash
set -euo pipefail

PROJECT_DIR="$(cd "$(dirname "$0")" && pwd)"
DB_DIR="$PROJECT_DIR/storage/mariadb"
RUN_DIR="$PROJECT_DIR/storage/mariadb-run"
SOCKET="$RUN_DIR/mariadb.sock"

mkdir -p "$RUN_DIR"
chmod 700 "$RUN_DIR"

if [ ! -d "$DB_DIR/mysql" ]; then
    echo "Falta la base MariaDB local en $DB_DIR" >&2
    exit 1
fi

/usr/sbin/mariadbd --datadir="$DB_DIR" --socket="$SOCKET" --pid-file="$RUN_DIR/mariadb.pid" --skip-networking --user="$(id -un)" >"$RUN_DIR/mariadb.log" 2>&1 &
DB_PROCESS=$!
trap 'kill "$DB_PROCESS" 2>/dev/null || true' EXIT

for intento in {1..30}; do
    if mariadb-admin --socket="$SOCKET" -u root ping >/dev/null 2>&1; then
        cd "$PROJECT_DIR"
        php artisan serve --host=127.0.0.1 --port="${APP_PORT:-8000}"
        exit $?
    fi
    sleep 1
done

echo "MariaDB no inició. Revisa $RUN_DIR/mariadb.log" >&2
exit 1
