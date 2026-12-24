<?php
/**
 * Quick bar: the output.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$contact = uwp_kerbit_contact_links();
$links   = uwp_kerbit_filled_links(
	array(
		array( 'url' => $contact['phone']['url'] ?? '', 'title' => uwp_kerbit_text( 'call', $block ) ),
		array( 'url' => $contact['map']['url'] ?? '', 'title' => uwp_kerbit_text( 'find_us', $block ) ),
		uwp_kerbit_reservation(),
	)
);
if ( array() === $links ) {
	return;
}
?>
<nav <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-ground uwp-ground--soft uwp-line', 'aria-label' => __( 'Quick contact', 'kerbit-dev' ) ) ); ?>>
	<?php echo uwp_kerbit_link_list( $links, 'wp-block-uwp-kerbit-quick-bar__links', 'wp-block-uwp-kerbit-quick-bar__item uwp-line uwp-line--column', 'wp-block-uwp-kerbit-quick-bar__link uwp-text uwp-text--small uwp-text--medium' ); ?>
</nav>
