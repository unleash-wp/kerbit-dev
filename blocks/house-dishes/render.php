<?php
/**
 * House dishes: the output.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$dishes = uwp_kerbit_house_dishes( array( 'picked' => uwp_kerbit_list( 'picked', $block ) ) + $attributes );
if ( array() === $dishes ) {
	return;
}

$heading = uwp_kerbit_text( 'heading', $block );
$label   = '' === $heading ? __( 'House dishes', 'kerbit-dev' ) : $heading;
$archive = (string) get_post_type_archive_link( 'uwp_dish' );
$wrapper = array(
	'class'               => 'uwp-section',
	'data-wp-interactive' => 'uwp-kerbit/house-dishes',
	'data-wp-context'     => wp_json_encode( array( 'canScroll' => false, 'atStart' => true, 'atEnd' => true ) ),
);
?>
<section <?php echo get_block_wrapper_attributes( $wrapper ); ?>>
	<div class="wp-block-uwp-kerbit-house-dishes__head uwp-reveal">
		<?php
		echo uwp_kerbit_element( 'h2', $heading, 'wp-block-uwp-kerbit-house-dishes__heading uwp-title uwp-title--section' );
		echo uwp_kerbit_element( 'p', uwp_kerbit_text( 'text', $block ), 'uwp-text uwp-text--quiet uwp-text--balance' );
		?>
		<div class="wp-block-uwp-kerbit-house-dishes__controls" hidden data-wp-bind--hidden="!context.canScroll">
			<button type="button" class="uwp-round" aria-label="<?php esc_attr_e( 'Previous dish', 'kerbit-dev' ); ?>" data-wp-bind--aria-disabled="context.atStart" data-wp-on--click="actions.previous"><?php echo uwp_kerbit_icon( 'uwp-kerbit/chevron-left', 'uwp-round__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- An icon of the theme. ?></button>
			<button type="button" class="uwp-round" aria-label="<?php esc_attr_e( 'Next dish', 'kerbit-dev' ); ?>" data-wp-bind--aria-disabled="context.atEnd" data-wp-on--click="actions.next"><?php echo uwp_kerbit_icon( 'uwp-kerbit/chevron-right', 'uwp-round__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- An icon of the theme. ?></button>
		</div>
	</div>
	<div class="wp-block-uwp-kerbit-house-dishes__frame" data-wp-class--has-before="!context.atStart" data-wp-class--has-after="!context.atEnd">
	<div class="wp-block-uwp-kerbit-house-dishes__viewport" role="region" aria-label="<?php echo esc_attr( $label ); ?>" tabindex="0" data-wp-init="callbacks.watch" data-wp-on--scroll="actions.follow" data-wp-on--wheel="actions.turn" data-wp-on--keydown="actions.type" data-wp-on--pointerdown="actions.drag">
		<ul class="wp-block-uwp-kerbit-house-dishes__track uwp-list" role="list" data-reveal-row>
			<?php foreach ( $dishes as $dish ) : ?>
				<li class="wp-block-uwp-kerbit-house-dishes__slide uwp-tile <?php echo esc_attr( uwp_kerbit_dish_class( $dish->ID ) ); ?> uwp-reveal">
					<?php
					echo uwp_kerbit_media( get_the_post_thumbnail( $dish, 'full', array( 'sizes' => uwp_kerbit_sizes( get_post_thumbnail_id( $dish ), array( '(min-width: 64rem) 28vw' => 4 / 5, '(min-width: 43.75rem) 42vw' => 4 / 5, '76vw' => 4 / 5 ) ) ) ), 'uwp-media--portrait', uwp_kerbit_credit( (int) get_post_thumbnail_id( $dish ) ) );
					// The words come into view later than the photo, so they fade in on their own.
					$words = uwp_kerbit_dish_name( $dish, '' === $heading ? 2 : 3, $archive . '#dish-' . $dish->post_name ) . uwp_kerbit_dish_details( $dish->ID );
					echo uwp_kerbit_mark_reveal( $words, array( 'uwp-dish__name', 'uwp-dish__prices', 'uwp-dish__description', 'uwp-dish__sold-out', 'uwp-dish__notes' ) );
					?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	</div>
</section>
