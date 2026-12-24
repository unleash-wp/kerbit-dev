<?php
/**
 * Builds the example website with the abilities of Easy Fields, the way an assistant works for a customer.
 *
 *     require 'path/to/demo/content.php';
 *     $result = uwp_kerbit_demo_setup(); // Array of counts, or WP_Error.
 *
 * It only adds. What changes something that is there already happens only when it is named, see uwp_kerbit_demo_changes().
 * In a multisite the call may follow switch_to_blog(). The current user needs the rights of an administrator. Safe to run twice: what exists stays as it is.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/credits.php';
require_once __DIR__ . '/gallery.php';

/**
 * @param string[] $allowed Keys of uwp_kerbit_demo_changes() that may change what is there.
 * @return array|WP_Error Number of items created, by kind.
 */
function uwp_kerbit_demo_setup( array $allowed = array() ) {
	if ( ! defined( 'EASY_FIELDS_VERSION' ) ) {
		return new WP_Error( 'uwp_kerbit_demo', 'Activate Easy Fields first.' );
	}
	if ( 'kerbit-dev' !== get_option( 'template' ) ) {
		return new WP_Error( 'uwp_kerbit_demo', 'Activate the theme kerbit-dev first.' );
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return new WP_Error( 'uwp_kerbit_demo', 'Run this as an administrator, for example with --user=1.' );
	}

	uwp_kerbit_demo_load_theme();

	$data    = require __DIR__ . '/data.php';
	$created = array( 'photos' => 0, 'options' => 0, 'dishes' => 0, 'pages' => 0, 'posts' => 0 );
	$menus   = array( 'uwp_kerbit_main_menu' => 'menu', 'uwp_kerbit_explore_menu' => 'explore', 'uwp_kerbit_courses_menu' => 'served', 'uwp_kerbit_legal_menu' => 'legal' );

	try {
		uwp_kerbit_demo_clear();
		if ( in_array( 'permalinks', $allowed, true ) ) {
			uwp_kerbit_demo_permalinks(); // First, because menus and texts keep the addresses.
		}
		$photos = uwp_kerbit_demo_photos( $data['photos'], $created );
		uwp_kerbit_demo_options( $data['options'], $created );
		uwp_kerbit_demo_dishes( $data, $photos, $created );
		uwp_kerbit_demo_pages( $data, $photos, $created );
		foreach ( $menus as $setting => $key ) {
			uwp_kerbit_demo_menu( uwp_kerbit_menu_places()[ $setting ][0], $setting, uwp_kerbit_demo_resolve( $data[ $key ], $photos ) );
		}
		uwp_kerbit_demo_posts( $data['posts'], $data['categories'], $photos, $created );

		$changes = array(
			'front-page' => 'uwp_kerbit_demo_start_page',
			'settings'   => 'uwp_kerbit_demo_settings',
			'drafts'     => 'uwp_kerbit_demo_drafts',
			'kreo-pulse' => 'uwp_kerbit_demo_footer', // Only for the demo of UnleashWP, so no message offers it.
		);
		foreach ( array_intersect_key( $changes, array_flip( $allowed ) ) as $change ) {
			$change();
		}
	} catch ( RuntimeException $error ) {
		return new WP_Error( 'uwp_kerbit_demo', $error->getMessage() );
	}
	update_option( 'uwp_kerbit_demo', 1, false );

	return $created;
}

/**
 * What the setup would change on this website, each with what is there now. Nothing of it happens without its key.
 *
 * @return string[]
 */
