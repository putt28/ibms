#!/bin/bash
# Full end-to-end run on a throw-away database built from the ORIGINAL dump.
#   usage: tests/e2e/run_all.sh [path/to/original_dump.sql]
set -e
ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
DUMP="${1:-$ROOT/tests/e2e/fixtures/ibms_db_original.sql}"
DBNAME="${IBMS_DB:-ibms_e2e}"
cd "$ROOT"
mysql -uroot -e "DROP DATABASE IF EXISTS $DBNAME; CREATE DATABASE $DBNAME CHARACTER SET utf8mb4"
mysql -uroot "$DBNAME" < "$DUMP"
export database_default_database=$DBNAME
cp .env /tmp/.env.e2e.keep
sed -i "s/^database.default.database = .*/database.default.database = $DBNAME/" .env
trap 'cp /tmp/.env.e2e.keep .env; kill $SERVER_PID 2>/dev/null || true' EXIT
php spark migrate >/dev/null
HASH=$(php -r 'echo password_hash("Test12345!", PASSWORD_DEFAULT);')
mysql -uroot "$DBNAME" -e "UPDATE users SET password_hash='$HASH'"   # test copy only
php spark serve --port 8080 >/tmp/e2e-serve.log 2>&1 &
SERVER_PID=$!
sleep 3
IBMS_DB=$DBNAME python3 tests/e2e/run_all.py
