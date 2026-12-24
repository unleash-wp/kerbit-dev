<?php
/**
 * Hero: the output.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$heading = uwp_kerbit_text( 'heading', $block );
$height  = uwp_kerbit_choice( 'height', $block, 'screen' );
$frame   = 'wp-block-uwp-kerbit-hero__picture uwp-media--fill ' . ( 'screen' === $height ? 'uwp-media--parallax' : 'uwp-media--approach uwp-veil' );
$picture = uwp_kerbit_picture( 'image', $block, array( '100vw' => 3 / 2 ), $frame, array( 'loading' => 'eager', 'fetchpriority' => 'high' ) );
if ( '' === $heading . $picture ) {
	return;
}

uwp_kerbit_seen( 'hero', array( 'text' => uwp_kerbit_text( 'text', $block ), 'image' => uwp_kerbit_image_id( 'image', $block ) ) );
$classes = 'uwp-section uwp-ground uwp-ground--dark wp-block-uwp-kerbit-hero--' . $height;
$button  = uwp_kerbit_action( $block );
$links   = '' === $button ? '' : $button . uwp_kerbit_button( uwp_kerbit_link( 'second_link', $block ), 'outline' );
// A page of its own shows the way back, the start page has none.
$trail = is_singular( 'page' ) && ! is_front_page() ? do_blocks( '<!-- wp:breadcrumbs {"separator":"›"} /-->' ) : '';
$copy  = uwp_kerbit_element( 'h1', $heading, 'wp-block-uwp-kerbit-hero__heading uwp-title uwp-title--display' ) . uwp_kerbit_element( 'p', uwp_kerbit_text( 'text', $block ), 'wp-block-uwp-kerbit-hero__text' );
$after = uwp_kerbit_box( $links, 'wp-block-uwp-kerbit-hero__links' ) . ( uwp_kerbit_value( 'show_status', $block ) ? uwp_kerbit_nested_block( 'status' ) : '' );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => $classes ) ); ?>>
	<?php echo $picture . uwp_kerbit_words( $trail . $copy, $after, 'wp-block-uwp-kerbit-hero__body' ) . uwp_kerbit_credit( uwp_kerbit_image_id( 'image', $block ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup from the helpers. ?>
</section>
