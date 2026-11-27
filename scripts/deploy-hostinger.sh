#!/usr/bin/env bash
set -euo pipefail
cd -- "$(dirname -- "$0")/.."
build="${1:?Usage: deploy-hostinger.sh BUILD_DIRECTORY RELEASE_ID}"
release_id="${2:?Missing release ID}"
: "${DEPLOY_KEY_FILE:?Set DEPLOY_KEY_FILE to the private deployment key file}"
[[ "$release_id" =~ ^[a-zA-Z0-9_-]+$ ]] || exit 2
remote=u304432141@147.93.117.190
domain=/home/u304432141/domains/nippon.teragon.host
bash scripts/ssh-hostinger.sh "$remote" "mkdir -p '$domain/sparecom-deploys/$release_id'; chmod 700 '$domain/sparecom-deploys'"
rsync -az -e 'bash scripts/ssh-hostinger.sh' "$build/" "$remote:$domain/sparecom-deploys/$release_id/"
bash scripts/ssh-hostinger.sh "$remote" "bash -s -- '$release_id'" < scripts/activate-hostinger.sh
