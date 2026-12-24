<?php
/**
 * Keeps the main menu in the header. The templates name no menu, because its number differs on every website.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

/** The menus of the theme: the setting with the number the demo stores, the name and the place. */
function uwp_kerbit_menu_places() {
	return array(
		'uwp_kerbit_main_menu'    => array( 'Main menu', __( 'Header, also as the menu of a phone', 'kerbit-dev' ) ),
		'uwp_kerbit_explore_menu' => array( 'Explore', __( 'Footer, first column', 'kerbit-dev' ) ),
		'uwp_kerbit_courses_menu' => array( 'On the menu', __( 'Footer, second column', 'kerbit-dev' ) ),
		'uwp_kerbit_legal_menu'   => array( 'Legal', __( 'Last line of the footer', 'kerbit-dev' ) ),
	);
}

/** The menu for a place: the stored one, else the one with its name, 0 when there is none. */
function uwp_kerbit_menu_id( $setting ) {
	$id = (int) get_theme_mod( $setting );
	if ( $id && 'publish' === get_post_status( $id ) ) {
		return $id;
	}
	$menu = get_page_by_path( sanitize_title( uwp_kerbit_menu_places()[ $setting ][0] ), OBJECT, 'wp_navigation' );

	return $menu && 'publish' === $menu->post_status ? $menu->ID : 0;
}

/**
 * WordPress then takes the newest menu, so a second one, such as for the footer, would take over the header.
 * We take our main menu, else the oldest. A menu picked in the Site Editor is not touched.
 */
function uwp_kerbit_keep_main_menu( $query ) {
	// Only the search of WordPress for a menu looks like this. Others that ask for one menu name it.
	$is_fallback = 'wp_navigation' === $query->get( 'post_type' ) && 1 === $query->get( 'posts_per_page' ) && false === $query->get( 'update_post_term_cache' ) && ! $query->get( 'post_name__in' );
	if ( ! $is_fallback ) {
		return;
	}
	$main = uwp_kerbit_menu_id( 'uwp_kerbit_main_menu' );
	if ( $main ) {
		$query->set( 'post__in', array( $main ) );
	}
	$query->set( 'order', 'ASC' );
	$query->set( 'post__not_in', array_filter( array_map( 'uwp_kerbit_menu_id', array( 'uwp_kerbit_legal_menu', 'uwp_kerbit_explore_menu', 'uwp_kerbit_courses_menu' ) ) ) );
}
add_action( 'pre_get_posts', 'uwp_kerbit_keep_main_menu' );

/**
 * In the overlay a submenu opens only on demand and stays open. WordPress would open it under the
 * pointer and close it when the focus moves on, and everything below would jump.
 */
