<?php
/**
 * Contact details: the output.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$show    = uwp_kerbit_choice( 'show', $block, 'all' );
$hidden  = array(
	'place'   => array( 'phone', 'email' ),
	'contact' => array( 'map' ),
);
$links   = array_diff_key( uwp_kerbit_contact_links(), array_flip( $hidden[ $show ] ?? array() ) );
$address = 'contact' === $show ? '' : uwp_kerbit_address_html();
$links   = uwp_kerbit_link_list( $links, 'wp-block-uwp-kerbit-contact__links', 'uwp-reveal', 'uwp-link' );
if ( '' === $address . $links ) {
	return;
}
?>
<address <?php echo get_block_wrapper_attributes(); ?>>
	<?php echo '' === $address ? '' : "<p>$address</p>"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup from the helpers. ?>
	<?php echo $links; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup from the helpers. ?>
</address>
