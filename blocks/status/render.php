<?php
/**
 * Opening status: the output.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$changes = uwp_kerbit_status_changes();
if ( array() === $changes ) {
	echo uwp_kerbit_hint( __( 'There are no opening hours yet. Enter them under Venue details.', 'kerbit-dev' ) );
	return;
}

$context = array(
	'changes' => $changes,
	'text'    => $changes[0]['text'],
	'isOpen'  => $changes[0]['open'],
);
$wrapper = array(
	'class'                  => 'uwp-text uwp-text--small' . ( $changes[0]['open'] ? ' is-open' : '' ),
	'data-wp-interactive'    => 'uwp-kerbit/status',
	'data-wp-init'           => 'callbacks.follow',
	'data-wp-class--is-open' => 'context.isOpen',
	'data-wp-text'           => 'context.text',
);
?>
<p
	<?php
	echo get_block_wrapper_attributes( $wrapper ) . ' ';
	echo wp_interactivity_data_wp_context( $context ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress.
	?>
><?php echo esc_html( $context['text'] ); ?></p>
