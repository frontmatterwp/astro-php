#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")/.."
ROOT=$PWD
command -v cgi-fcgi >/dev/null || { echo "Install libfcgi-bin (benchmark tool only)" >&2; exit 1; }
mkdir -p tooling/fpm tooling/wp-fixture audit
F="$ROOT/tooling/fpm";W="$ROOT/tooling/wp-fixture"
curl -fsSL https://dl.static-php.dev/static-php-cli/common/php-8.4.16-fpm-linux-x86_64.tar.gz -o "$F/php-fpm.tar.gz"
echo "e086befdc31394832e5843ab83a766ed0ca01660baaec0029df5bcde1543a88e  $F/php-fpm.tar.gz" | sha256sum -c
tar -xzf "$F/php-fpm.tar.gz" -C "$F"
curl -fsSL https://wordpress.org/wordpress-7.2.tar.gz -o "$W/wordpress.tar.gz"
echo "acacf7a3a824549863e0815ad0f6b2733af8e57483957d44144bf1ba0fa8fc40  $W/wordpress.tar.gz" | sha256sum -c
tar -xzf "$W/wordpress.tar.gz" -C "$W"
if [[ ! -d "$W/sqlite-integration/.git" ]];then
 git init -q "$W/sqlite-integration"
 git -C "$W/sqlite-integration" fetch -q --depth 1 https://github.com/WordPress/sqlite-database-integration 13cf432a976f8ef3e28e5058a3b8363a037b1fe4
 git -C "$W/sqlite-integration" checkout -q --detach FETCH_HEAD
fi
[[ "$(git -C "$W/sqlite-integration" rev-parse HEAD)" == 13cf432a976f8ef3e28e5058a3b8363a037b1fe4 ]]
WP="$W/wordpress";P="$W/sqlite-integration/packages/plugin-sqlite-database-integration"
ln -sfn "$P" "$WP/wp-content/plugins/sqlite-database-integration"
cp "$P/db.copy" "$WP/wp-content/db.php"
cat > "$WP/wp-config.php" <<'PHP'
<?php
define('DB_NAME','astro_fixture');define('DB_USER','fixture');define('DB_PASSWORD','fixture');define('DB_HOST','localhost');define('DB_CHARSET','utf8mb4');define('DB_COLLATE','');define('WP_HOME','http://127.0.0.1');define('WP_SITEURL','http://127.0.0.1');define('WP_MEMORY_LIMIT','128M');define('WP_MAX_MEMORY_LIMIT','128M');define('WP_DEBUG',false);define('WP_HTTP_BLOCK_EXTERNAL',true);define('DISABLE_WP_CRON',true);define('AUTOMATIC_UPDATER_DISABLED',true);$table_prefix='wp_';if(!defined('ABSPATH'))define('ABSPATH',__DIR__.'/');require_once ABSPATH.'wp-settings.php';
PHP
cat > "$WP/setup-fixture.php" <<'PHP'
<?php
define('WP_INSTALLING',true);require __DIR__.'/wp-load.php';require_once ABSPATH.'wp-admin/includes/upgrade.php';add_filter('pre_wp_mail','__return_true');if(!is_blog_installed())wp_install('AstroPHP benchmark','fixtureadmin','fixture@example.invalid',false,'','local-test-only-1234');echo get_bloginfo('version'),"\n";
PHP
php -d memory_limit=128M "$WP/setup-fixture.php"
cp tests/wp-benchmark.php "$WP/astro-benchmark.php"
# Separate fixture pools; library never changes host memory_limit.
for LIMIT in 128M 256M; do
SOCKET="/tmp/astrophp-fpm-$-$LIMIT.sock"
cat > "$F/fpm.conf" <<EOF
[global]
pid=$F/fpm.pid
error_log=$ROOT/audit/fpm-error-$LIMIT.log
daemonize=no
[www]
listen=$SOCKET
listen.mode=0600
pm=static
pm.max_children=4
pm.max_requests=200
catch_workers_output=yes
clear_env=yes
php_admin_value[memory_limit]=$LIMIT
php_admin_value[max_execution_time]=30
php_admin_value[sendmail_path]=/bin/true
EOF
"$F/php-fpm" -n -y "$F/fpm.conf" -F > "audit/fpm-stdout-$LIMIT.log" 2>&1 & FPM_PID=$!
trap 'kill "$FPM_PID" 2>/dev/null || true; rm -f "$SOCKET"' EXIT
for _ in $(seq 1 30);do [[ -S "$SOCKET" ]] && break; sleep 1;done
[[ -S "$SOCKET" ]] || { cat "audit/fpm-stdout-$LIMIT.log"; exit 1; }
python3 tests/fpm-benchmark.py "$SOCKET" "$WP/astro-benchmark.php" "audit/fpm-benchmark-$LIMIT.json" "$LIMIT"
kill "$FPM_PID" 2>/dev/null || true
wait "$FPM_PID" 2>/dev/null || true
rm -f "$SOCKET"
trap - EXIT
done
