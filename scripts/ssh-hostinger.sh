#!/usr/bin/env bash
set -euo pipefail
: "${DEPLOY_KEY_FILE:?Missing private deployment key path}"
root="$(cd -- "$(dirname -- "$0")/.." && pwd)"
exec ssh -p 65002 -i "$DEPLOY_KEY_FILE" \
    -o IdentitiesOnly=yes -o BatchMode=yes -o StrictHostKeyChecking=yes \
    -o "UserKnownHostsFile=\"$root/.github/hostinger_known_hosts\"" \
    -o ConnectTimeout=20 -o ServerAliveInterval=30 "$@"
