<?php
/**
 * Title: Gallery
 * Slug: uwp-kerbit/section-gallery
 * Categories: uwp-kerbit, gallery
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","className":"uwp-reveal","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide uwp-reveal"><!-- wp:heading {"className":"uwp-title uwp-title--section"} -->
<h2 class="wp-block-heading uwp-title uwp-title--section"><?php esc_html_e( 'A look inside', 'kerbit-dev' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php esc_html_e( 'Six photos of the kitchen, the plates and the room say more than a long text.', 'kerbit-dev' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:gallery {"linkTo":"lightbox","align":"wide","className":"is-style-mosaic","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-default is-cropped is-style-mosaic" style="margin-top:var(--wp--preset--spacing--40)"></figure>
<!-- /wp:gallery --></div>
<!-- /wp:group -->
