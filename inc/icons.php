<?php
/**
 * The icons of the theme: every SVG file in assets/icons. A folder in there is a set of its own. The file manifest.json holds nicer labels.
 * Easy SVG Pro reads the folders by itself. Without it the theme registers the same sets, so the names in blocks and patterns fit either way.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

/** @return string[] The folders of the sets, each with a set of its own. */
function uwp_kerbit_icon_folders() {
	return glob( get_theme_file_path( 'assets/icons' ) . '/*', GLOB_ONLYDIR );
}

/** Easy SVG Pro finds the set of the theme alone, the others need a word. */
function uwp_kerbit_name_icon_folders( $folders ) {
	return array_merge( (array) $folders, uwp_kerbit_icon_folders() );
}
add_filter( 'easy_svg_pro_source_dirs', 'uwp_kerbit_name_icon_folders' );

/** Name, label and icons of a folder. A new file needs no entry in the manifest. Names follow the rule of Easy SVG Pro. */
function uwp_kerbit_icon_set( $folder ) {
	$manifest = is_readable( "$folder/manifest.json" ) ? (array) wp_json_file_decode( "$folder/manifest.json", array( 'associative' => true ) ) : array();
	$slug     = sanitize_key( $manifest['slug'] ?? basename( $folder ) );
	$icons    = array();
	foreach ( glob( "$folder/*.svg" ) as $file ) {
		$name = basename( $file, '.svg' );
		if ( preg_match( '/^[a-z0-9_-]+$/', $name ) ) {
			$icons[ "$slug/$name" ] = array(
				'label'     => $manifest['icons'][ $name ]['label'] ?? uwp_kerbit_icon_label( $name ),
				'file_path' => $file,
			);
		}
	}

	return array( 'slug' => $slug, 'label' => $manifest['label'] ?? uwp_kerbit_icon_label( $slug ), 'icons' => $icons );
}

function uwp_kerbit_icon_label( $name ) {
	return ucfirst( strtr( $name, '-_', '  ' ) );
}

/** @return string[] The names of the icons a block offers and their labels. */
function uwp_kerbit_icon_choices() {
	return wp_list_pluck( uwp_kerbit_icon_set( get_theme_file_path( 'assets/icons' ) )['icons'], 'label' );
}

/** Adds what is missing. After Easy SVG Pro was switched off, Easy SVG still registers the set, but only with the icons the pages use. */
function uwp_kerbit_register_icons() {
	if ( ! function_exists( 'wp_register_icon_collection' ) ) {
		return;
	}

	foreach ( array( get_theme_file_path( 'assets/icons' ), ...uwp_kerbit_icon_folders() ) as $folder ) {
		$set = uwp_kerbit_icon_set( $folder );
		if ( ! WP_Icon_Collections_Registry::get_instance()->is_registered( $set['slug'] ) ) {
			wp_register_icon_collection( $set['slug'], array( 'label' => $set['label'] ) );
		}
		foreach ( $set['icons'] as $name => $icon ) {
			if ( ! WP_Icons_Registry::get_instance()->is_registered( $name ) ) {
				wp_register_icon( $name, $icon );
			}
		}
	}
}
add_action( 'init', 'uwp_kerbit_register_icons', 20 ); // Easy SVG Pro is done at 11.

/** An icon of any set. Empty when WordPress does not know it. */
function uwp_kerbit_icon( $name, $class_name = '' ) {
	return function_exists( 'wp_get_icon' ) ? uwp_kerbit_drawable( wp_get_icon( $name, array( 'size' => null, 'label' => uwp_kerbit_icon_words( $name ), 'class' => trim( "uwp-kerbit-icon $class_name" ) ) ) ) : '';
}

/** What an icon says that is made of words, the AI signs of the EU. All others are decoration, '' then. */
function uwp_kerbit_icon_words( $name ) {
	return preg_match( '#^ai-labels/ai(?:-(generated|modified))?(?:-light)?$#', $name, $found ) ? uwp_kerbit_ai_labels()[ $found[1] ?? '' ] ?? __( 'AI', 'kerbit-dev' ) : '';
}

/** The block "Icon" of WordPress stays silent for screen readers until somebody fills in a label. */
function uwp_kerbit_name_icon( $block ) {
	if ( 'core/icon' === $block['blockName'] && empty( $block['attrs']['ariaLabel'] ) && is_string( $block['attrs']['icon'] ?? null ) ) {
		$block['attrs']['ariaLabel'] = uwp_kerbit_icon_words( $block['attrs']['icon'] );
	}

	return $block;
}
add_filter( 'render_block_data', 'uwp_kerbit_name_icon' );

/** Every line gets the length 1, so one rule in the stylesheet can draw them all. */
function uwp_kerbit_drawable( $svg ) {
	$tags = new WP_HTML_Tag_Processor( $svg );
	while ( $tags->next_tag( 'path' ) ) {
		$tags->set_attribute( 'pathlength', '1' );
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/icon', 'uwp_kerbit_drawable' );
