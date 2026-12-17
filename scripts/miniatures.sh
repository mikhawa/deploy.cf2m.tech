#!/bin/sh
# Génère les miniatures des sites des stagiaires dans public/img/miniatures/<nom>.png
# Usage : scripts/miniatures.sh julia robin laetitia
# Chaque nom correspond au site https://<nom>.cf2m.tech/
# La capture se fait dans un conteneur jetable (Chromium sous Alpine) :
# rien n'est à installer sur la machine hôte, seul Docker est nécessaire.
set -eu

if [ "$#" -eq 0 ]; then
    echo "Usage : $0 nom [nom ...]" >&2
    exit 1
fi

racine=$(cd "$(dirname "$0")/.." && pwd)
mkdir -p "$racine/public/img/miniatures"

docker run --rm \
    -v "$racine/public/img/miniatures":/out \
    -e PROPRIETAIRE="$(id -u):$(id -g)" \
    node:24-alpine sh -c '
        apk add --no-cache chromium font-noto ttf-dejavu >/dev/null
        for nom in "$@"; do
            echo "Capture de https://$nom.cf2m.tech/"
            # Fenêtre 1280x800 réduite de moitié : image de 640x400
            chromium-browser --headless=new --no-sandbox --disable-gpu --hide-scrollbars \
                --lang=fr-BE --accept-lang=fr-BE,fr \
                --window-size=1280,800 --force-device-scale-factor=0.5 \
                --virtual-time-budget=10000 \
                --screenshot="/out/$nom.png" "https://$nom.cf2m.tech/" 2>/dev/null
        done
        chown -R "$PROPRIETAIRE" /out
    ' sh "$@"
