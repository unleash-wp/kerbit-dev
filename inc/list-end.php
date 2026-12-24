<?php
/**
 * The end of a list of posts: the pages, or that nothing was found. No pattern of its own, because
 * a pattern inside a query does not learn which query it belongs to.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

// The page with the menu, or the list of all dishes.
$uwp_kerbit_menu = get_post_type_archive_link( 'uwp_dish' );
?>
<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><?php esc_html_e( 'We found nothing here. The menu shows what we serve.', 'kerbit-dev' ); ?></p>
<!-- /wp:paragraph -->
<?php if ( $uwp_kerbit_menu ) : ?>
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $uwp_kerbit_menu ); ?>"><?php esc_html_e( 'See the menu', 'kerbit-dev' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php endif; ?>
</div>
<!-- /wp:group -->
<!-- /wp:query-no-results -->
