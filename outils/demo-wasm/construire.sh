#!/bin/sh
# Construit la page hôte de la démo dans docs/ (à lancer après outils/generer_demo.py).
set -e
cd "$(dirname "$0")"
DOCS=../../docs
npm ci --silent
npx esbuild hote.js --bundle --format=esm --minify --outfile=$DOCS/hote.js \
  --external:@php-wasm/web-5-2 --external:@php-wasm/web-7-4 --external:@php-wasm/web-8-0 --external:@php-wasm/web-8-1 --external:@php-wasm/web-8-2 --external:@php-wasm/web-8-3 --external:@php-wasm/web-8-4 --external:@php-wasm/web-8-5 --external:@php-wasm/node --external:@php-wasm/node-* \
  --external:./shared/icu.dat --external:worker_threads --external:fs --external:path --external:os --external:crypto --external:net --external:child_process --external:url --external:module --external:util --platform=browser --log-level=warning
rm -rf $DOCS/php && mkdir -p $DOCS/php/web-8-4
W=node_modules/@php-wasm/web-8-4
cp $W/index.js $DOCS/php/web-8-4/
for v in jspi asyncify; do
  mkdir -p $DOCS/php/web-8-4/$v
  cp $W/$v/php_8_4.js $DOCS/php/web-8-4/$v/
  cp -r $W/$v/8_4_* $DOCS/php/web-8-4/$v/
done
cp node_modules/wasm-feature-detect/dist/esm/index.js $DOCS/php/wasm-feature-detect.js
cp $W/LICENSE $DOCS/php/web-8-4/LICENSE
cp node_modules/wasm-feature-detect/LICENSE $DOCS/php/LICENSE-wasm-feature-detect 2>/dev/null || true
cp index.html 404.html $DOCS/
touch $DOCS/.nojekyll
du -sh $DOCS/php $DOCS/hote.js
