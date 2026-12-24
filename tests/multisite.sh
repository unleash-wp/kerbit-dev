#!/bin/bash
# Fresh multisite, demo set up on a subsite after switch_to_blog(), then on the main site with WP-CLI. Creates and drops its own database.
# Usage: tests/multisite.sh <WordPress root to copy core from> <Easy Fields zip> <MySQL socket> <work folder>
src=${1:?} zip=${2:?} sock=${3:?} work=${4:?}/kerbit-multisite
theme=$(cd "$(dirname "$0")/.." && pwd)
db=theme_kerbit_multisite
fail=0
[ -e "$work" ] && { echo "$work exists"; exit 1; }
mkdir -p "$work" && rsync -a --exclude /wp-content --exclude /wp-config.php "$src/" "$work/"
mkdir -p "$work/wp-content/plugins" "$work/wp-content/themes"
cp -RL "$src/wp-content/themes/twentytwentyfive" "$work/wp-content/themes/" || exit 1
ln -s "$theme" "$work/wp-content/themes/kerbit-dev"
unzip -q "$zip" -d "$work/wp-content/plugins"
mysql -uroot -S "$sock" -e "create database $db character set utf8mb4" || exit 1
w() { wp --path="$work" "$@"; }
w config create --dbname=$db --dbuser=root --dbhost="localhost:$sock" --skip-check --extra-php <<'PHP'
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
define( 'WP_HTTP_BLOCK_EXTERNAL', true );
PHP
w core multisite-install --url=http://kerbit.test --title=Network --admin_user=test --admin_password=test --admin_email=test@example.com --skip-email --skip-config >/dev/null || fail=1
w config set MULTISITE true --raw >/dev/null
w config set SUBDOMAIN_INSTALL false --raw >/dev/null
w config set DOMAIN_CURRENT_SITE kerbit.test >/dev/null
w config set PATH_CURRENT_SITE / >/dev/null
w config set SITE_ID_CURRENT_SITE 1 --raw >/dev/null
w config set BLOG_ID_CURRENT_SITE 1 --raw >/dev/null
w plugin activate easy-fields --network >/dev/null || fail=1
w theme enable kerbit-dev --network >/dev/null || fail=1
w theme activate twentytwentyfive >/dev/null || fail=1
w site create --slug=demo >/dev/null || fail=1
w --url=http://kerbit.test/demo theme activate kerbit-dev >/dev/null || fail=1
: > "$work/wp-content/debug.log"

w --user=1 eval '
switch_to_blog( 2 );
require get_theme_root( "kerbit-dev" ) . "/kerbit-dev/demo/content.php";
$first  = uwp_kerbit_demo_setup( array( "front-page", "settings", "drafts", "kreo-pulse" ) );
$second = uwp_kerbit_demo_setup();
$data   = require get_theme_root( "kerbit-dev" ) . "/kerbit-dev/demo/data.php";
$fails  = array();
if ( is_wp_error( $first ) || count( $data["dishes"] ) !== $first["dishes"] || count( $data["pages"] ) !== $first["pages"] || count( $data["posts"] ) !== $first["posts"] ) { $fails[] = "first run " . wp_json_encode( $first ); }
if ( is_wp_error( $second ) || 0 !== array_sum( $second ) ) { $fails[] = "second run " . wp_json_encode( $second ); }
$front = (string) get_post_field( "post_content", (int) get_option( "page_on_front" ) );
if ( ! str_contains( $front, "kerbit.test\/demo\/menu" ) && ! str_contains( $front, "kerbit.test/demo/menu" ) ) { $fails[] = "links do not point to the subsite"; }
if ( "page-sections" !== get_post_meta( get_page_by_path( "menu" )->ID, "_wp_page_template", true ) ) { $fails[] = "menu page template"; }
$footer = get_posts( array( "post_type" => "wp_template_part", "name" => "footer" ) );
if ( ! $footer || ! str_contains( $footer[0]->post_content, "wp:uwp-kerbit/social" ) ) { $fails[] = "footer is empty"; }
restore_current_blog();
if ( get_posts( array( "post_type" => "uwp_dish" ) ) ) { $fails[] = "main site got dishes"; }
echo implode( "\n", $fails ), $fails ? "\n" : "subsite setup: ok\n";
exit( $fails ? 1 : 0 );
' || fail=1

