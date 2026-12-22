#!/usr/bin/env bash
# Pull the latest code and rebuild the application.
# Run by `php artisan deploy:run` (Admin > Deployments), or by hand: bash deploy.sh
set -Eeuo pipefail

# Everything lives in main() so bash has read the whole script before
# `git merge` replaces this file.
main() {
    cd "$(dirname "$0")"
    export HOME="${HOME:-$PWD/storage}"
    # The web user's home often cannot be written to, so keep the caches here.
    export npm_config_cache="$PWD/storage/app/deploy-cache/npm"
    export COMPOSER_HOME="$PWD/storage/app/deploy-cache/composer"

    # Two installs at once corrupt node_modules.
    mkdir -p storage/app/deploy-cache
    if command -v flock >/dev/null; then
        exec 9>storage/app/deploy-cache/lock
        flock -n 9 || { echo "Another deployment is already running."; exit 1; }
    fi

    PHP="${PHP_BIN:-php}"
    COMPOSER="${COMPOSER_BIN:-composer}"
    NPM="${NPM_BIN:-npm}"
    BRANCH="${DEPLOY_BRANCH:-main}"

    code_changed=0
    was_down=0
    if [ -f storage/framework/down ]; then was_down=1; fi

    finish() {
        status=$?
        [ "$status" -eq 0 ] && return
        # Only reopen the store if it was open before and no code has moved.
        if [ "$code_changed" -eq 0 ] && [ "$was_down" -eq 0 ]; then
            "$PHP" artisan up || true
            echo "FAILED before any code changed. The store is online."
        else
            echo "FAILED. The store stays in maintenance mode: fix the error above and deploy again."
        fi
    }
    trap finish EXIT

    step() { echo; echo "==> $*"; }

    step "Checking the repository"
    if [ "$(git rev-parse --abbrev-ref HEAD)" != "$BRANCH" ]; then
        echo "The server is not on the '$BRANCH' branch."
        exit 1
    fi
    # Compiled views are generated, and some are tracked: discard local changes.
    git checkout -q -- storage/framework/views 2>/dev/null || true
    if ! git diff --quiet HEAD -- . ':(exclude)storage'; then
        echo "Tracked files were edited on the server. Commit or discard them first:"
        git status --short -- . ':(exclude)storage'
        exit 1
    fi

    step "Fetching the latest code"
    git fetch --prune origin "$BRANCH"

    step "Entering maintenance mode"
    down_options=(--render="errors::503" --refresh=15 --retry=15)
    if [ -n "${DEPLOY_SECRET:-}" ]; then down_options+=(--secret="$DEPLOY_SECRET"); fi
    "$PHP" artisan down "${down_options[@]}"

    step "Updating the code"
    git merge --ff-only "origin/$BRANCH"
    code_changed=1

    step "Installing PHP packages"
    composer_options=(--no-interaction --prefer-dist --optimize-autoloader)
    if [ "${APP_ENV:-production}" != "local" ]; then composer_options+=(--no-dev); fi
    "$COMPOSER" install "${composer_options[@]}"

    # Not optimize:clear: it would wipe the application cache and scheduler locks.
    for cache in config route view event; do "$PHP" artisan "$cache:clear"; done

    step "Running migrations"
    "$PHP" artisan migrate --force

    step "Running seeders"
    "$PHP" artisan db:seed --force

    step "Compiling frontend assets"
    "$NPM" ci --no-audit --no-fund
    "$NPM" run build

    step "Caching and restarting workers"
    "$PHP" artisan optimize
    "$PHP" artisan queue:restart
    "$PHP" artisan reverb:restart || echo "Reverb was not restarted."

    step "Going live"
    "$PHP" artisan up
    echo "Deployment finished."
}

main "$@"
exit
