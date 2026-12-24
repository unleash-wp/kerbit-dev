<?php
/**
 * The markup of the gallery block for the demo, as the editor saves it.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

/**
 * @param string[] $names  Names of the demo photos.
 * @param int[]    $photos The attachment ids by name.
 */
function uwp_kerbit_demo_gallery( $heading, $text, array $names, array $photos ) {
	$images = '';
	foreach ( $names as $name ) {
		$id      = $photos[ $name ];
		$images .= '<!-- wp:image {"lightbox":{"enabled":true},"id":' . $id . ',"sizeSlug":"large","linkDestination":"none","className":"uwp-reveal"} --><figure class="wp-block-image size-large uwp-reveal"><img src="' . esc_url( wp_get_attachment_image_url( $id, 'large' ) ) . '" alt="' . esc_attr( get_post_meta( $id, '_wp_attachment_image_alt', true ) ) . '" class="wp-image-' . $id . '"/></figure><!-- /wp:image -->';
	}

	return '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} --><div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. '<!-- wp:group {"align":"wide","className":"uwp-reveal","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} --><div class="wp-block-group alignwide uwp-reveal"><!-- wp:heading {"className":"uwp-title uwp-title--section"} --><h2 class="wp-block-heading uwp-title uwp-title--section">' . esc_html( $heading ) . '</h2><!-- /wp:heading --><!-- wp:paragraph {"textColor":"muted"} --><p class="has-muted-color has-text-color">' . esc_html( $text ) . '</p><!-- /wp:paragraph --></div><!-- /wp:group -->'
		. '<!-- wp:gallery {"linkTo":"lightbox","align":"wide","className":"is-style-mosaic","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} --><figure class="wp-block-gallery alignwide has-nested-images columns-default is-cropped is-style-mosaic" style="margin-top:var(--wp--preset--spacing--40)">' . $images . '</figure><!-- /wp:gallery --></div><!-- /wp:group -->';
}
