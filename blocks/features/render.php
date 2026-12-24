<?php
/**
 * Features with icons: the output.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$root    = 'wp-block-uwp-kerbit-features';
$entries = '';
for ( $number = 1; $number <= UWP_KERBIT_ENTRIES; $number++ ) {
	$words = uwp_kerbit_element( 'h3', uwp_kerbit_text( "title_$number", $block ), 'uwp-title uwp-title--card' ) . uwp_kerbit_element( 'p', uwp_kerbit_text( "text_$number", $block ), "{$root}__line uwp-text uwp-text--quiet uwp-text--balance" );
	if ( '' === $words ) {
		continue;
	}
	$icon     = (string) uwp_kerbit_value( "icon_$number", $block );
	$entries .= sprintf(
		'<li class="%1$s__entry %1$s__entry--%2$s uwp-reveal">%3$s%4$s</li>',
		$root,
		sanitize_html_class( basename( $icon ) ),
		uwp_kerbit_box( uwp_kerbit_icon( $icon ), "{$root}__icon uwp-text uwp-text--accent" ),
		uwp_kerbit_box( $words, "{$root}__words" )
	);
}

$heading = uwp_kerbit_text( 'heading', $block );
if ( '' === $heading . $entries ) {
	return;
}

$picture = uwp_kerbit_picture( 'image', $block, array( '(min-width: 43.75rem) 46vw' => 4 / 5, '100vw' => 1 ), "{$root}__picture uwp-reveal" );
$classes = 'uwp-section' . ( '' === $picture ? '' : " $root--picture" . ( uwp_kerbit_value( 'edge', $block ) ? " $root--edge" : '' ) );
$copy    = uwp_kerbit_element( 'h2', $heading, 'uwp-title uwp-title--section uwp-reveal' ) . uwp_kerbit_element( 'p', uwp_kerbit_text( 'text', $block ), 'uwp-text uwp-text--quiet uwp-reveal' );
$entries = '' === $entries ? '' : sprintf( '<ul class="%1$s__list uwp-list" role="list">%2$s</ul>', $root, $entries );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => $classes ) ); ?>>
	<?php echo $picture . uwp_kerbit_words( $copy, $entries, "{$root}__body" ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup from the helpers. ?>
</section>
