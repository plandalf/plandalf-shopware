#!/bin/bash
set -eu
cd "$(dirname "$0")"
out=src/Resources/public/administration
mkdir -p "$out/js" "$out/.vite" dist
node --check src/Resources/app/administration/src/main.js
cp src/Resources/app/administration/src/main.js "$out/js/plandalf-checkout.js"
cat > "$out/.vite/entrypoints.json" <<'JSON'
{
  "base": "/bundles/plandalfcheckout/administration/",
  "entryPoints": {
    "plandalf-checkout": {
      "js": ["/bundles/plandalfcheckout/administration/js/plandalf-checkout.js"],
      "css": [], "dynamic": [], "preload": [], "legacy": false
    }
  },
  "legacy": false, "metadatas": {}, "viteServer": null
}
JSON
rm -f dist/PlandalfCheckout.zip
tmp=$(mktemp -d)
trap 'rm -rf "$tmp"' EXIT
mkdir "$tmp/PlandalfCheckout"
mkdir "$tmp/PlandalfCheckout/src"
cp -R src/*.php src/Resources "$tmp/PlandalfCheckout/src/"
cp composer.json LICENSE README.md CHANGELOG.md "$tmp/PlandalfCheckout/"
dest=$PWD/dist/PlandalfCheckout.zip
(cd "$tmp" && zip -qrX "$dest" PlandalfCheckout -x '*/.DS_Store')
