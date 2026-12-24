<?php
/**
 * Team: the output.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$root   = 'wp-block-uwp-kerbit-team';
$people = '';
for ( $number = 1; $number <= UWP_KERBIT_PEOPLE; $number++ ) {
	$name = uwp_kerbit_text( "name_$number", $block );
	if ( '' === $name ) {
		continue;
	}
	$photo_id = uwp_kerbit_image_id( "photo_$number", $block );
	$position = uwp_kerbit_text( "role_$number", $block );
	$line     = uwp_kerbit_text( "line_$number", $block );
	$photo    = wp_get_attachment_image( $photo_id, 'full', false, array( 'sizes' => uwp_kerbit_sizes( $photo_id, array( '(min-width: 64rem) 25rem' => 4 / 5, '(min-width: 43.75rem) 33vw' => 4 / 5, '40vw' => 4 / 5 ) ) ) );
	uwp_kerbit_seen( 'person', array( 'name' => $name, 'role' => $position, 'line' => $line, 'photo' => $photo_id ) );
	$people .= sprintf(
		'<li class="%1$s__person uwp-reveal">%2$s%3$s</li>',
		$root,
		uwp_kerbit_media( $photo, "{$root}__photo uwp-media--portrait", uwp_kerbit_credit( $photo_id ) ),
		uwp_kerbit_element( 'h3', $name, 'uwp-title uwp-title--card uwp-reveal' )
		. uwp_kerbit_element( 'p', $position, 'uwp-text uwp-text--accent uwp-reveal' )
		. uwp_kerbit_element( 'p', $line, "{$root}__line uwp-text uwp-text--quiet uwp-text--balance uwp-reveal" )
	);
}

$heading = uwp_kerbit_text( 'heading', $block );
if ( '' === $heading . $people ) {
	return;
}

$picture = uwp_kerbit_picture( 'image', $block, array( '(min-width: 64rem) 50vw' => 3 / 2, '100vw' => 3 / 2 ), "{$root}__picture uwp-reveal" );
$copy    = uwp_kerbit_element( 'h2', $heading, 'uwp-title uwp-title--section uwp-reveal' ) . uwp_kerbit_element( 'p', uwp_kerbit_text( 'text', $block ), "{$root}__text uwp-text uwp-text--quiet uwp-text--balance uwp-reveal" );
$people  = '' === $people ? '' : sprintf( '<ul class="%1$s__people uwp-list" role="list">%2$s</ul>', $root, $people );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-section' . ( '' === $picture ? '' : " $root--picture" ) ) ); ?>>
	<?php echo uwp_kerbit_box( $picture . uwp_kerbit_words( $copy, uwp_kerbit_button( uwp_kerbit_link( 'link', $block ), 'outline', true ), "{$root}__words" ), "{$root}__head" ) . $people; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup from the helpers. ?>
</section>
