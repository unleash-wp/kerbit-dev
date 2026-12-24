<?php
/**
 * The blocks. Each has a folder in blocks/ with block.php for its definition and render.php for its output.
 * Easy Fields finds the folders by itself and registers them, with the styles and scripts block.php names.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

/** The editor surrounds every block with an element of its own. This file keeps the layout to the inner one. */
function uwp_kerbit_register_editor_style() {
	uwp_kerbit_register_style( 'uwp-kerbit-editor', 'assets/css/editor.css' );
}
add_action( 'init', 'uwp_kerbit_register_editor_style' );

/** One category for all blocks of UnleashWP. A plugin of ours may have added it already. */
function uwp_kerbit_block_category( $categories ) {
	if ( ! in_array( 'unleashwp', array_column( $categories, 'slug' ), true ) ) {
		array_unshift( $categories, array( 'slug' => 'unleashwp', 'title' => 'UnleashWP' ) );
	}

	return $categories;
}
add_filter( 'block_categories_all', 'uwp_kerbit_block_category' );

/** @return string[] The blocks with a field for an icon, read from their fields. */
function uwp_kerbit_icon_blocks() {
	$names = array();
	foreach ( glob( get_template_directory() . '/blocks/*/block.php' ) as $file ) {
		$block = require $file;
		if ( in_array( uwp_kerbit_icon_hint(), array_column( $block['easy_fields'] ?? array(), 'help' ), true ) ) {
			$names[] = $block['name'];
		}
	}

	return $names;
}

/** What the sidebar of a block with an icon field says about Easy SVG Pro. The address carries no data of the website or its users. */
function uwp_kerbit_icon_notice() {
	return array(
		'blocks' => uwp_kerbit_icon_blocks(),
		'title'  => 'Easy SVG Pro',
		'text'   => uwp_kerbit_icon_hint(),
		'link'   => __( 'View Easy SVG Pro', 'kerbit-dev' ),
		'url'    => add_query_arg(
			array(
				'utm_source'   => 'uwp-kerbit',
				'utm_medium'   => 'theme',
				'utm_campaign' => 'icon-picker',
				'utm_content'  => uwp_kerbit_has_icon_picker() ? 'with-pro' : 'without-pro',
			),
			'https://www.unleash-wp.com/en/plugins/easy-svg-pro/'
		),
	);
}

/** PHP takes only the name of an icon, its colors need JavaScript. Early, so the filter waits before a block is registered. */
function uwp_kerbit_editor_script() {
	$asset = uwp_kerbit_asset( 'assets/editor/editor.js' );
	wp_enqueue_script( 'uwp-kerbit-editor', $asset['url'], array( 'wp-block-editor', 'wp-blocks', 'wp-components', 'wp-compose', 'wp-data', 'wp-element', 'wp-hooks', 'wp-i18n' ), $asset['version'], true );
	wp_localize_script( 'uwp-kerbit-editor', 'uwpKerbit', array( 'logo' => get_template_directory_uri() . '/assets/editor/unleashwp.svg', 'icons' => uwp_kerbit_icon_notice() ) );
}
add_action( 'enqueue_block_editor_assets', 'uwp_kerbit_editor_script', 1 );

/** A page of sections has no title above its hero, so the editor shows it inside its template, the way the website does. */
function uwp_kerbit_show_template( $settings, $context ) {
	$post     = $context->post ?? null;
	$is_front = $post && 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === $post->ID;
	if ( $is_front || ( $post && 'page-sections' === get_page_template_slug( $post ) ) ) {
		$settings['defaultRenderingMode'] = 'template-locked';
	}

	return $settings;
}
add_filter( 'block_editor_settings_all', 'uwp_kerbit_show_template', 10, 2 );
