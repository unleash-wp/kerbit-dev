<?php
/**
 * Quote: the output.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$quote = uwp_kerbit_text( 'quote', $block );
if ( '' === $quote ) {
	return;
}

$picture = uwp_kerbit_picture( 'image', $block, array( '(min-width: 64rem) 100vw' => 3 / 2, '(min-width: 43.75rem) 100vw' => 1, '100vw' => 1 / 2 ), 'wp-block-uwp-kerbit-quote__picture uwp-media--fill uwp-media--parallax uwp-veil uwp-reveal' );
?>
<figure <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-section' . ( '' === $picture ? '' : ' wp-block-uwp-kerbit-quote--picture uwp-ground uwp-ground--dark' ) ) ); ?>>
	<?php echo $picture; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup from the helpers. ?>
	<blockquote class="wp-block-uwp-kerbit-quote__body uwp-reveal">
		<?php echo uwp_kerbit_element( 'p', $quote, 'uwp-title uwp-title--section' ); ?>
	</blockquote>
	<?php echo uwp_kerbit_credit( uwp_kerbit_image_id( 'image', $block ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup from the helpers. ?>
	<?php echo uwp_kerbit_element( 'figcaption', uwp_kerbit_text( 'author', $block ), 'uwp-text uwp-text--small uwp-text--quiet uwp-reveal' ); ?>
</figure>
