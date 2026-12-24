<?php
/**
 * Keeps the website whole while Easy Fields is off: registers the blocks for visitors, without fields to edit.
 * The editor does not know the blocks then and leaves their stored values alone.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

function uwp_kerbit_register_blocks_without_fields() {
	// Easy SVG Pro brings some functions of Easy Fields. The version belongs to the plugin alone.
	if ( defined( 'EASY_FIELDS_VERSION' ) ) {
		return;
	}
	foreach ( glob( get_template_directory() . '/blocks/*/block.php' ) as $file ) {
		$args = require $file;
		if ( isset( $args['extends'] ) ) {
			continue; // Only fields for a block of WordPress.
		}
		register_block_type( $args['name'], uwp_kerbit_fallback_args( $args, $file ) );
	}
}
add_action( 'init', 'uwp_kerbit_register_blocks_without_fields' );

/** Turns the definition into what WordPress alone understands. */
function uwp_kerbit_fallback_args( array $args, $file ) {
	$metadata = array(
		'name'             => $args['name'],
		'file'             => $file,
		'version'          => $args['version'] ?? false,
		'supports'         => $args['supports'] ?? array(),
		'style'            => (array) ( $args['style'] ?? array() ),
		'viewScriptModule' => $args['view_script_module'] ?? '',
	);

	$args['render_callback'] = 'uwp_kerbit_render_block';
	$args['style_handles']   = array();
	foreach ( array_keys( $metadata['style'] ) as $index ) {
		$args['style_handles'][] = register_block_style_handle( $metadata, 'style', $index );
	}
	if ( '' !== $metadata['viewScriptModule'] ) {
		$args['view_script_module_ids'] = array( register_block_script_module_id( $metadata, 'viewScriptModule' ) );
	}
	foreach ( $args['easy_fields'] ?? array() as $name => $field ) {
		if ( isset( $field['default'] ) ) {
			$args['attributes'][ $name ] = array( 'type' => gettype( $field['default'] ), 'default' => $field['default'] );
		}
	}

	return array_diff_key( $args, array_flip( array( 'style', 'editor_style', 'editor_script', 'view_script_module', 'easy_fields', 'edit_mode' ) ) );
}

/** Prints the render.php of a block. A child theme replaces it with a file at the same place. */
function uwp_kerbit_render_block( $attributes, $content, $block ) {
	ob_start();
	include get_theme_file_path( 'blocks/' . basename( $block->name ) . '/render.php' );

	return trim( ob_get_clean() );
}