function uwp_kerbit_demo_changes() {
	$changes = array();
	$home    = uwp_kerbit_demo_find( 'page', 'home' );
	$front   = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;
	if ( ! get_option( 'permalink_structure' ) ) {
		$changes['permalinks'] = 'Use readable addresses such as /menu/. The links of the examples need them.';
	}
	if ( $home && $front !== $home ) {
		$changes['front-page'] = $front
			? sprintf( 'Show the example start page in the place of "%s". That page stays.', uwp_kerbit_plain( get_the_title( $front ) ) )
			: 'Show the example start page in the place of your latest posts. They move to the page "Journal".';
	}
	if ( array_diff_assoc( uwp_kerbit_demo_site(), array_map( 'get_option', array_combine( array_keys( uwp_kerbit_demo_site() ), array_keys( uwp_kerbit_demo_site() ) ) ) ) ) {
		$changes['settings'] = sprintf( 'Use the tagline, the time zone and the dates of the example. The tagline is "%s" now. Without a site icon you get that of the example.', uwp_kerbit_plain( get_option( 'blogdescription' ) ) );
	}
	$untouched = uwp_kerbit_demo_untouched();
	if ( $untouched ) {
		$changes['drafts'] = sprintf( 'Turn what WordPress brings along into drafts, nobody has changed it yet: "%s".', uwp_kerbit_plain( implode( '", "', array_map( 'get_the_title', $untouched ) ) ) );
	}

	return $changes;
}

/**
 * What the owner made under the address of an example, or filled in. It stays, and that example is left out.
 *
 * @return string[] Titles.
 */
function uwp_kerbit_demo_kept() {
	uwp_kerbit_demo_load_theme();
	$data  = require __DIR__ . '/data.php';
	$names = array( 'page' => array_keys( $data['pages'] ), 'uwp_dish' => array_keys( $data['dishes'] ), 'post' => array_keys( $data['posts'] ), 'wp_navigation' => array_map( 'sanitize_title', array_column( uwp_kerbit_menu_places(), 0 ) ) );
	$kept  = array();
	foreach ( $names as $type => $slugs ) {
		foreach ( $slugs as $slug ) {
			$id = uwp_kerbit_demo_own( $type, $slug );
			if ( $id && ! uwp_kerbit_demo_find( $type, $slug ) ) {
				$kept[] = uwp_kerbit_plain( get_the_title( $id ) );
			}
		}
	}

	return ! get_option( 'uwp_kerbit_demo' ) && uwp_kerbit_demo_has_details( $data['options'] ) ? array_merge( $kept, array( 'Venue details' ) ) : $kept;
}

/** After switch_to_blog() the loaded theme can be another one. Then the content types and blocks are missing. */
function uwp_kerbit_demo_load_theme() {
	if ( function_exists( 'uwp_kerbit_register_content' ) ) {
		return;
	}
	require_once get_theme_root( 'kerbit-dev' ) . '/kerbit-dev/functions.php';
	uwp_kerbit_register_content();
	uwp_kerbit_register_venue_page();
	uwp_kerbit_register_dish_fields();
	uwp_kerbit_register_credit();
	uwp_kerbit_demo_register_blocks();
	// WordPress adds align and anchor on init, and that is over by now.
	WP_Block_Supports::init();
}

/** The abilities only need the fields of the blocks. Styles and scripts load when a visitor opens the page. */
function uwp_kerbit_demo_register_blocks() {
	foreach ( glob( get_theme_root( 'kerbit-dev' ) . '/kerbit-dev/blocks/*/block.php' ) as $file ) {
		$args = array_diff_key( require $file, array_flip( array( 'style', 'editor_style', 'editor_script', 'view_script_module' ) ) );
		if ( isset( $args['extends'] ) ) {
			continue; // Only fields for a block of WordPress.
		}
		register_block_type( $args['name'], array( 'render_callback' => 'uwp_kerbit_render_block' ) + $args );
	}
}

