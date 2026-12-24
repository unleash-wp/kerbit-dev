<?php
/**
 * The way through the website in the breadcrumbs, and more posts below a short archive.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

/** Below an archive or a search with up to two posts stand others, so the page does not end after one tile. */
function uwp_kerbit_more_posts( $html, $block ) {
	if ( empty( $block['attrs']['query']['uwpKerbitMore'] ) ) {
		return $html;
	}

	return $GLOBALS['wp_query']->found_posts <= 2 && str_contains( $html, '<li' ) ? $html : '';
}
add_filter( 'render_block_core/query', 'uwp_kerbit_more_posts', 10, 2 );

/** Without the posts that already stand above. */
function uwp_kerbit_other_posts( $query, $block ) {
	if ( ! empty( $block->context['query']['uwpKerbitMore'] ) ) {
		$query['post__not_in'] = array_merge( $query['post__not_in'] ?? array(), wp_list_pluck( $GLOBALS['wp_query']->posts, 'ID' ) );
	}

	return $query;
}
add_filter( 'query_loop_block_query_vars', 'uwp_kerbit_other_posts', 10, 2 );

/** Puts a page behind Home, in place of the archive with the same content. */
function uwp_kerbit_crumb( array $items, $page, $archive = '' ) {
	$items = array_values( array_filter( $items, static fn( $item ) => ! in_array( $item['url'] ?? '', array( get_permalink( $page ), $archive ), true ) || '' === ( $item['url'] ?? '' ) ) );
	array_splice( $items, 1, 0, array( array( 'label' => get_the_title( $page ), 'url' => get_permalink( $page ) ) ) );

	return $items;
}

/** The stored values of every block of one kind in a text, also inside groups and synced patterns. */
function uwp_kerbit_stored_blocks( array $blocks, $name, $depth = 0 ) {
	$found = array();
	foreach ( $blocks as $block ) {
		$ref   = 'core/block' === $block['blockName'] && $depth < 5 ? $block['attrs']['ref'] ?? 0 : 0;
		$inner = $ref && is_numeric( $ref ) ? parse_blocks( get_post_field( 'post_content', (int) $ref ) ) : $block['innerBlocks'];
		$found = array_merge( $found, $name === $block['blockName'] ? array( $block['attrs'] ) : array(), uwp_kerbit_stored_blocks( $inner, $name, $depth + 1 ) );
	}

	return $found;
}

function uwp_kerbit_hero_heading( array $hero ) {
	return is_string( $hero['heading'] ?? null ) ? trim( $hero['heading'] ) : '';
}

/** A page whose hero has a heading needs no second title and no second way back from its template. */
function uwp_kerbit_leave_title_to_hero( $html, $block ) {
	if ( 'uwp-kerbit-page-title' !== ( $block['attrs']['className'] ?? '' ) || ! is_singular( 'page' ) || post_password_required( get_queried_object() ) ) {
		return $html;
	}
	foreach ( uwp_kerbit_stored_blocks( parse_blocks( get_queried_object()->post_content ), 'uwp-kerbit/hero' ) as $hero ) {
		if ( '' !== uwp_kerbit_hero_heading( $hero ) ) {
			return '';
		}
	}

	return $html;
}
add_filter( 'pre_render_block', 'uwp_kerbit_leave_title_to_hero', 10, 2 );

/** A page that begins with a hero gets the header that lies on it. */
function uwp_kerbit_header_over_hero( $block ) {
	if ( 'core/template-part' === $block['blockName'] && 'header' === ( $block['attrs']['slug'] ?? '' ) && is_singular( 'page' ) && ! post_password_required( get_queried_object() ) ) {
		$first = parse_blocks( get_queried_object()->post_content )[0] ?? array();

		if ( 'uwp-kerbit/hero' === ( $first['blockName'] ?? '' ) && '' !== uwp_kerbit_hero_heading( $first['attrs'] ) ) {
			$block['attrs']['slug'] = 'header-over-photo';
		}
	}

	return $block;
}
add_filter( 'render_block_data', 'uwp_kerbit_header_over_hero' );

/** The first page with the whole menu on it, or 0. A menu of some courses or dishes does not count. The search runs once, until a page or post changes. */
function uwp_kerbit_menu_page() {
	static $found = array();

	$state = get_current_blog_id() . ' ' . wp_cache_get_last_changed( 'posts' );
	if ( ! isset( $found[ $state ] ) ) {
		$pages = get_posts( array( 'post_type' => 'page', 'numberposts' => 50, 'orderby' => 'ID', 'order' => 'ASC', 'has_password' => false, 's' => 'wp:uwp-kerbit/menu', 'search_columns' => array( 'post_content' ) ) );
		$whole = static fn( $menu ) => empty( $menu['courses'] ) && empty( $menu['limit'] );
		$found = array( $state => 0 );
		foreach ( $pages as $page ) {
			if ( array_filter( uwp_kerbit_stored_blocks( parse_blocks( $page->post_content ), 'uwp-kerbit/menu' ), $whole ) ) {
				$found[ $state ] = $page->ID;
				break;
			}
		}
	}

	return $found[ $state ];
}

/** A page with the menu takes the place of the list of all dishes, so the same menu has one address. Without one the list stays. */
function uwp_kerbit_menu_address( $url, $post_type ) {
	$page = 'uwp_dish' === $post_type ? uwp_kerbit_menu_page() : 0;

	return $page ? get_permalink( $page ) : $url;
}
add_filter( 'post_type_archive_link', 'uwp_kerbit_menu_address', 10, 2 );

function uwp_kerbit_leave_archive() {
	if ( ! is_post_type_archive( 'uwp_dish' ) || is_feed() || ! uwp_kerbit_menu_page() ) {
		return;
	}
	$diet = uwp_kerbit_requested_diet();
	wp_safe_redirect( add_query_arg( '' === $diet ? array() : array( 'diet' => $diet ), get_permalink( uwp_kerbit_menu_page() ) ) );
	exit;
}
add_action( 'template_redirect', 'uwp_kerbit_leave_archive' );

/** Posts and their archives belong to the journal, dishes and courses to the menu. */
function uwp_kerbit_section_crumb( $items ) {
	$journal = (int) get_option( 'page_for_posts' );
	if ( $journal && ( is_category() || is_tag() || is_author() || is_date() || is_singular( 'post' ) ) ) {
		return uwp_kerbit_crumb( $items, $journal );
	}
	if ( is_tax( 'uwp_course' ) || is_singular( 'uwp_dish' ) ) {
		$menu = uwp_kerbit_menu_page();

		return $menu ? uwp_kerbit_crumb( $items, $menu, (string) get_post_type_archive_link( 'uwp_dish' ) ) : $items;
	}

	return $items;
}
add_filter( 'block_core_breadcrumbs_items', 'uwp_kerbit_section_crumb' );
