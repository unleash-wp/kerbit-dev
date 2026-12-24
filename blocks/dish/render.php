<?php
/**
 * Dish details: the output.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$dish_id = (int) ( $block->context['postId'] ?? 0 );
$details = 'uwp_dish' === get_post_type( $dish_id ) ? uwp_kerbit_dish_details( $dish_id ) : '';
if ( '' === $details ) {
	echo uwp_kerbit_hint( __( 'The price and the description of the dish stand here.', 'kerbit-dev' ) );
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => uwp_kerbit_dish_class( $dish_id ) ) ); ?>><?php echo $details; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup from the helpers. ?></div>
