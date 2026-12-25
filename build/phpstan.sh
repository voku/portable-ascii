#!/bin/sh
# Runs PHPStan from outside of the repository, so that composer.json stays unchanged:
#   sh build/phpstan.sh [config ...]
#
# There are two caches below ${XDG_CACHE_HOME:-$HOME/.cache}/phpstan-ascii. Both are for this user only (not in /tmp),
# because PHP executes files from them.
#   install/  PHPStan itself: one installation for all checkouts. It stays at the version of the first run.
#             Delete it to get the newest version that the constraints below allow, as CI does.
#   results/  The result cache of PHPStan: one for each checkout and config, because PHPStan drops results of
#             another checkout or config. PHPStan notices itself when results are outdated.
set -eu

phpstan_version=2.1
strict_rules_version=2.0

cd "$(dirname "$0")/.."

cache="${XDG_CACHE_HOME:-$HOME/.cache}/phpstan-ascii"
install="$cache/install/phpstan-$phpstan_version-strict-rules-$strict_rules_version"

if [ ! -d "$install" ]; then
    # Install into a new directory and rename it, so that a parallel run never sees half an installation.
    mkdir -p "$cache/install"
    new=$(mktemp -d "$cache/install/.new-XXXXXX")
    trap 'rm -rf "$new"' EXIT
    trap 'exit 1' HUP INT TERM
    composer require --working-dir="$new" --no-interaction \
        "phpstan/phpstan:^$phpstan_version" "phpstan/phpstan-strict-rules:^$strict_rules_version"
    # This fails if a parallel run was faster. Then use the installation of that run.
    php -r 'exit(@rename($argv[1], $argv[2]) || is_dir($argv[2]) ? 0 : 1);' "$new" "$install"
fi

[ "$#" -gt 0 ] || set -- phpstan.neon phpstan-php7.neon

php "$install/vendor/bin/phpstan" --version

status=0
for config in "$@"; do
    echo "$config:"
    results="$cache/results/$(pwd -P | cksum | cut -d ' ' -f 1)/$config"
    mkdir -p "$results"
    # PHPStan puts its result cache into the directory for temporary files.
    TMPDIR="$results" php "$install/vendor/bin/phpstan" analyse --no-progress -c "$config" || status=1
done

exit "$status"
