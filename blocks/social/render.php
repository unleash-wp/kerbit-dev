<?php
/**
 * Social links: the output.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$links = uwp_kerbit_social_html();
if ( '' === $links ) {
	echo uwp_kerbit_hint( __( 'There are no social links yet. Enter them under Venue details.', 'kerbit-dev' ) );
	return;
}
?>
<div <?php echo get_block_wrapper_attributes(); ?>><?php echo $links; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup from the helpers. ?></div>
