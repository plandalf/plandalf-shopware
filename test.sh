#!/bin/bash
set -eu
cd "$(dirname "$0")"
./build.sh
find src tests -name '*.php' -exec php -l {} \;
node tests/admin.cjs
php tests/test.php "${1:-.sandbox/6.7/vendor/autoload.php}"
unzip -tq dist/PlandalfCheckout.zip
