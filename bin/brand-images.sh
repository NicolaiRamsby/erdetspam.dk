#!/usr/bin/env bash
# Remakes the pictures that are derived from the design: the shared-link picture and the icons.
# Needs Google Chrome and ImageMagick, and the site running locally (default http://localhost:8000).
set -euo pipefail

base_url="${1:-http://localhost:8000}"
public="$(cd "$(dirname "$0")/../public" && pwd)"
chrome="${CHROME:-/Applications/Google Chrome.app/Contents/MacOS/Google Chrome}"
brand="#1E5B4F"
tmp="$(mktemp -d)"
trap 'rm -rf "$tmp"' EXIT

photograph() { # url, width, height, output
    "$chrome" --headless=new --disable-gpu --hide-scrollbars --force-device-scale-factor=1 \
        --default-background-color=00000000 --virtual-time-budget=4000 \
        --window-size="$2,$3" --screenshot="$4" "$1" >/dev/null 2>&1
}

icon_page() { # size, background, output
    printf '<body style="margin:0;background:%s"><img src="file://%s/favicon.svg" width="%s" height="%s" style="display:block">' \
        "$2" "$public" "$1" "$1" > "$tmp/icon.html"
    photograph "file://$tmp/icon.html" "$1" "$1" "$3"
}

photograph "$base_url/preview/share-image" 1200 630 "$public/share.png"

icon_page 256 transparent "$tmp/icon.png"
magick "$tmp/icon.png" -define icon:auto-resize=48,32,16 "$public/favicon.ico"

# A phone fills transparent corners with black and rounds the icon itself, so this one is a full square.
icon_page 180 "$brand" "$public/apple-touch-icon.png"

echo "Made share.png, favicon.ico and apple-touch-icon.png in $public"