/** Calls an ability of Easy Fields. A refusal stops the setup, with the reason. */
function uwp_kerbit_demo_ability( $name, array $input ) {
	$result = wp_get_ability( 'easy-fields/' . $name )->execute( $input );
	if ( is_wp_error( $result ) ) {
		throw new RuntimeException( $name . ': ' . $result->get_error_message() . ' ' . wp_json_encode( $result->get_error_data() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped
	}

	return $result;
}

/** Settings of WordPress itself. No ability covers them. */
function uwp_kerbit_demo_site() {
	return array(
		'blogdescription' => 'Restaurant with an oak fire in Vienna',
		'timezone_string' => 'Europe/Vienna',
		'time_format'     => 'H:i',
		'date_format'     => 'j F Y',
		'start_of_week'   => '1',
	);
}

function uwp_kerbit_demo_settings() {
	foreach ( uwp_kerbit_demo_site() as $name => $value ) {
		update_option( $name, $value );
	}
	uwp_kerbit_demo_icon();
}

/** Only for a website without readable addresses. */
function uwp_kerbit_demo_permalinks() {
	global $wp_rewrite;

	if ( get_option( 'permalink_structure' ) ) {
		return;
	}
	update_option( 'permalink_structure', '/%postname%/' );
	$wp_rewrite->init();
	uwp_kerbit_register_content(); // Content types get readable addresses only when they register after this.
	delete_option( 'rewrite_rules' ); // The next visit writes them again.
	if ( ! is_multisite() ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/misc.php';
		save_mod_rewrite_rules(); // The file .htaccess, where the server has one.
	}
}

/**
 * The post and the page every new WordPress brings along, as long as nobody has changed them.
 *
 * @return int[]
 */
function uwp_kerbit_demo_untouched() {
	// Known by what the installation puts in, because titles and addresses are in the language of the website.
	$hello  = get_comments( array( 'post_id' => 1, 'author_email' => 'wapuu@wordpress.example', 'count' => true ) );
	$sample = get_post( 2 );
	$found  = array( $hello ? 1 : 0, $sample && 'page' === $sample->post_type && str_contains( $sample->post_content, '/wp-admin/' ) ? 2 : 0 );

	return array_filter(
		$found,
		static function ( $id ) {
			$post = $id ? get_post( $id ) : null;
			return $post && 'publish' === $post->post_status && $post->post_modified_gmt === $post->post_date_gmt;
		}
	);
}

function uwp_kerbit_demo_drafts() {
	foreach ( uwp_kerbit_demo_untouched() as $id ) {
		wp_update_post( array( 'ID' => $id, 'post_status' => 'draft' ) );
	}
}

/** The ID of an example, also from the trash, so it does not come back. Each has a note of its name, because its address can change. */
function uwp_kerbit_demo_find( $type, $slug ) {
	$found = get_posts( array( 'post_type' => $type, 'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future', 'inherit', 'trash' ), 'fields' => 'ids', 'numberposts' => 1, 'meta_key' => '_uwp_kerbit_demo', 'meta_value' => $slug ) ); // phpcs:ignore WordPress.DB.SlowDBQuery -- Runs only while the example content is made.

	return $found[0] ?? 0;
}

/** The ID of what somebody else made under the address of an example. */
function uwp_kerbit_demo_own( $type, $slug ) {
	$found = get_posts( array( 'post_type' => $type, 'post_status' => 'any', 'fields' => 'ids', 'numberposts' => 1, 'name' => $slug ) );

	return $found && ! metadata_exists( 'post', $found[0], '_uwp_kerbit_demo' ) ? $found[0] : 0;
}

/** Makes a post with $make and marks it as unfinished from its first moment, until uwp_kerbit_demo_done(). */
function uwp_kerbit_demo_make( $slug, callable $make ) {
	$mark = static function ( $id ) use ( $slug ) {
		add_post_meta( $id, '_uwp_kerbit_demo', $slug, true );
		add_post_meta( $id, '_uwp_kerbit_demo_open', 1, true );
	};
	add_action( 'wp_insert_post', $mark );
	add_action( 'add_attachment', $mark );
	try {
		return $make();
	} finally {
		remove_action( 'wp_insert_post', $mark );
		remove_action( 'add_attachment', $mark );
	}
}

/** It counts as an example until somebody changes it, see inc/site-plan.php. */
function uwp_kerbit_demo_done( $id ) {
	delete_post_meta( $id, '_uwp_kerbit_demo_open' );
	add_post_meta( $id, UWP_KERBIT_SAMPLE, 1, true );
}

/** Takes away what a run left half done when it was cut off, so this run makes it again as a whole. */
function uwp_kerbit_demo_clear() {
	$open = get_posts( array( 'post_type' => array( 'attachment', 'uwp_dish', 'page', 'post', 'wp_navigation' ), 'post_status' => array( 'publish', 'inherit' ), 'meta_key' => '_uwp_kerbit_demo_open', 'numberposts' => -1 ) ); // phpcs:ignore WordPress.DB.SlowDBQuery -- Runs only while the example content is made.
	foreach ( $open as $post ) {
		wp_delete_post( $post->ID, true );
	}
}

/** The ID of a course or category for the example content. It is made unless it exists, also under a new name. One of the owner is used as it is. */
function uwp_kerbit_demo_term( $taxonomy, $slug, $name, $description ) {
	$found = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => false, 'fields' => 'ids', 'meta_key' => '_uwp_kerbit_demo', 'meta_value' => $slug ) ); // phpcs:ignore WordPress.DB.SlowDBQuery -- Runs only while the example content is made.
	if ( $found ) {
		return $found[0];
	}
	$own = get_term_by( 'slug', $slug, $taxonomy );
	if ( $own ) {
		return $own->term_id;
	}
	$term = wp_insert_term( $name, $taxonomy, array( 'slug' => $slug, 'description' => $description ) );
	add_term_meta( (int) $term['term_id'], '_uwp_kerbit_demo', $slug, true );

	return (int) $term['term_id'];
}

