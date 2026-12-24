<?php
/**
 * Styles, fonts and page loading.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

function uwp_kerbit_setup() {
	add_post_type_support( 'page', 'excerpt' ); // The description for search engines, and the text in a search.
	load_theme_textdomain( 'kerbit-dev', get_template_directory() . '/languages' );
	add_editor_style( array( 'assets/css/components/title.css', 'assets/css/base.css' ) );
}
add_action( 'after_setup_theme', 'uwp_kerbit_setup' );

function uwp_kerbit_title_separator() {
	return '|';
}
add_filter( 'document_title_separator', 'uwp_kerbit_title_separator' );

/** One look each, for all blocks. A plugin with blocks of ours brings the same names, the look of the theme wins. */
function uwp_kerbit_register_components() {
	uwp_kerbit_register_style( 'uwp-generic', 'assets/css/objects/generic.css' );
	$layers = array(
		'objects'    => array( 'section', 'words', 'list', 'media' ),
		'components' => array( 'title', 'text', 'link', 'line', 'ground', 'tile', 'button', 'round', 'veil', 'dish' ),
	);
	foreach ( $layers as $layer => $names ) {
		foreach ( $names as $name ) {
			uwp_kerbit_register_style( "uwp-$name", "assets/css/$layer/$name.css", array( 'uwp-generic' ) );
		}
	}
	wp_enqueue_block_style( 'core/button', array( 'handle' => 'uwp-button' ) );
	wp_enqueue_block_style( 'core/post-featured-image', array( 'handle' => 'uwp-media' ) );
}
add_action( 'init', 'uwp_kerbit_register_components', 5 );

/** Core blocks with styles of their own. They load only where the block is used. */
function uwp_kerbit_core_block_styles() {
	foreach ( array( 'accordion', 'gallery', 'image', 'navigation', 'post-template', 'search', 'comments' ) as $name ) {
		$handle = 'uwp-kerbit-core-' . $name;
		uwp_kerbit_register_style( $handle, 'assets/css/core/' . $name . '.css' );
		wp_enqueue_block_style( 'core/' . $name, array( 'handle' => $handle ) );
	}
}
add_action( 'init', 'uwp_kerbit_core_block_styles' );

/** The neighbors of a large picture load ahead. Only a page with such pictures gets the script. */
function uwp_kerbit_lightbox_script( $html ) {
	if ( str_contains( $html, 'wp-lightbox-container' ) ) {
		wp_enqueue_script_module( 'uwp/lightbox', get_template_directory_uri() . '/assets/js/lightbox.js', array( '@wordpress/interactivity' ) );
	}

	return $html;
}
add_filter( 'render_block_core/image', 'uwp_kerbit_lightbox_script', 20 ); // WordPress adds its button at 15.

function uwp_kerbit_enqueue() {
	wp_enqueue_style( 'uwp-title' );
	uwp_kerbit_register_style( 'uwp-kerbit', 'assets/css/base.css' );
	wp_enqueue_style( 'uwp-kerbit' );
	wp_enqueue_script_module( 'uwp-kerbit/header', get_template_directory_uri() . '/assets/js/header.js' );
}
add_action( 'wp_enqueue_scripts', 'uwp_kerbit_enqueue' );

/** Both fonts are needed on the first screen, so they start loading before the CSS is read. */
function uwp_kerbit_preload_fonts( $resources ) {
	foreach ( array( 'platypi', 'jost' ) as $font ) {
		$resources[] = array(
			'href'        => get_template_directory_uri() . '/assets/fonts/' . $font . '.woff2',
			'as'          => 'font',
			'type'        => 'font/woff2',
			'crossorigin' => 'anonymous',
		);
	}

	return $resources;
}
add_filter( 'wp_preload_resources', 'uwp_kerbit_preload_fonts' );

function uwp_kerbit_register_editor_choices() {
	register_block_pattern_category( 'uwp-kerbit', array( 'label' => __( 'Kerbit sections', 'kerbit-dev' ) ) );
	register_block_pattern_category( 'uwp-kerbit-pages', array( 'label' => __( 'Kerbit pages', 'kerbit-dev' ) ) );
	register_block_style( 'core/group', array( 'name' => 'paper', 'label' => __( 'Panel', 'kerbit-dev' ) ) );
	register_block_style( 'core/gallery', array( 'name' => 'mosaic', 'label' => __( 'Mosaic', 'kerbit-dev' ) ) );
	register_block_style( 'core/button', array( 'name' => 'quiet', 'label' => __( 'Quiet', 'kerbit-dev' ) ) );
}
add_action( 'init', 'uwp_kerbit_register_editor_choices' );

/** With the latest posts as start page there is no page to show, so WordPress goes on to the journal. */
function uwp_kerbit_front_page_templates( $templates ) {
	return 'posts' === get_option( 'show_on_front' ) ? array() : $templates;
}
add_filter( 'frontpage_template_hierarchy', 'uwp_kerbit_front_page_templates' );

/** Only the first photo of a page loads at once. Without this three of them would compete with it for the line of a phone. */
function uwp_kerbit_first_photo_only() {
	return 1;
}
add_filter( 'wp_omit_loading_attr_threshold', 'uwp_kerbit_first_photo_only' );

/** The next page loads while the visitor points at its link. Null keeps it off, and a value set by a plugin stays. */
function uwp_kerbit_speculation_rules( $config ) {
	if ( is_array( $config ) && 'auto' === ( $config['mode'] ?? 'auto' ) && 'auto' === ( $config['eagerness'] ?? 'auto' ) ) {
		return array( 'mode' => 'prefetch', 'eagerness' => 'moderate' );
	}

	return $config;
}
add_filter( 'wp_speculation_rules_configuration', 'uwp_kerbit_speculation_rules' );
