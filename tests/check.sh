#!/bin/bash
# Usage: tests/check.sh <WordPress root with this theme active and the demo set up> [site address]
wp_root=${1:?WordPress root missing}
url=$2
theme=$(cd "$(dirname "$0")/.." && pwd)
fail=0
run() { echo "== $1"; shift; "$@" || { echo "FAILED: exit $?"; fail=1; }; }

lint() {
	local bad=0 file
	while IFS= read -r file; do
		php -l "$file" >/dev/null || bad=1
	done < <(find "$theme" -name node_modules -prune -o -name '*.php' -print)
	return $bad
}

# The log is the witness for notices and warnings.
log="$wp_root/wp-content/debug.log"
: > "$log"

run 'PHP syntax' lint
run 'static rules' python3 -I "$theme/tests/static.py"
run 'behaviour with Easy Fields' wp --path="$wp_root" eval-file "$theme/tests/render.php"
run 'behaviour without Easy Fields' wp --path="$wp_root" --skip-plugins=easy-fields eval-file "$theme/tests/render.php"
run 'example content twice' wp --path="$wp_root" --user=1 eval-file "$theme/tests/demo.php"
run 'field definitions' wp --path="$wp_root" easy-fields check
run 'stored values' wp --path="$wp_root" easy-fields check --content

pages() {
	local bad=0 path want body code post
	# The permalink structure is the site's own, so ask for the post's path.
	post=$(wp --path="$wp_root" eval 'echo wp_make_link_relative( get_permalink( get_page_by_path( "how-we-open-an-oyster", OBJECT, "post" ) ) );')
	body=$(mktemp)
	for path in / /menu/ /about/ /visit/ /journal/ "$post" /dish/lobster/ /credits/ /course/from-the-sea/ '/menu/?diet=vegan' '/?s=oak' /nothing-here/; do
		want=200
		[ "$path" = /nothing-here/ ] && want=404
		code=$(curl -s -o "$body" -w '%{http_code}' "$url$path")
		[ "$code" = "$want" ] || { echo "$path: status $code"; bad=1; }
		python3 -I "$theme/tests/inline-scripts.py" < "$body" || { echo "$path: JavaScript belongs in a view.js"; bad=1; }
		[ "$(grep -o '<h1' "$body" | wc -l | tr -d ' ')" = 1 ] || { echo "$path: not exactly one h1"; bad=1; }
	done
	curl -s -o "$body" "$url/dish/lobster/"
	grep -q 'wp-block-uwp-kerbit-house-dishes__track' "$body" || { echo 'dish page: other house dishes are missing'; bad=1; }
	code=$(curl -s -o /dev/null -w '%{http_code} %{redirect_url}' "$url/dishes/?diet=vegan")
	[ "$code" = "302 $url/menu/?diet=vegan" ] || { echo "/dishes/ does not lead to the menu: $code"; bad=1; }
	curl -s "$url/?s=nothingtofind" | grep -q 'We found nothing here' || { echo 'a search without results does not say so'; bad=1; }
	[ "$(curl -s "$url/menu/?diet=vegan" | grep -c 'uwp-dish ')" != "$(curl -s "$url/menu/?diet=vegetarian" | grep -c 'uwp-dish ')" ] || { echo 'vegan and vegetarian show the same'; bad=1; }
	rm -f "$body"
	return $bad
}
[ -n "$url" ] && run 'pages' pages
[ -n "$url" ] && run 'structured data' python3 -I "$theme/tests/seo.py" "$url"

nolog() { [ ! -s "$log" ] || { head -20 "$log"; return 1; }; }
run 'PHP log empty' nolog

exit $fail