function uwp_kerbit_demo_photos( array $photos, array &$created ) {
	// Smaller files than the default of WordPress, and no difference to see.
	add_filter( 'wp_editor_set_quality', 'uwp_kerbit_demo_quality' );

	$ids = array();
	foreach ( $photos as $name => $photo ) {
		$ids[ $name ] = uwp_kerbit_demo_find( 'attachment', $name );
		if ( ! $ids[ $name ] ) {
			$ids[ $name ] = uwp_kerbit_demo_make( $name, static fn() => uwp_kerbit_demo_import( 'photos/' . $name . '.webp', $photo['alt'] ) );
			add_post_meta( $ids[ $name ], 'uwp_credit', $photo['author'], true );
			uwp_kerbit_demo_done( $ids[ $name ] );
			++$created['photos'];
		}
	}
	remove_filter( 'wp_editor_set_quality', 'uwp_kerbit_demo_quality' );

	return $ids;
}

/** The icon in the browser tab, unless the website has one. */
function uwp_kerbit_demo_icon() {
	if ( get_option( 'site_icon' ) ) {
		return;
	}
	$id = uwp_kerbit_demo_find( 'attachment', 'site-icon' );
	if ( ! $id ) {
		$id = uwp_kerbit_demo_make( 'site-icon', static fn() => uwp_kerbit_demo_import( 'site-icon.png', 'Ember & Oak' ) );
		uwp_kerbit_demo_done( $id );
	}
	update_option( 'site_icon', $id );
}

/** @return int The ID of the new file in the media library. */
function uwp_kerbit_demo_import( $file, $alt ) {
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents, WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- import-media takes a local file only as base64.
	$data = base64_encode( file_get_contents( __DIR__ . '/' . $file ) );

	return uwp_kerbit_demo_ability( 'import-media', array( 'data' => $data, 'filename' => basename( $file ), 'alt' => $alt ) )['id'];
}

function uwp_kerbit_demo_quality() {
	return 50;
}

/** Whether somebody has filled in one of these details. */
function uwp_kerbit_demo_has_details( array $values ) {
	return array() !== array_filter( array_keys( $values ), static fn( $name ) => ! in_array( get_option( "uwp_kerbit_$name", '' ), array( '', false, null ), true ) );
}

