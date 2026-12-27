#!/bin/sh
# Thư mục làm việc là gốc dự án, DB trống riêng knw_test_*.
set -eu
case "$DB_DATABASE" in knw_test_*) ;; *) echo 'Cần cơ sở dữ liệu thử riêng'; exit 1;; esac
case "$APP_URL" in http://127.0.0.1:*) ;; *) echo 'Cần APP_URL loopback có cổng'; exit 1;; esac
test "$APP_ENV" = local
test "$KNW_REQUIRE_SOURCES" = true
port=$(php -r 'echo (int) parse_url(getenv("APP_URL"),PHP_URL_PORT);')
test "$APP_URL" = "http://127.0.0.1:$port"
test "$port" -gt 1024
php -v | head -1
php artisan --version
php Modules/Knowledge/Tests/upgrade.php
php artisan migrate --seed --force
php Modules/Knowledge/Tests/demo_accounts.php
PHP_CLI_SERVER_WORKERS=3 php -S "127.0.0.1:$port" -t public >"/tmp/knw-$port.log" 2>&1 &
server=$!
trap 'kill "$server" 2>/dev/null || true' EXIT
sleep 1
kill -0 "$server"
for name in routes views access topics topics_integration drafts transactions week1_http mf01 mf01_race; do
    echo "----- $name -----"
    php "Modules/Knowledge/Tests/$name.php"
done
php tests/Training/verify.php
if [ "${1:-}" = "--load" ]; then
    php Modules/Knowledge/Tests/mf01_load.php
fi
echo "PASS SUITE $DB_CONNECTION"
