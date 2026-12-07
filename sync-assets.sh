#!/bin/sh
# copy the shared town assets into every challenge's public directory
set -e
root=$(cd "$(dirname "$0")" && pwd)
for pub in "$root"/*/source/public; do
  mkdir -p "$pub/assets/fonts"
  cp "$root/assets/town.css" "$root/assets/town.js" "$pub/assets/"
  cp "$root/assets/fonts/"* "$pub/assets/fonts/"
done
echo "synced town assets to $(ls -d "$root"/*/source/public | wc -l) venues"
