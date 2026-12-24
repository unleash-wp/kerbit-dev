<?php
/**
 * Call to action: the output.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$copy    = uwp_kerbit_element( 'h2', uwp_kerbit_text( 'heading', $block ), 'wp-block-uwp-kerbit-cta__heading uwp-title uwp-title--section' )
	. uwp_kerbit_element( 'p', uwp_kerbit_text( 'text', $block ), 'wp-block-uwp-kerbit-cta__text' );
$picture = uwp_kerbit_picture( 'image', $block, array( '(min-width: 64rem) 66vw' => 3 / 2, '100vw' => 4 / 5 ), 'wp-block-uwp-kerbit-cta__picture uwp-media--fill uwp-media--parallax uwp-reveal' );
$body    = uwp_kerbit_words( $copy, uwp_kerbit_action( $block ), 'wp-block-uwp-kerbit-cta__body uwp-reveal' );
if ( '' === $copy ) {
	return;
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-section wp-block-uwp-kerbit-cta--' . ( '' === $picture ? 'band' : 'picture uwp-ground uwp-ground--dark' ) ) ); ?>>
	<?php echo $picture; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup from the helpers. ?>
	<?php echo $body . uwp_kerbit_credit( uwp_kerbit_image_id( 'image', $block ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup from the helpers. ?>
</section>
