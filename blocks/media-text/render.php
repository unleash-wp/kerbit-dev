<?php
/**
 * Picture and text: the output.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$heading = uwp_kerbit_text( 'heading', $block );
$text    = uwp_kerbit_text( 'text', $block );
$layout  = uwp_kerbit_choice( 'layout', $block, 'inset' );
$picture = uwp_kerbit_picture( 'image', $block, array( '(min-width: 64rem) 46vw' => 3 / 2, '100vw' => 3 / 2 ), 'wp-block-uwp-kerbit-media-text__picture' );
if ( '' === $heading . $text . $picture ) {
	return;
}

$root    = 'wp-block-uwp-kerbit-media-text';
$classes = "uwp-section $root--$layout $root--picture-" . uwp_kerbit_choice( 'side', $block, 'left' ) . ( '' === $picture ? " $root--words" : '' ) . ( 'bleed' === $layout ? ' uwp-ground' : '' );
if ( 'inset' === $layout && '' !== $picture ) {
	$picture .= uwp_kerbit_picture( 'image_2', $block, array( '(min-width: 64rem) 20vw' => 1, '40vw' => 1 ), "{$root}__picture {$root}__picture--second" );
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => $classes ) ); ?>>
	<?php echo uwp_kerbit_box( $picture, "{$root}__pictures uwp-reveal" ); ?>
	<?php
	$copy = uwp_kerbit_element( 'h2', $heading, 'uwp-title uwp-title--section' ) . uwp_kerbit_box( wpautop( esc_html( $text ) ), "{$root}__text uwp-text uwp-text--quiet uwp-text--balance" );
	echo uwp_kerbit_words( $copy, uwp_kerbit_action( $block ), "{$root}__body uwp-reveal" );
	?>
</section>
