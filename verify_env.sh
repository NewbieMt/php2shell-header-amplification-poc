#!/usr/bin/env bash
set -euo pipefail

CONTAINER="anm-php-lab"
LIBPHP_PATH="/usr/lib/apache2/modules/libphp.so"
EXPECTED_PHP_VER="8.5.11"
EXPECTED_LIBPHP_SHA="ecd97e302e8cb3fd106c0541410256ad6597cb6410166beee0ab773ff4974b36"

echo "=== PHP Runtime ==="
docker exec "$CONTAINER" php -v

echo ""
echo "=== PHP Build Info (configure flags) ==="
docker exec "$CONTAINER" php -i | grep -E "^(Configure Command|Zend Engine|PHP Version|Thread Safety|Architecture)"

echo ""
echo "=== libphp.so SHA-256 ==="
ACTUAL_SHA=$(docker exec "$CONTAINER" sha256sum "$LIBPHP_PATH" | awk '{print $1}')
echo "Actual  : $ACTUAL_SHA"
echo "Expected: $EXPECTED_LIBPHP_SHA"
if [[ "$ACTUAL_SHA" == "$EXPECTED_LIBPHP_SHA" ]]; then
    echo "STATUS  : MATCH"
else
    echo "STATUS  : MISMATCH — binary differs from validated profile"
fi

echo ""
echo "=== GNU Build ID ==="
docker exec "$CONTAINER" readelf -n "$LIBPHP_PATH" 2>/dev/null | grep -A1 "Build ID"

echo ""
echo "=== php.ini Production Settings ==="
docker exec "$CONTAINER" php -i | grep -E \
    "^(memory_limit|post_max_size|upload_max_filesize|max_file_uploads|max_input_vars|max_input_nesting_level|session\.upload_progress|display_errors|log_errors)"

echo ""
echo "=== ASLR State (host) ==="
cat /proc/sys/kernel/randomize_va_space

echo ""
echo "=== Apache MPM / Prefork Config ==="
docker exec "$CONTAINER" apache2ctl -V 2>/dev/null | grep -E "(MPM|Server version)"
docker exec "$CONTAINER" apachectl -t -D DUMP_RUN_CFG 2>/dev/null | grep -E "(StartServers|MaxRequestWorkers)" || \
    docker exec "$CONTAINER" grep -r -E "(StartServers|MaxRequestWorkers)" /etc/apache2/ 2>/dev/null

echo ""
echo "=== glibc Version ==="
docker exec "$CONTAINER" ldd --version | head -1

echo ""
echo "=== Kernel ==="
docker exec "$CONTAINER" uname -r

echo ""
echo "=== PHP Source Tag Cross-check ==="
docker exec "$CONTAINER" php -i | grep "PHP Version" | head -1
echo "Expected source tag: php-8.5.11 (commit 678778973bb4d4185c06ef1320de50f1a975d3c8)"
echo "Patch status       : Fixed in 8.5.12 — check if container is intentionally pinned to 8.5.11"

