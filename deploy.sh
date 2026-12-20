#!/usr/bin/env bash
#
# Deployment auf dem Server. Wird von .github/workflows/deploy.yml per SSH
# aufgerufen, laesst sich aber genauso von Hand ausfuehren:
#
#   cd /pfad/zur/app && ./deploy.sh
#
# Voraussetzung: Das Verzeichnis ist ein Git-Klon des Repos und enthaelt eine
# .env. Achtung: Der Deploy setzt den Arbeitsstand hart auf origin/main -
# Aenderungen direkt auf dem Server gehen dabei verloren.

set -euo pipefail

cd "$(dirname "$0")"

# Nur ein Deploy zur Zeit, und nie gleichzeitig mit dem stuendlichen
# demo:reset (der Cronjob nimmt dieselbe Sperre, siehe DEPLOYMENT.de.md).
# Beide fassen die Datenbank an; ueberlappen sie, laeuft migrate gegen eine
# Datenbank, die gerade geleert wird.
LOCK="$(pwd)/storage/deploy.lock"
# The web application may write in storage/: a link there would have root
# create a file wherever it points.
[ ! -L "$LOCK" ] || rm -f "$LOCK"
if [ -z "${DEPLOY_LOCKED:-}" ]; then
    if command -v flock >/dev/null 2>&1; then
        export DEPLOY_LOCKED=1
        exec flock --wait 900 "$LOCK" "$0" "$@"
    fi
    echo "!!! flock nicht gefunden - Deploy laeuft ohne Sperre" >&2
fi

BRANCH="${DEPLOY_BRANCH:-main}"

# Demo-Instanz? Dann werden Dev-Abhaengigkeiten gebraucht (Faker fuer die
# Demo-Daten) und die Datenbank wird nach dem Deploy zurueckgesetzt.
if grep -qE '^DEMO_MODE=true' .env 2>/dev/null; then
    IS_DEMO=1
else
    IS_DEMO=0
fi

# Everything of Laravel runs as the web user, never as root: artisan loads
# bootstrap/cache/*.php, and those files the web application may write - as
# root, whoever breaks into the website would have the server with the next
# deploy. Also nothing in storage/ ends up belonging to root: the rate
# limiter of the API once found such a cache directory, and every agent
# request from the IPs hashed into it ended in a 500.
WEB_USER="${WEB_USER:-www-data}"
if [ "$(id -u)" -eq 0 ] && id "$WEB_USER" >/dev/null 2>&1; then
    AS_WEB=1
else
    AS_WEB=0
fi

as_web() {
    if [ "$AS_WEB" -eq 1 ]; then
        runuser -u "$WEB_USER" -- env HOME=/tmp "$@"
    else
        "$@"
    fi
}

artisan() {
    as_web php artisan "$@"
}

# How far it got, for update.sh: up to "build" only files have changed and
# the previous version can be put back; from "database" on it cannot.
stage() {
    if [ -n "${DEPLOY_STAGE_FILE:-}" ]; then
        echo "$1" > "$DEPLOY_STAGE_FILE"
    fi
}

stage build

# DEPLOY_REF: a certain commit (update.sh), already fetched and checked.
if [ -n "${DEPLOY_REF:-}" ]; then
    echo "==> Stand ${DEPLOY_REF}"
    git reset --hard "$DEPLOY_REF"
else
    echo "==> Stand von origin/${BRANCH} holen"
    git fetch --prune origin
    git reset --hard "origin/${BRANCH}"
fi

if [ "$AS_WEB" -eq 1 ]; then
    chown -R "$WEB_USER:$WEB_USER" storage bootstrap/cache

    # artisan needs the .env, and with an archive password the backup puts it
    # in (APP_KEY). As root:root 640 the scheduler (www-data) could not read
    # it, and every nightly backup failed with "ZipArchive::close():
    # Permission denied".
    if [ -f .env ]; then
        chgrp "$WEB_USER" .env
        chmod 640 .env
    fi
fi

echo "==> PHP-Abhaengigkeiten"
if [ "$IS_DEMO" -eq 1 ]; then
    # ohne --no-dev: die Demo-Daten brauchen fakerphp/faker
    composer install --no-interaction --prefer-dist --no-scripts --optimize-autoloader
else
    composer install --no-interaction --prefer-dist --no-scripts --no-dev --optimize-autoloader
fi
# What Composer's scripts would have done - as the web user. The old caches
# first: they name packages that may be gone.
rm -f bootstrap/cache/config.php bootstrap/cache/packages.php bootstrap/cache/services.php
artisan package:discover

echo "==> Frontend bauen"
npm ci
npm run build

# Installed Windows services fetch the exe from public/downloads and replace
# themselves when its version differs. Built only when agent/windows-service
# changed since the committed exe and Go is installed; otherwise the
# committed exe stays. A failed build must not stop the deploy - it falls
# back to the committed exe.
echo "==> Windows-Agent"
if ! scripts/build-windows-agent.sh --if-outdated; then
    echo "!!! Windows-Agent nicht gebaut - die eingecheckte exe bleibt" >&2
    git checkout -- public/downloads/
fi

# Ab hier wird die Seite abgeschaltet - aber erst ab hier. Composer und der
# Frontend-Build dauern ein bis zwei Minuten und brauchen keine Auszeit;
# frueher lag die Demo genau so lange auf 503. Was jetzt noch kommt, sind
# Sekunden: Migrationen und das Zuruecksetzen fassen die Datenbank an, und
# waehrend die Caches neu geschrieben werden, sind sie kurz unvollstaendig.
echo "==> Wartungsmodus an"
artisan down --retry=15 || true
# Auch bei einem Fehler zwischendurch die Seite wieder freigeben.
trap 'artisan up || true' EXIT

echo "==> Migrationen"
# DomPDF legt seine Schriftenliste hier ab und braucht Schreibrechte -
# fehlte der Ordner, endete "PDF erstellen" in einer Fehlerseite.
as_web mkdir -p storage/fonts storage/app/pdf-exports

stage database
artisan migrate --force

echo "==> Caches neu aufbauen"
artisan config:cache
artisan route:cache
artisan view:cache

if [ "$IS_DEMO" -eq 1 ]; then
    echo "==> Demo-Datenbank zuruecksetzen"
    artisan demo:reset
fi

echo "==> Fertig"
