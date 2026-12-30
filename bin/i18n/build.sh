#!/usr/bin/env bash
# Regenerate languages/: POT from the source, .po from bin/i18n/translations.py, then .mo + .l10n.php.
#
#   bin/i18n/build.sh                      uses WP-CLI on your PATH
#   WP="docker compose run --rm -T wpcli wp" WP_PATH=wp-content/themes/vela bin/i18n/build.sh
#                                          WP-CLI in a container: WP_PATH is this folder as the container sees it
set -euo pipefail
cd "$(dirname "$0")/../.."
WP="${WP:-wp}"
P="${WP_PATH:-.}"
$WP i18n make-pot "$P" "$P/languages/vela.pot" --domain=vela --exclude=node_modules,assets/js,bin --skip-audit
python3 bin/i18n/build.py
$WP i18n make-mo "$P/languages"
$WP i18n make-php "$P/languages"
