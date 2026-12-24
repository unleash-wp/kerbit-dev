<?php
/**
 * Notice: the output.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$notice = uwp_kerbit_notice();
if ( '' === $notice ) {
	echo uwp_kerbit_hint( __( 'The notice is off. You switch it on under Venue details.', 'kerbit-dev' ) );
	return;
}

$until   = uwp_kerbit_option( 'notice_until' );
$end     = '' === $until ? false : date_create_immutable( $until . ' +1 day', wp_timezone() );
$wrapper = array( 'class' => 'uwp-ground uwp-ground--accent' );
if ( $end ) {
	$wrapper += array(
		'data-wp-interactive'  => 'uwp-kerbit/notice',
		'data-wp-context'      => wp_json_encode( array( 'end' => $end->getTimestamp(), 'isOver' => false ) ),
		'data-wp-init'         => 'callbacks.end',
		'data-wp-bind--hidden' => 'context.isOver',
	);
}
?>
<div <?php echo get_block_wrapper_attributes( $wrapper ); ?>>
	<p class="uwp-text uwp-text--small uwp-text--balance"><?php echo esc_html( $notice ); ?></p>
</div>