/** Venue details, all or none: half an invented address beside a real one would be worse than an empty line. */
function uwp_kerbit_demo_options( array $values, array &$created ) {
	if ( get_option( 'uwp_kerbit_demo' ) || uwp_kerbit_demo_has_details( $values ) ) {
		return;
	}
	uwp_kerbit_demo_ability( 'update-options-values', array( 'page' => 'uwp-kerbit-venue', 'values' => $values ) );
	$created['options'] = count( $values );
}

/** Builds a page, post or dish unless it or one of the owner exists. Returns its ID and whether it is new. A new one needs uwp_kerbit_demo_done() at the end. */
function uwp_kerbit_demo_build( $type, $slug, array $item ) {
	$id = uwp_kerbit_demo_find( $type, $slug );
	if ( $id || uwp_kerbit_demo_own( $type, $slug ) ) {
		return array( $id, false );
	}

	$input = array( 'post_type' => $type, 'slug' => $slug, 'status' => 'publish' ) + array_intersect_key( $item, array_flip( array( 'title', 'fields', 'blocks' ) ) );

	return array( uwp_kerbit_demo_make( $slug, static fn() => uwp_kerbit_demo_ability( 'build-page', $input )['post_id'] ), true );
}

function uwp_kerbit_demo_dishes( array $data, array $photos, array &$created ) {
	$courses = array();
	foreach ( $data['courses'] as $slug => list( $name, $description ) ) {
		$courses[ $slug ] = uwp_kerbit_demo_term( 'uwp_course', $slug, $name, $description );
	}

	$order = 0;
	foreach ( $data['dishes'] as $slug => $dish ) {
		list( $id, $is_new ) = uwp_kerbit_demo_build( 'uwp_dish', $slug, $dish );
		++$order;
		if ( ! $is_new ) {
			continue;
		}
		// build-page knows neither terms, featured image nor menu order.
		wp_set_object_terms( $id, $courses[ $dish['course'] ], 'uwp_course' );
		wp_update_post( array( 'ID' => $id, 'menu_order' => $order ) );
		if ( isset( $dish['photo'] ) ) {
			set_post_thumbnail( $id, $photos[ $dish['photo'] ] );
		}
		uwp_kerbit_demo_done( $id );
		++$created['dishes'];
	}
}

/** Puts IDs and addresses in the place of photo:name and page:slug. */
function uwp_kerbit_demo_resolve( $value, array $photos ) {
	if ( is_array( $value ) ) {
		return array_map( static fn( $inner ) => uwp_kerbit_demo_resolve( $inner, $photos ), $value );
	}
	if ( is_string( $value ) && str_starts_with( $value, 'photo:' ) ) {
		return $photos[ substr( $value, 6 ) ];
	}
	if ( is_string( $value ) && str_starts_with( $value, 'page:' ) ) {
		list( $slug, $anchor ) = explode( '#', substr( $value, 5 ) . '#' );

		return home_url( '/' . $slug . '/' ) . ( '' === $anchor ? '' : '#' . $anchor );
	}
	if ( is_string( $value ) && str_starts_with( $value, 'course:' ) ) {
		return get_term_link( uwp_kerbit_demo_term( 'uwp_course', substr( $value, 7 ), '', '' ), 'uwp_course' );
	}

	return $value;
}

/** build-page does not take the anchor of a block, so it is added afterwards. */
function uwp_kerbit_demo_anchors( $post_id, array $anchors ) {
	if ( array() === $anchors ) {
		return;
	}
	$blocks = parse_blocks( get_post_field( 'post_content', $post_id ) );
	$named  = array_values( array_filter( array_keys( $blocks ), static fn( $at ) => null !== $blocks[ $at ]['blockName'] ) );
	foreach ( $anchors as $position => $anchor ) {
		$blocks[ $named[ $position ] ]['attrs']['anchor'] = $anchor;
	}
	wp_update_post( array( 'ID' => $post_id, 'post_content' => wp_slash( serialize_blocks( $blocks ) ) ) );
}

