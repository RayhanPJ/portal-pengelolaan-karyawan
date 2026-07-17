#!/bin/sh
set -e

# entrypoint setup steps
echo "[entrypoint] Booting PHP 5.6 Apache application..."

# Execute the CMD instruction (starts apache2-foreground)
exec "$@"
