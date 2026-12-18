#!/usr/bin/env bash
#
# Deploy de Restaurant SaaS para hosting compartido (sin terminal), pensado para
# ejecutarse desde un cron en cPanel. Es idempotente.
#
# Uso en Cron (una sola vez por despliegue):
#   PHP_BIN=/opt/cpanel/ea-php83/root/usr/bin/php /bin/bash /home/USUARIO/public_html/restaurant/deploy.sh >/dev/null 2>&1

set -uo pipefail

PHP_BIN="${PHP_BIN:-php}"
APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$APP_DIR" || exit 1

LOG_DIR="$APP_DIR/storage/logs"
mkdir -p "$LOG_DIR"
LOG_FILE="$LOG_DIR/deploy.log"
exec >> "$LOG_FILE" 2>&1

log() { echo "[$(date '+%Y-%m-%d %H:%M:%S')] $*"; }

log "========== Deploy Restaurant SaaS =========="
log "Directorio: $APP_DIR"

log "artisan migrate --force"
"$PHP_BIN" artisan migrate --force || log "AVISO: migrate falló."

log "artisan storage:link & filament:assets"
"$PHP_BIN" artisan storage:link >/dev/null 2>&1 || true
"$PHP_BIN" artisan filament:assets >/dev/null 2>&1 || true

log "artisan optimize:clear & config/view cache"
"$PHP_BIN" artisan optimize:clear >/dev/null 2>&1 || true
"$PHP_BIN" artisan config:cache || log "AVISO: config:cache falló."
"$PHP_BIN" artisan view:cache   || log "AVISO: view:cache falló."

log "========== Deploy finalizado =========="