/** Markup build-page cannot make, each before the block that stands at its position. Markup with photos is a function that gets their ids. */
function uwp_kerbit_demo_insert( $post_id, array $markup, array $photos ) {
	if ( array() === $markup ) {
		return;
	}
	$blocks = array_values( array_filter( parse_blocks( get_post_field( 'post_content', $post_id ) ), static fn( $block ) => null !== $block['blockName'] ) );
	foreach ( $markup as $position => $content ) {
		array_splice( $blocks, $position, 0, parse_blocks( is_callable( $content ) ? $content( $photos ) : $content ) );
	}
	wp_update_post( array( 'ID' => $post_id, 'post_content' => wp_slash( serialize_blocks( $blocks ) ) ) );
}

function uwp_kerbit_demo_pages( array $data, array $photos, array &$created ) {
	foreach ( $data['pages'] as $slug => $page ) {
		list( $id, $is_new ) = uwp_kerbit_demo_build( 'page', $slug, uwp_kerbit_demo_resolve( $page, $photos ) );
		if ( ! $is_new ) {
			continue;
		}
		// build-page knows neither the excerpt nor the template.
		wp_update_post( array( 'ID' => $id, 'post_excerpt' => wp_slash( $page['excerpt'] ) ) );
		if ( isset( $page['blocks'] ) && 'home' !== $slug ) {
			update_post_meta( $id, '_wp_page_template', 'page-sections' );
		}
		uwp_kerbit_demo_anchors( $id, $page['anchors'] ?? array() );
		uwp_kerbit_demo_insert( $id, $page['markup'] ?? array(), $photos );
		if ( 'credits' === $slug ) {
			// build-page cannot fill a table, so the text of this page comes as block markup.
			wp_update_post( array( 'ID' => $id, 'post_content' => wp_slash( uwp_kerbit_demo_credits( $data['photos'], $photos ) ) ) );
		}
		uwp_kerbit_demo_done( $id );
		++$created['pages'];
	}
}

/** The start page and the page of the journal. Both have to be examples, a page of the owner does not get a new task. */
function uwp_kerbit_demo_start_page() {
	$home    = uwp_kerbit_demo_find( 'page', 'home' );
	$journal = uwp_kerbit_demo_find( 'page', 'journal' );
	if ( $home ) {
		update_option( 'page_on_front', $home );
		update_option( 'show_on_front', 'page' );
	}
	if ( $home && $journal ) {
		update_option( 'page_for_posts', $journal );
	}
}

/** What WordPress needs to mark the link of the current page: which page or course an address belongs to. */
function uwp_kerbit_demo_targets() {
	$targets = array();
	foreach ( get_pages() as $page ) {
		$targets[ home_url( '/' . $page->post_name . '/' ) ] = array( 'id' => $page->ID, 'type' => 'page', 'kind' => 'post-type' );
	}
	foreach ( get_terms( array( 'taxonomy' => 'uwp_course', 'hide_empty' => false ) ) as $course ) {
		$targets[ get_term_link( $course ) ] = array( 'id' => $course->term_id, 'type' => 'uwp_course', 'kind' => 'taxonomy' );
	}

	return $targets;
}

/** set-menu knows neither courses nor new tabs. A link to a place on a page stays a plain address, or the page would be marked twice. */
function uwp_kerbit_demo_connect_menu( $menu ) {
	$targets = uwp_kerbit_demo_targets();
	$connect = static function ( array $block ) use ( &$connect, $targets ) {
		$url = $block['attrs']['url'] ?? '';
		// An entry that leads somewhere stays. One whose page was made again gets the new number.
		if ( empty( $block['attrs']['id'] ) || ( ! get_post_status( $block['attrs']['id'] ) && 'taxonomy' !== ( $block['attrs']['kind'] ?? '' ) ) ) {
			$block['attrs'] = ( $targets[ $url ] ?? array() ) + $block['attrs'];
		}
		if ( '' !== $url && ! str_starts_with( $url, home_url() ) ) {
			$block['attrs'] += array( 'opensInNewTab' => true, 'rel' => 'noopener' );
		}
		$block['innerBlocks'] = array_map( $connect, $block['innerBlocks'] );

		return $block;
	};
	$content = get_post_field( 'post_content', $menu );
	$new     = serialize_blocks( array_map( $connect, parse_blocks( $content ) ) );
	if ( $new !== $content ) {
		wp_update_post( array( 'ID' => $menu, 'post_content' => wp_slash( $new ) ) );
	}
}

