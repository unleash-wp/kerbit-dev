<?php
/**
 * Title: Page not found
 * Slug: uwp-kerbit/hidden-404
 * Inserter: no
 */

defined( 'ABSPATH' ) || exit;

// The page with the menu, or the list of all dishes.
$uwp_kerbit_menu = get_post_type_archive_link( 'uwp_dish' );

$uwp_kerbit_photo = get_theme_file_uri( 'assets/images/long-table.webp' );
?>
<!-- wp:cover {"url":"<?php echo esc_url( $uwp_kerbit_photo ); ?>","dimRatio":100,"gradient":"shade","minHeight":100,"minHeightUnit":"svh","contentPosition":"bottom left","align":"full","className":"uwp-kerbit-on-photo uwp-kerbit-missing","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var(--wp--style--root--padding-right)","bottom":"var:preset|spacing|60","left":"var(--wp--style--root--padding-left)"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left uwp-kerbit-on-photo uwp-kerbit-missing" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--style--root--padding-right);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--style--root--padding-left);min-height:100svh"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( $uwp_kerbit_photo ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-shade-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":1,"className":"uwp-title uwp-title--display"} -->
<h1 class="wp-block-heading uwp-title uwp-title--display"><?php esc_html_e( 'This table is empty', 'kerbit-dev' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><?php esc_html_e( 'The page you are looking for has moved, or it was never here.', 'kerbit-dev' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<?php if ( $uwp_kerbit_menu ) : ?>
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $uwp_kerbit_menu ); ?>"><?php esc_html_e( 'See the menu', 'kerbit-dev' ); ?></a></div>
<!-- /wp:button -->
<?php endif; ?>
<!-- wp:button {"className":"is-style-quiet"} -->
<div class="wp-block-button is-style-quiet"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the start page', 'kerbit-dev' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'search label', 'kerbit-dev' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search the website', 'search placeholder', 'kerbit-dev' ); ?>","buttonText":"<?php echo esc_attr_x( 'Search', 'search button', 'kerbit-dev' ); ?>","className":"uwp-kerbit-search-quiet"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
