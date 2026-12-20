#!/usr/bin/env bash
#
# Installs a new release when DokuVault asks for one (ADR-0020). A cron job of
# root, every minute - /etc/cron.d/dokuvault-update:
#
#   * * * * * root cd /var/www/dokuvault && ./update.sh >> /var/log/dokuvault-update.log 2>&1
#
# Whether and when is set under Admin -> Einstellungen -> Aktualisierung.
# Nothing due: ends without a word.
#
# Runs as root, and the web application is not trusted: it only names a
# version. Accepted is a released tag of origin that contains the installed
# state - never an older one. Everything of Laravel runs as the web user,
# because its caches are files the web application may write. For the same
# reason the log does not live in storage/.

set -uo pipefail

cd "$(dirname "$0")" || exit 1
export PATH="${PATH:-/usr/bin:/bin}:/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin"
WEB_USER="${WEB_USER:-www-data}"

artisan() {
    if [ "$(id -u)" -eq 0 ]; then
        runuser -u "$WEB_USER" -- env HOME=/tmp php artisan "$@"
    else
        php artisan "$@"
    fi
}

# One at a time: an update takes longer than the minute until the next call.
if command -v flock >/dev/null 2>&1; then
    exec 9<.git
    flock -n 9 || exit 0
fi

version="$(artisan update:runner due)" || exit 1
[ -n "$version" ] || exit 0

if ! [[ "$version" =~ ^[0-9]{1,4}\.[0-9]{1,4}\.[0-9]{1,4}$ ]]; then
    echo "!!! Not a version: ${version:0:200}" >&2
    exit 1
fi

work="$(mktemp -d)"
trap 'rm -rf "$work"' EXIT
log="$work/log"
stage="$work/stage"
tag="refs/tags/v$version"
previous="$(git rev-parse HEAD)"

# Sets $result, the keys of App\Support\Updates::RESULTS.
install_version() {
    echo "==> $(date '+%F %T') Update auf $version"

    # Without + a tag that was moved afterwards is refused.
    result=fetch
    git fetch --quiet origin "$tag:$tag" || return
    commit="$(git rev-parse "$tag^{commit}")" || return

    result=diverged
    git merge-base --is-ancestor "$previous" "$commit" || return

    result=backup
    artisan backup:run --disable-notifications || return

    if DEPLOY_REF="$commit" DEPLOY_STAGE_FILE="$stage" ./deploy.sh; then
        result=ok
        return
    fi

    # Until the migrations nothing but files has changed: put them back.
    # Afterwards the database belongs to the new version already.
    result=broken
    if [ "$(cat "$stage" 2>/dev/null)" = build ]; then
        echo "==> Zurueck auf den vorherigen Stand"
        DEPLOY_REF="$previous" ./deploy.sh && result=build
    fi
}

artisan update:runner start "$version" || exit 1

install_version > "$log" 2>&1
cat "$log"
echo "==> $(date '+%F %T') Ergebnis: $result"

# The web user reads the log to show it on the page.
if [ "$(id -u)" -eq 0 ]; then
    chgrp -R "$WEB_USER" "$work"
    chmod 750 "$work"
    chmod 640 "$log"
fi

artisan update:runner finish "$version" --result="$result" --log="$log"
[ "$result" = ok ]
