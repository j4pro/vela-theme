#!/usr/bin/env bash
# Version helpers for the release workflow (Vela theme).
#
#   version.sh current       print the version in the code
#   version.sh next          print release=, version=, previous=, bump= lines (for $GITHUB_OUTPUT)
#   version.sh set <x.y.z>   write a version into every file that carries it
#
# The next version comes from the Conventional Commit messages since the last
# vX.Y.Z tag: "feat!:" or "BREAKING CHANGE:" → major, "feat:" → minor,
# "fix:" or "perf:" → patch. Anything else (docs, chore, ci, test…) → no release.
# With no tag yet, the version already in the code is released as-is.
set -euo pipefail
cd "$(dirname "$0")/../.."

current() {
	sed -n 's/^Version:[[:space:]]*//p' style.css | head -n1 | tr -d '[:space:]'; echo
}

next() {
	local last subjects bodies bump major minor patch
	last=$(git describe --tags --abbrev=0 --match 'v[0-9]*.[0-9]*.[0-9]*' 2>/dev/null || true)
	if [ -z "$last" ]; then
		printf 'release=true\nversion=%s\nprevious=\nbump=initial\n' "$(current)"
		return
	fi
	subjects=$(git log --format=%s "$last..HEAD")
	bodies=$(git log --format=%b "$last..HEAD")
	bump=none
	if grep -qE '^[a-z]+(\([^)]*\))?!:' <<<"$subjects" || grep -qE '^BREAKING[ -]CHANGE:' <<<"$bodies"; then
		bump=major
	elif grep -qE '^feat(\([^)]*\))?:' <<<"$subjects"; then
		bump=minor
	elif grep -qE '^(fix|perf)(\([^)]*\))?:' <<<"$subjects"; then
		bump=patch
	fi
	if [ "$bump" = none ]; then
		printf 'release=false\nversion=%s\nprevious=%s\nbump=none\n' "${last#v}" "${last#v}"
		return
	fi
	IFS=. read -r major minor patch <<<"${last#v}"
	case "$bump" in
		major) major=$((major + 1)); minor=0; patch=0 ;;
		minor) minor=$((minor + 1)); patch=0 ;;
		patch) patch=$((patch + 1)) ;;
	esac
	printf 'release=true\nversion=%s\nprevious=%s\nbump=%s\n' "$major.$minor.$patch" "${last#v}" "$bump"
}

set_version() {
	local v=${1:-}
	[[ "$v" =~ ^[0-9]+\.[0-9]+\.[0-9]+$ ]] || { echo "usage: version.sh set <x.y.z>" >&2; exit 1; }
	sed -i.bak -E "s/^(Version:[[:space:]]*).*/\\1$v/" style.css
	sed -i.bak -E "s/(define\\( 'VELA_VERSION', ')[^']*('[[:space:]]*\\);)/\\1$v\\2/" functions.php
	rm -f style.css.bak functions.php.bak
	npm version "$v" --no-git-tag-version --allow-same-version >/dev/null
}

case "${1:-}" in
	current) current ;;
	next) next ;;
	set) set_version "${2:-}" ;;
	*) echo "usage: version.sh current | next | set <x.y.z>" >&2; exit 1 ;;
esac