function uwp_kerbit_steady_overlay_menu( $html, $block ) {
	$class_name = $block['attrs']['className'] ?? '';
	if ( ! is_string( $class_name ) || ! str_contains( $class_name, 'uwp-kerbit-overlay__menu' ) ) {
		return $html;
	}

	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag( array( 'class_name' => 'has-child' ) ) ) {
		$tags->remove_attribute( 'data-wp-on--pointerenter' );
		$tags->remove_attribute( 'data-wp-on--pointerleave' );
		$tags->remove_attribute( 'data-wp-on--focusout' );
		$tags->add_class( 'open-on-click' );

		// Without places of its own for these two, the submenu overwrites those of the overlay and the Tab key gets caught in it.
		$context = json_decode( (string) $tags->get_attribute( 'data-wp-context' ), true );
		if ( is_array( $context ) ) {
			$context += array( 'firstFocusableElement' => null, 'lastFocusableElement' => null );
			$tags->set_attribute( 'data-wp-context', wp_json_encode( $context ) );
		}
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/navigation', 'uwp_kerbit_steady_overlay_menu', 10, 2 );

/** The names of the menus stand in template parts, where nothing is translated. A name of your own stays. */
function uwp_kerbit_menu_name( $block ) {
	$names = array(
		'Main menu'              => __( 'Main menu', 'kerbit-dev' ),
		'Menu for small screens' => __( 'Menu for small screens', 'kerbit-dev' ),
	);
	$name  = $block['attrs']['ariaLabel'] ?? null;
	if ( 'core/navigation' === $block['blockName'] && is_string( $name ) && isset( $names[ $name ] ) ) {
		$block['attrs']['ariaLabel'] = $names[ $name ];
	}

	return $block;
}
add_filter( 'render_block_data', 'uwp_kerbit_menu_name' );

/** The dimmed page beside the open menu. A click on it closes the menu, with the action of WordPress. */
function uwp_kerbit_dim_page( $html, $block ) {
	if ( 'navigation-overlay' !== ( $block['attrs']['overlay'] ?? '' ) ) {
		return $html;
	}

	return str_replace( '<div class="wp-block-navigation__responsive-close"', '<div class="uwp-kerbit-dim" data-wp-on--click="actions.closeMenuOnClick"></div><div class="wp-block-navigation__responsive-close"', $html );
}
add_filter( 'render_block_core/navigation', 'uwp_kerbit_dim_page', 10, 2 );

/** The cross is made of the two lines of the menu button, so one can turn into the other. */
function uwp_kerbit_close_lines( $html ) {
	return preg_replace( '~(<svg[^>]*>).*(</svg>)~s', '$1<path d="M4 7.5h16v1.5H4z"/><path d="M4 15h16v1.5H4z"/>$2', $html ) ?? $html;
}
add_filter( 'render_block_core/navigation-overlay-close', 'uwp_kerbit_close_lines' );

/** Entries that lead to a place on a page get their mark in the browser, see assets/js/places.js. */
function uwp_kerbit_watch_places( $html ) {
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( ! preg_match( '/href="[^"]*#./', $html ) || ! $tags->next_tag( 'nav' ) ) {
		return $html;
	}
	if ( null === $tags->get_attribute( 'data-wp-interactive' ) ) {
		$tags->set_attribute( 'data-wp-interactive', 'uwp-kerbit/places' );
	}
	$tags->set_attribute( 'data-wp-init---places', 'uwp-kerbit/places::callbacks.watch' );
	wp_enqueue_script_module( 'uwp-kerbit/places', get_template_directory_uri() . '/assets/js/places.js', array( '@wordpress/interactivity' ) );

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/navigation', 'uwp_kerbit_watch_places' );

/** A Navigation block for the footer: the menu for this place, else these links. Both stay editable in the Site Editor. */
function uwp_kerbit_footer_menu( $setting, $label, array $links, array $attributes = array() ) {
	$menu        = uwp_kerbit_menu_id( $setting );
	$attributes += array( 'overlayMenu' => 'never', 'ariaLabel' => $label );
	if ( $menu ) {
		return get_comment_delimited_block_content( 'navigation', array( 'ref' => $menu ) + $attributes, '' );
	}

	$items = '';
	foreach ( $links as $title => $url ) {
		$items .= get_comment_delimited_block_content( 'navigation-link', array( 'label' => $title, 'url' => $url, 'kind' => 'custom' ), '' );
	}

	return '' === $items ? '' : get_comment_delimited_block_content( 'navigation', $attributes, $items );
}

/** Title and address of the pages at the top level, for a website without a menu of its own. */
function uwp_kerbit_page_links() {
	$links = array();
	foreach ( get_pages( array( 'parent' => 0, 'number' => 5, 'sort_column' => 'menu_order,post_title' ) ) as $page ) {
		$links[ get_the_title( $page ) ] = get_permalink( $page );
	}

	return $links;
}

function uwp_kerbit_course_links() {
	$links = array();
	foreach ( taxonomy_exists( 'uwp_course' ) ? uwp_kerbit_courses( array() ) : array() as $course ) {
		$links[ $course->name ] = get_term_link( $course );
	}

	return $links;
}

/** The page a single view belongs to: posts to the journal, dishes and courses to the menu. */
function uwp_kerbit_is_section_link( array $link ) {
	$page = (int) ( $link['id'] ?? 0 );
	if ( is_singular( 'post' ) || is_category() || is_tag() || is_author() || is_date() ) {
		return $page > 0 && (int) get_option( 'page_for_posts' ) === $page;
	}
	if ( is_singular( 'uwp_dish' ) || is_tax( 'uwp_course' ) ) {
		$is_menu_page = 'post-type' === ( $link['kind'] ?? '' ) && has_block( 'uwp-kerbit/menu', $page );

		return $is_menu_page || ( '' !== ( $link['url'] ?? '' ) && get_post_type_archive_link( 'uwp_dish' ) === $link['url'] );
	}

	return false;
}

/** WordPress marks only the link to the page itself. The link to its section gets the class of a parent, and aria-current stays unique. */
function uwp_kerbit_mark_section( $html, $block ) {
	if ( ! uwp_kerbit_is_section_link( $block['attrs'] ) ) {
		return $html;
	}
	$tags = new WP_HTML_Tag_Processor( $html );
	$tags->next_tag( 'li' );
	$tags->add_class( 'current-menu-ancestor' );

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/navigation-link', 'uwp_kerbit_mark_section', 10, 2 );
add_filter( 'render_block_core/navigation-submenu', 'uwp_kerbit_mark_section', 10, 2 );

/** The word of an entry once more for the stylesheet, which keeps room for its stronger version. */
function uwp_kerbit_name_entry( $html ) {
	return preg_replace_callback(
		'~<span class="wp-block-navigation-item__label">(.*?)</span>~s',
		static fn( $found ) => '<span class="wp-block-navigation-item__label" data-label="' . esc_attr( wp_strip_all_tags( $found[1] ) ) . '">' . $found[1] . '</span>',
		$html
	) ?? $html;
}
add_filter( 'render_block_core/navigation', 'uwp_kerbit_name_entry' );

/** WordPress opens the new tab but does not say so. */
function uwp_kerbit_say_new_tab( $html, $block ) {
	if ( empty( $block['attrs']['opensInNewTab'] ) ) {
		return $html;
	}
	$hint = esc_html__( '(opens in a new tab)' ); // phpcs:ignore WordPress.WP.I18n.MissingArgDomain -- WordPress brings this text in every language.

	return str_replace( '</a>', '<span class="screen-reader-text"> ' . $hint . '</span></a>', $html );
}
add_filter( 'render_block_core/navigation-link', 'uwp_kerbit_say_new_tab', 10, 2 );