w --url=http://kerbit.test/demo eval '
$html = do_blocks( get_post_field( "post_content", (int) get_option( "page_on_front" ) ) );
$ok = str_contains( $html, "Tomahawk for two" ) && str_contains( $html, "aria-current=\"date\"" ) && str_contains( $html, "<h1" );
echo $ok ? "subsite renders: ok\n" : "subsite renders: FAIL\n";
exit( $ok ? 0 : 1 );
' || fail=1

# The agency stands in the footer only when it was asked for by name.
agency() {
	[ "$(w eval 'echo str_contains( do_blocks( "<!-- wp:template-part {\"slug\":\"footer\"} /-->" ), "kreo-pulse.com" ) ? "yes" : "no";')" = "$1" ] && echo "agency $2: ok" || { echo "agency $2: FAIL"; fail=1; }
}

# A new website: first without a word, then with all of them.
w theme activate kerbit-dev >/dev/null || fail=1
w option update permalink_structure '' >/dev/null || fail=1
setup="$work/wp-content/themes/kerbit-dev/demo/setup.php"
said=$(w --user=1 eval-file "$setup") || fail=1
for key in permalinks front-page settings drafts; do
	grep -q "add \"$key\"" <<<"$said" || { echo "setup does not name $key"; fail=1; }
done
grep -q kreo <<<"$said" && { echo 'setup offers the line of the agency'; fail=1; }
agency no 'without a word'
w eval '
$fails = array();
if ( "publish" !== get_post_status( 1 ) || "publish" !== get_post_status( 2 ) ) { $fails[] = "the first post and page of WordPress are gone"; }
if ( get_option( "permalink_structure" ) || "posts" !== get_option( "show_on_front" ) || get_option( "site_icon" ) ) { $fails[] = "a setting changed unasked"; }
foreach ( get_posts( array( "post_type" => "any", "numberposts" => -1, "meta_key" => "_uwp_kerbit_demo", "post__not_in" => wp_list_pluck( get_posts( array( "post_type" => "attachment", "numberposts" => -1 ) ), "ID" ) ) ) as $post ) { wp_delete_post( $post->ID, true ); }
foreach ( get_posts( array( "post_type" => "wp_navigation", "numberposts" => -1 ) ) as $post ) { wp_delete_post( $post->ID, true ); }
echo implode( "\n", $fails ), $fails ? "\n" : "a new website keeps what it has: ok\n";
exit( $fails ? 1 : 0 );
' || fail=1
said=$(w --user=1 eval-file "$setup" all) || fail=1
grep -q 'Not done' <<<"$said" && { echo "$said"; fail=1; }
agency no 'with all'
w eval '
$fails = array();
$menu  = get_post_field( "post_content", uwp_kerbit_menu_id( "uwp_kerbit_main_menu" ) );
if ( ! str_contains( $menu, "kerbit.test/course/small-plates/" ) ) { $fails[] = "courses in the menu have no readable address: $menu"; }
if ( "draft" !== get_post_status( 1 ) || "draft" !== get_post_status( 2 ) ) { $fails[] = "the examples of WordPress are no drafts"; }
if ( "page" !== get_option( "show_on_front" ) || "Home" !== get_the_title( get_option( "page_on_front" ) ) ) { $fails[] = "start page"; }
echo implode( "\n", $fails ), $fails ? "\n" : "a new website with all: ok\n";
exit( $fails ? 1 : 0 );
' || fail=1
w --user=1 eval-file "$setup" kreo-pulse >/dev/null || fail=1
agency yes 'with kreo-pulse'
grep -q Unknown <<<"$(w --user=1 eval-file "$setup" everything 2>&1)" || { echo 'an unknown word is not refused'; fail=1; }

[ -s "$work/wp-content/debug.log" ] && { head -20 "$work/wp-content/debug.log"; fail=1; }
mysql -uroot -S "$sock" -e "drop database $db"
# The theme is linked in: remove the link first so nothing follows it.
rm "$work/wp-content/themes/kerbit-dev" && rm -rf "$work"
exit $fail
