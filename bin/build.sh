#!/usr/bin/env bash
# Builds installable ZIP files from the last commit into build/.
set -euo pipefail
cd "$(dirname "$0")/.."

rm -rf build
mkdir build

pack() {
	git -c core.autocrlf=false -c core.eol=lf archive --format=zip --prefix="$2/" --output="build/$2.zip" "HEAD:$1/$2"
	echo "build/$2.zip"
}

pack wp-content/plugins devsign-core
pack wp-content/themes devsign
