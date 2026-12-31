#!/usr/bin/env bash
# Checks the plugin and theme before they are merged, packaged or deployed.
set -euo pipefail
cd "$(dirname "$0")/.."

plugin=wp-content/plugins/devsign-core
theme=wp-content/themes/devsign
failed=0

fail() {
	echo "FAIL: $1" >&2
	failed=1
}

echo "Checking PHP syntax with PHP $(php -r 'echo PHP_VERSION;')"
while IFS= read -r file; do
	php -l "$file" > /dev/null || fail "$file"
done < <(git ls-files "$plugin/*.php" "$theme/*.php")

echo "Checking JavaScript syntax"
while IFS= read -r file; do
	node --check "$file" || fail "$file"
done < <(git ls-files "$plugin/*.js" "$theme/*.js")

echo "Checking stylesheet brackets"
while IFS= read -r file; do
	node -e '
		const css = require("fs").readFileSync(process.argv[1], "utf8").replace(/\/\*[^]*?\*\/|"[^"\n]*"/g, "");
		let open = 0;
		for (const sign of css) {
			if (sign === "{") open++;
			if (sign === "}" && --open < 0) break;
		}
		process.exit(open ? 1 : 0);
	' "$file" || fail "$file has unbalanced brackets"
done < <(git ls-files "$plugin/*.css" "$theme/*.css")

echo "Checking versions"
header=$(sed -n 's/^ \* Version: *//p' "$plugin/devsign-core.php" | tr -d '\r')
constant=$(sed -n "s/^define( 'DEVSIGN_CORE_VERSION', '\(.*\)' );.*/\1/p" "$plugin/devsign-core.php")
[ -n "$header" ] && [ "$header" = "$constant" ] || fail "Plugin header version ($header) and DEVSIGN_CORE_VERSION ($constant) differ"

echo "Checking for files that must stay private"
private=$(git ls-files | grep -E '(^|/)(wp-config\.php|\.env(\..*)?|\.mcp\.json|id_rsa|id_ed25519)$|\.(sql|log|pem|key)$|^wp-content/uploads/' || true)
[ -z "$private" ] || fail "Private files are tracked: $private"

[ "$failed" -eq 0 ] && echo "All checks passed"
exit "$failed"
