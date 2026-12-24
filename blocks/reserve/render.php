<?php
/**
 * Reservation button: the output.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$look   = 'outline' === uwp_kerbit_choice( 'look', $block, 'solid' ) ? 'outline' : 'main';
$button = uwp_kerbit_button( uwp_kerbit_reservation(), $look . ( 'small' === uwp_kerbit_choice( 'size', $block, 'normal' ) ? ' small' : '' ) );
if ( '' === $button ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes(); ?>><?php echo $button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup from the helpers. ?></div>
