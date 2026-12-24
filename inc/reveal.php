<?php
/**
 * Elements with the class "uwp-reveal" fade in once while the page scrolls. The class works on every block.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

function uwp_kerbit_register_reveal() {
	uwp_kerbit_register_style( 'uwp-reveal', 'assets/reveal/style.css' );
	wp_register_script_module( 'uwp/reveal', get_template_directory_uri() . '/assets/reveal/view.js', array( '@wordpress/interactivity' ) );
}
add_action( 'init', 'uwp_kerbit_register_reveal' );

/** Connects the elements with the script. Only on the website, so nothing moves in the editor. */
function uwp_kerbit_reveal( $html ) {
	if ( ! str_contains( $html, 'uwp-reveal' ) || wp_is_serving_rest_request() || is_admin() ) {
		return $html;
	}

	// Inside a block with a store of its own the name must stay, or the directives of that block find nothing.
	$tags      = new WP_HTML_Tag_Processor( $html );
	$has_store = $tags->next_tag() && null !== $tags->get_attribute( 'data-wp-interactive' );
	$tags      = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag( array( 'class_name' => 'uwp-reveal' ) ) ) {
		if ( null !== $tags->get_attribute( 'data-wp-init---reveal' ) ) {
			continue;
		}
		if ( ! $has_store && null === $tags->get_attribute( 'data-wp-interactive' ) ) {
			$tags->set_attribute( 'data-wp-interactive', 'uwp/reveal' );
		}
		$tags->set_attribute( 'data-wp-init---reveal', 'uwp/reveal::callbacks.wait' );
	}
	wp_enqueue_style( 'uwp-reveal' );
	wp_enqueue_script_module( 'uwp/reveal' );

	return $tags->get_updated_html();
}
add_filter( 'render_block', 'uwp_kerbit_reveal' );

/** Marks every element that has one of the classes. */
function uwp_kerbit_mark_reveal( $html, array $classes ) {
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag() ) {
		if ( array_intersect( $classes, iterator_to_array( $tags->class_list() ) ) ) {
			$tags->add_class( 'uwp-reveal' );
		}
	}

	return $tags->get_updated_html();
}

/** The tiles of the journal. The words fade in once more on their own, because they come into view later than the photo. */
function uwp_kerbit_reveal_tiles( $html, $block ) {
	$class_name = $block['attrs']['className'] ?? '';
	if ( ! is_string( $class_name ) || ! str_contains( $class_name, 'uwp-kerbit-journal' ) ) {
		return $html;
	}

	$html = uwp_kerbit_mark_reveal( $html, array( 'wp-block-post', 'wp-block-post-featured-image', 'wp-block-post-date', 'wp-block-post-title', 'wp-block-post-excerpt' ) );

	// WordPress marks the photo that decides how fast the page feels. It is there at once, and in the size it needs.
	$tags = new WP_HTML_Tag_Processor( $html );
	$tags->next_tag( array( 'class_name' => 'wp-block-post' ) );
	$tags->set_bookmark( 'tile' );
	$tags->next_tag( 'figure' );
	$tags->set_bookmark( 'frame' );
	if ( ! $tags->next_tag( 'img' ) || 'high' !== $tags->get_attribute( 'fetchpriority' ) ) {
		return $html;
	}
	$tags->set_attribute( 'sizes', '(min-width: 43.75rem) 66vw, 100vw' );
	foreach ( array( 'tile', 'frame' ) as $place ) {
		$tags->seek( $place );
		$tags->remove_class( 'uwp-reveal' );
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/post-template', 'uwp_kerbit_reveal_tiles', 5, 2 );
