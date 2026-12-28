#!/usr/bin/env bash
# Builds the installable plugin: build/la-pyme-erp/ and its zip.
# Only the files listed here ship, so development files cannot leak in.
# With a version argument, fails unless every version in the plugin matches it.
set -euo pipefail

slug=la-pyme-erp
cd "$(dirname "$0")/.."

version=$(sed -nE 's/^ \* Version: +//p' "$slug.php")
stable_tag=$(sed -nE 's/^Stable tag: +//p' readme.txt)
expected=${1:-$version}

if [[ -z $version || $version != "$expected" || $stable_tag != "$expected" ]]; then
	echo "Version mismatch: expected $expected, $slug.php has $version, readme.txt has $stable_tag" >&2
	exit 1
fi
if ! grep -qxF "= $expected =" readme.txt; then
	echo "readme.txt has no changelog entry for $expected" >&2
	exit 1
fi

rm -rf build
mkdir -p "build/$slug"
cp "$slug.php" readme.txt LICENSE "build/$slug/"
(cd build && zip -qr "$slug.zip" "$slug")
echo "build/$slug.zip ($version)"