/** Makes a menu unless it or one of the owner exists. The theme finds it by the number in its settings. */
function uwp_kerbit_demo_menu( $name, $setting, array $items ) {
	$slug = sanitize_title( $name );
	$menu = uwp_kerbit_demo_find( 'wp_navigation', $slug );
	if ( ! $menu && uwp_kerbit_demo_own( 'wp_navigation', $slug ) ) {
		return;
	}
	$is_sample = ! $menu || metadata_exists( 'post', $menu, UWP_KERBIT_SAMPLE );
	if ( ! $menu ) {
		uwp_kerbit_demo_make( $slug, static fn() => uwp_kerbit_demo_ability( 'set-menu', array( 'name' => $name, 'items' => $items ) ) );
		$menu = uwp_kerbit_demo_find( 'wp_navigation', $slug );
	}
	uwp_kerbit_demo_connect_menu( $menu );
	if ( $is_sample ) {
		uwp_kerbit_demo_done( $menu );
	}
	if ( ! get_theme_mod( $setting ) ) {
		set_theme_mod( $setting, $menu );
	}
}

/** The footer of the demo names the agency, the one of the theme does not. Runs after the menus, because the footer finds them by number. */
function uwp_kerbit_demo_footer() {
	if ( get_block_template( 'kerbit-dev//footer', 'wp_template_part' )->wp_id ) {
		return;
	}
	// The file itself, because after switch_to_blog() WordPress knows no patterns of this theme.
	ob_start();
	require get_theme_root( 'kerbit-dev' ) . '/kerbit-dev/patterns/footer.php';
	$content = str_replace( '<!-- wp:uwp-kerbit/credit /-->', '<!-- wp:uwp-kerbit/credit {"show_kreo_pulse":true} /-->', ob_get_clean() );
	wp_insert_post(
		array(
			'post_type'    => 'wp_template_part',
			'post_status'  => 'publish',
			'post_name'    => 'footer',
			'post_title'   => 'Footer',
			'post_content' => wp_slash( $content . "\n<!-- wp:uwp-kerbit/quick-bar /-->" ),
			'tax_input'    => array( 'wp_theme' => array( 'kerbit-dev' ), 'wp_template_part_area' => array( 'footer' ) ),
		)
	);
}

function uwp_kerbit_demo_posts( array $posts, array $categories, array $photos, array &$created ) {
	$ids = array();
	foreach ( $categories as $name => $description ) {
		$ids[ $name ] = uwp_kerbit_demo_term( 'category', sanitize_title( $name ), $name, $description );
	}
	foreach ( $posts as $slug => $post ) {
		list( $id, $is_new ) = uwp_kerbit_demo_build( 'post', $slug, $post );
		if ( $is_new ) {
			set_post_thumbnail( $id, $photos[ $post['photo'] ] );
			wp_set_object_terms( $id, $ids[ $post['category'] ], 'category' );
			// build-page knows no excerpt and no date.
			$date = gmdate( 'Y-m-d H:i:s', time() - $post['days_ago'] * DAY_IN_SECONDS );
			wp_update_post( array( 'ID' => $id, 'post_excerpt' => $post['excerpt'], 'post_date' => get_date_from_gmt( $date ), 'post_date_gmt' => $date ) );
			uwp_kerbit_demo_done( $id );
			++$created['posts'];
		}
	}
}
