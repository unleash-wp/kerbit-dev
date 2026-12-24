<?php
/**
 * Visit us: the output.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

// A link can lead to the hours, such as #find-us-hours, or to the button.
$anchor  = (string) ( $attributes['anchor'] ?? '' );
$picture = uwp_kerbit_picture( 'image', $block, array( '(min-width: 64rem) 46vw' => 3 / 2, '100vw' => 3 / 2 ), 'wp-block-uwp-kerbit-visit__picture uwp-media--wide' );
$button  = uwp_kerbit_action( $block );
$place   = uwp_kerbit_element( 'h2', uwp_kerbit_text( 'heading', $block ), 'uwp-title uwp-title--section' )
	. uwp_kerbit_element( 'p', uwp_kerbit_text( 'text', $block ), 'wp-block-uwp-kerbit-visit__text uwp-text uwp-text--quiet uwp-text--balance' )
	. uwp_kerbit_nested_block( 'contact' )
	. ( '' === $button || '' === $anchor ? $button : sprintf( '<div id="%1$s-reserve">%2$s</div>', esc_attr( $anchor ), $button ) );
$hours   = uwp_kerbit_nested_block( 'hours', '' === $anchor ? array() : array( 'anchor' => $anchor . '-hours' ) );
if ( '' === $picture . $place . $hours ) {
	return;
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-section uwp-ground uwp-ground--soft' ) ); ?>>
	<?php
	echo $picture; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup from the helpers.
	echo uwp_kerbit_box( $place, 'wp-block-uwp-kerbit-visit__place uwp-reveal' );
	echo uwp_kerbit_box( $hours, 'wp-block-uwp-kerbit-visit__hours uwp-reveal' );
	?>
</section>
