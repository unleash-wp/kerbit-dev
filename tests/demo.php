<?php
/**
 * A second run of the example content: nothing twice, and whatever the owner changed, removed or switched off stays like that.
 * A run that was cut off goes on, and what was half done becomes whole.
 *
 *     wp eval-file wp-content/themes/kerbit-dev/tests/demo.php --user=1
 *
 * What the owner made is never taken for an example, and nothing that is there changes unasked.
 *
 * Everything happens in one transaction and is taken back at the end. Needs a site with the example content.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/demo/content.php';

global $wpdb;
$failed = 0;
$check  = static function ( $is_fine, $what ) use ( &$failed ) {
	if ( ! $is_fine ) {
		++$failed;
		WP_CLI::log( "FAIL $what" );
	}
};
$counts = static fn() => array(
	(int) $wpdb->get_var( "SELECT COUNT(*) FROM $wpdb->posts WHERE post_type <> 'revision'" ), // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	(int) $wpdb->get_var( "SELECT COUNT(*) FROM $wpdb->terms" ), // phpcs:ignore WordPress.DB.DirectDatabaseQuery
);
$page   = static fn( $slug ) => get_page_by_path( $slug )->ID;

$last = (int) $wpdb->get_var( "SELECT MAX(ID) FROM $wpdb->posts" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
$wpdb->query( 'START TRANSACTION' ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
try {
	$check( ! is_wp_error( uwp_kerbit_demo_setup( array( 'kreo-pulse' ) ) ), 'the first run works' );

	// The run stops in the middle of a dish, of a page and of a menu. The next one makes them whole.
	$look  = static fn( $post ) => array( $post->post_content, $post->post_excerpt, (int) $post->menu_order, (bool) get_post_thumbnail_id( $post ), wp_get_object_terms( $post->ID, 'uwp_course', array( 'fields' => 'slugs' ) ), get_page_template_slug( $post ) );
	$whole = $counts();
	foreach ( array( array( 'uwp_dish', 'tomahawk', 'set_object_terms' ), array( 'page', 'about', 'post_updated' ), array( 'wp_navigation', 'main-menu', 'post_updated' ) ) as list( $type, $slug, $moment ) ) {
		// Made once without a stop, to have something to compare with.
		wp_delete_post( uwp_kerbit_demo_find( $type, $slug ), true );
		uwp_kerbit_demo_setup();
		$old = get_post( uwp_kerbit_demo_find( $type, $slug ) );
		$is  = $look( $old );
		$cut = static function () {
			throw new RuntimeException( 'cut off' );
		};
		wp_delete_post( $old->ID, true );
		add_action( $moment, $cut );
		$check( is_wp_error( uwp_kerbit_demo_setup() ), "$slug: the run was cut off" );
		remove_action( $moment, $cut );
		$check( ! is_wp_error( uwp_kerbit_demo_setup() ), "$slug: the next run works" );
		$new = get_post( uwp_kerbit_demo_find( $type, $slug ) );
		$check( $old->ID !== $new->ID && $is === $look( $new ), "$slug is whole after a run that was cut off" );
		$check( $whole === $counts(), "$slug is there once" );
	}
	$check( ! $wpdb->get_var( "SELECT COUNT(*) FROM $wpdb->postmeta WHERE meta_key = '_uwp_kerbit_demo_open'" ), 'nothing is left unfinished' ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

	$check( metadata_exists( 'post', $page( 'about' ), UWP_KERBIT_SAMPLE ), 'a new example is marked as one' );

	$about   = $page( 'about' );
	$credits = $page( 'credits' );
	$dish    = uwp_kerbit_demo_find( 'uwp_dish', 'tomahawk' );
	$photo   = uwp_kerbit_demo_find( 'attachment', 'steak-fire' );
	$course  = get_term_by( 'slug', 'from-the-sea', 'uwp_course' );
	wp_update_post( array( 'ID' => $about, 'post_name' => 'our-story', 'post_title' => 'Our story', 'post_content' => '<!-- wp:paragraph --><p>Mine</p><!-- /wp:paragraph -->' ) );
	wp_update_post( array( 'ID' => $credits, 'post_content' => '' ) );
	wp_update_post( array( 'ID' => $dish, 'post_name' => 'big-steak', 'menu_order' => 77 ) );
	wp_update_term( $course->term_id, 'uwp_course', array( 'slug' => 'fish', 'name' => 'Fish' ) );
	wp_trash_post( uwp_kerbit_demo_find( 'uwp_dish', 'leeks' ) );
	delete_post_meta( $photo, 'uwp_credit' );
	update_option( 'uwp_kerbit_phone', '+43 1 111' );
	update_option( 'blogdescription', 'Mine' );
	update_option( 'show_on_front', 'posts' );
	delete_option( 'site_icon' );
	$footer = get_block_template( 'kerbit-dev//footer', 'wp_template_part' )->wp_id;
	if ( $footer ) {
		wp_delete_post( $footer, true );
	}
	$before = $counts();
	$result = uwp_kerbit_demo_setup();

	$check( ! is_wp_error( $result ) && 0 === array_sum( $result ), 'the second run creates nothing: ' . wp_json_encode( $result ) );
	$check( $before === $counts(), 'as many posts and terms as before: ' . wp_json_encode( array( $before, $counts() ) ) );
	$check( 'Our story' === get_the_title( $about ) && str_contains( get_post_field( 'post_content', $about ), 'Mine' ), 'a changed page stays' );
	$check( '' === get_post_field( 'post_content', $credits ), 'an emptied page stays empty' );
	$check( 77 === (int) get_post_field( 'menu_order', $dish ), 'the order of a dish stays' );
	$check( 'Fish' === get_term( $course->term_id )->name, 'a renamed course stays' );
	$check( '' === get_post_meta( $photo, 'uwp_credit', true ), 'a removed name of a photo stays away' );
	$check( '+43 1 111' === get_option( 'uwp_kerbit_phone' ) && 'Mine' === get_option( 'blogdescription' ), 'settings stay' );
	$check( 'posts' === get_option( 'show_on_front' ), 'the choice of the start page stays' );
	$check( ! get_option( 'site_icon' ), 'a removed site icon stays away' );

	// An example that was deleted for good comes back, and the menus lead to it again.
	wp_delete_post( uwp_kerbit_demo_find( 'page', 'visit' ), true );
	uwp_kerbit_demo_setup();
	$visit = uwp_kerbit_demo_find( 'page', 'visit' );
	$menu  = get_post_field( 'post_content', uwp_kerbit_demo_find( 'wp_navigation', 'main-menu' ) );
	$check( $visit && str_contains( $menu, '"id":' . $visit . ',' ), 'the menu leads to a page that came back' );
	$check( metadata_exists( 'post', uwp_kerbit_demo_find( 'wp_navigation', 'main-menu' ), UWP_KERBIT_SAMPLE ), 'and still counts as an example' );

	// A website with content of its own, where the examples have never been.
	// The photos stay, except one and the icon, or every run would make forty of them again.
	foreach ( get_posts( array( 'post_type' => array( 'page', 'uwp_dish', 'post', 'wp_navigation' ), 'post_status' => 'any', 'numberposts' => -1, 'meta_key' => '_uwp_kerbit_demo' ) ) as $post ) { // phpcs:ignore WordPress.DB.SlowDBQuery
		wp_delete_post( $post->ID, true );
	}
	foreach ( array( 'cellar', 'site-icon' ) as $name ) {
		// Only the entry. Its files belong to the website, and the transaction brings the entry back.
		$wpdb->delete( $wpdb->posts, array( 'ID' => uwp_kerbit_demo_find( 'attachment', $name ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}
	$wpdb->query( "DELETE FROM $wpdb->termmeta WHERE meta_key = '_uwp_kerbit_demo'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	wp_cache_flush();
	foreach ( array_keys( ( require dirname( __DIR__ ) . '/demo/data.php' )['options'] ) as $name ) {
		delete_option( 'uwp_kerbit_' . $name );
	}
	foreach ( array( 'uwp_kerbit_demo', 'site_icon' ) as $name ) {
		delete_option( $name );
	}
	foreach ( array_keys( uwp_kerbit_menu_places() ) as $name ) {
		remove_theme_mod( $name );
	}
	$own = array();
	foreach ( array( 'about' => 'page', 'lobster' => 'uwp_dish', 'main-menu' => 'wp_navigation', 'visit' => 'page' ) as $slug => $type ) {
		$own[ $slug ] = wp_insert_post( array( 'post_type' => $type, 'post_name' => $slug, 'post_title' => "Mine $slug", 'post_status' => 'visit' === $slug ? 'draft' : 'publish', 'post_content' => 'Mine' ) );
	}
	$own['photo'] = wp_insert_attachment( array( 'post_mime_type' => 'image/webp', 'post_title' => 'Mine', 'post_name' => 'cellar' ), 'mine.webp' );
	$settings     = array( 'blogdescription' => 'Mine', 'timezone_string' => 'Europe/Berlin', 'time_format' => 'g:i a', 'permalink_structure' => '/%year%/%postname%/', 'show_on_front' => 'posts', 'uwp_kerbit_phone' => '+43 1 222' );
	foreach ( $settings as $name => $value ) {
		update_option( $name, $value );
	}
	$check( array( 'Mine about', 'Mine visit', 'Mine lobster', 'Mine main-menu' ) === array_intersect( array( 'Mine about', 'Mine visit', 'Mine lobster', 'Mine main-menu' ), uwp_kerbit_demo_kept() ), 'the setup names the examples it leaves out' );
	$result = uwp_kerbit_demo_setup();
	$check( ! is_wp_error( $result ) && $result['pages'] && $result['dishes'], 'the setup works beside own content: ' . wp_json_encode( $result ) );
	foreach ( $own as $slug => $id ) {
		$check( str_starts_with( get_the_title( $id ), 'Mine' ) && 'Mine' === get_post_field( 'post_content', $id ) || 'photo' === $slug, "own $slug stays" );
		$check( ! array_intersect( array( '_uwp_kerbit_demo', UWP_KERBIT_SAMPLE, 'uwp_credit' ), array_keys( get_post_meta( $id ) ) ), "own $slug is no example" );
		$check( 'photo' === $slug || ! get_posts( array( 'post_type' => get_post_type( $id ), 'post_status' => 'any', 'name' => "$slug-2" ) ), "no second $slug beside it" );
	}
	$check( ! get_term_meta( get_term_by( 'slug', 'from-the-fire', 'uwp_course' )->term_id, '_uwp_kerbit_demo', true ), 'a course of the owner is no example' );
	foreach ( $settings as $name => $value ) {
		$check( get_option( $name ) === $value, "$name stays without a word from the owner" );
	}
	$check( ! get_option( 'uwp_kerbit_street' ) && ! get_option( 'site_icon' ), 'no invented address beside own details, no icon unasked' );
	$check( array( 'front-page', 'settings' ) === array_keys( uwp_kerbit_demo_changes() ), 'the setup names what it did not change: ' . implode( ' ', array_keys( uwp_kerbit_demo_changes() ) ) );
	uwp_kerbit_demo_setup( array( 'front-page' ) );
	$check( (int) get_option( 'page_on_front' ) === uwp_kerbit_demo_find( 'page', 'home' ) && 'Mine' === get_option( 'blogdescription' ), 'one word changes one thing' );
	uwp_kerbit_demo_setup( array( 'settings' ) );
	$check( 'Mine' !== get_option( 'blogdescription' ) && get_option( 'site_icon' ) && '+43 1 222' === get_option( 'uwp_kerbit_phone' ), 'settings brings tagline and icon' );
	$check( array() === uwp_kerbit_demo_changes(), 'then nothing is left to name' );
} finally {
	// Files are no part of the transaction.
	foreach ( $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM $wpdb->posts WHERE post_type = 'attachment' AND ID > %d", $last ) ) as $id ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		wp_delete_attachment( (int) $id, true );
	}
	$wpdb->query( 'ROLLBACK' ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	wp_cache_flush();
}

if ( $failed ) {
	WP_CLI::error( "example content: $failed failed" );
}
WP_CLI::log( 'example content: 0 failed' );
