<?php
/**
 * How large a photo is asked for. A frame that cuts a wide photo to a tall one needs more of it than its own width,
 * and "auto" of WordPress asks only for that width, so the photo would be blurred.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );

/**
 * The attribute "sizes" for a photo that fills a frame.
 *
 * @param array<string, float> $frames Width of the frame as in "sizes" => its format, width divided by height.
 */
function uwp_kerbit_sizes( $image_id, array $frames ) {
	$file  = wp_get_attachment_image_src( $image_id, 'full' );
	$own   = $file && $file[2] ? $file[1] / $file[2] : 0;
	$sizes = array();
	foreach ( $frames as $width => $format ) {
		$sizes[] = preg_replace_callback( '/[\d.]+(?=(?:vw|rem)$)/', static fn( $found ) => (string) round( (float) $found[0] * max( 1, $own / $format ), 1 ), $width );
	}

	return implode( ', ', $sizes );
}

/** The featured image of WordPress: large on its own page, a tile in a list. */
function uwp_kerbit_featured_sizes( $html, $block, $instance ) {
	$post = (int) ( $instance->context['postId'] ?? 0 );
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( ! $tags->next_tag( 'img' ) || null === $tags->get_attribute( 'srcset' ) ) {
		return $html;
	}
	$format = array_map( 'floatval', explode( '/', is_string( $block['attrs']['aspectRatio'] ?? null ) ? $block['attrs']['aspectRatio'] : '' ) + array( 1, 1 ) );
	$format = $format[0] > 0 && $format[1] > 0 ? $format[0] / $format[1] : 3 / 2;
	$width  = is_singular() && get_queried_object_id() === $post && $format > 1 ? '(min-width: 90rem) 84rem' : '(min-width: 43.75rem) 46vw';
	$tags->set_attribute( 'sizes', uwp_kerbit_sizes( (int) get_post_thumbnail_id( $post ), array( $width => $format, '100vw' => $format ) ) );

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/post-featured-image', 'uwp_kerbit_featured_sizes', 10, 3 );

/** The tiles of the gallery style "Mosaic", see src/scss/core/gallery.scss. */
function uwp_kerbit_mosaic_sizes( $html, $block ) {
	$class_name = $block['attrs']['className'] ?? '';
	if ( ! is_string( $class_name ) || ! str_contains( $class_name, 'is-style-mosaic' ) ) {
		return $html;
	}

	$large  = array( '(min-width: 43.75rem) 46vw' => 1.05, '93vw' => 1.05 );
	$tall   = array( '(min-width: 43.75rem) 23vw' => 0.5, '46vw' => 0.5 );
	$small  = array( '(min-width: 43.75rem) 23vw' => 1.05, '46vw' => 1.05 );
	$wide   = array( '(min-width: 43.75rem) 46vw' => 2, '93vw' => 2 );
	$frames = array( $large, $tall, $small, $small, $wide, $wide );
	$tags   = new WP_HTML_Tag_Processor( $html );
	foreach ( $block['innerBlocks'] as $index => $image ) {
		$id     = $image['attrs']['id'] ?? 0;
		$srcset = is_int( $id ) ? wp_get_attachment_image_srcset( $id, 'large' ) : false;
		if ( ! $tags->next_tag( array( 'tag_name' => 'figure', 'class_name' => 'wp-block-image' ) ) || ! $tags->next_tag( 'img' ) ) {
			break;
		}
		if ( $srcset ) {
			$tags->set_attribute( 'srcset', $srcset );
			$tags->set_attribute( 'sizes', uwp_kerbit_sizes( $id, $frames[ $index % 6 ] ) );
		}
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/gallery', 'uwp_kerbit_mosaic_sizes', 10, 2 );
