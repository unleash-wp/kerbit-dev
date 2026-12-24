<?php
/**
 * Title: Footer with navigation, contact and legal links
 * Slug: uwp-kerbit/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 */

defined( 'ABSPATH' ) || exit;

// Without a menu for the legal links the page chosen under Settings, Privacy stands there.
$uwp_kerbit_privacy = get_privacy_policy_url();
$uwp_kerbit_legal   = '' === $uwp_kerbit_privacy ? array() : array( __( 'Privacy policy', 'kerbit-dev' ) => $uwp_kerbit_privacy );
$uwp_kerbit_column  = array(
	'style'  => array( 'spacing' => array( 'blockGap' => '0' ) ),
	'layout' => array( 'type' => 'flex', 'orientation' => 'vertical' ),
);
?>
<!-- wp:group {"align":"full","className":"uwp-kerbit-footer is-style-paper","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull uwp-kerbit-footer is-style-paper"><!-- wp:group {"align":"wide","className":"uwp-kerbit-footer__main uwp-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide uwp-kerbit-footer__main uwp-reveal"><!-- wp:group {"className":"uwp-kerbit-footer__lead","style":{"spacing":{"blockGap":"1.25rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group uwp-kerbit-footer__lead"><!-- wp:group {"className":"uwp-kerbit-brand","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group uwp-kerbit-brand"><!-- wp:icon {"icon":"uwp-kerbit/oak-leaf","textColor":"accent","className":"uwp-kerbit-brand__mark","style":{"dimensions":{"width":"2.25rem"}}} /-->
<!-- wp:site-title {"level":0,"fontSize":"large"} /--></div>
<!-- /wp:group -->
<!-- wp:site-tagline /-->
<!-- wp:uwp-kerbit/social /--></div>
<!-- /wp:group -->
<!-- wp:group {"className":"uwp-kerbit-footer__column","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group uwp-kerbit-footer__column"><!-- wp:heading {"className":"uwp-title uwp-title--small"} -->
<h2 class="wp-block-heading uwp-title uwp-title--small"><?php esc_html_e( 'Explore', 'kerbit-dev' ); ?></h2>
<!-- /wp:heading -->
<?php echo uwp_kerbit_footer_menu( 'uwp_kerbit_explore_menu', __( 'Explore', 'kerbit-dev' ), uwp_kerbit_page_links(), $uwp_kerbit_column ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup, WordPress escapes it. ?></div>
<!-- /wp:group -->
<!-- wp:group {"className":"uwp-kerbit-footer__column","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group uwp-kerbit-footer__column"><!-- wp:heading {"className":"uwp-title uwp-title--small"} -->
<h2 class="wp-block-heading uwp-title uwp-title--small"><?php esc_html_e( 'On the menu', 'kerbit-dev' ); ?></h2>
<!-- /wp:heading -->
<?php echo uwp_kerbit_footer_menu( 'uwp_kerbit_courses_menu', __( 'On the menu', 'kerbit-dev' ), uwp_kerbit_course_links(), $uwp_kerbit_column ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup, WordPress escapes it. ?></div>
<!-- /wp:group -->
<!-- wp:group {"className":"uwp-kerbit-footer__column uwp-kerbit-footer__column--wide","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group uwp-kerbit-footer__column uwp-kerbit-footer__column--wide"><!-- wp:heading {"className":"uwp-title uwp-title--small"} -->
<h2 class="wp-block-heading uwp-title uwp-title--small"><?php esc_html_e( 'Find us', 'kerbit-dev' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"uwp-kerbit-footer__list","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group uwp-kerbit-footer__list"><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"uwp-kerbit/venue","args":{"key":"address_line"}}}}} -->
<p></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"uwp-kerbit/venue","args":{"key":"phone"}}}}} -->
<p></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"uwp-kerbit/venue","args":{"key":"today_line"}}}}} -->
<p></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"uwp-kerbit/venue","args":{"key":"reserve"}}}}} -->
<p></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"align":"wide","className":"uwp-kerbit-footer__end","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide uwp-kerbit-footer__end"><!-- wp:group {"layout":{"type":"flex"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"uwp-kerbit/venue","args":{"key":"copyright"}}}},"fontSize":"small"} -->
<p class="has-small-font-size"></p>
<!-- /wp:paragraph -->
<?php echo uwp_kerbit_footer_menu( 'uwp_kerbit_legal_menu', __( 'Legal', 'kerbit-dev' ), $uwp_kerbit_legal, array( 'fontSize' => 'small' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup, WordPress escapes it. ?>
</div>
<!-- /wp:group -->
<!-- wp:uwp-kerbit/credit /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
