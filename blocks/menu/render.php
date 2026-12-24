<?php
/**
 * Menu: the output.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$filter  = (bool) uwp_kerbit_value( 'show_filter', $block );
$diet    = $filter ? uwp_kerbit_requested_diet() : '';
$slugs   = uwp_kerbit_list( 'courses', $block );
$slugs   = array() === $slugs && is_tax( 'uwp_course' ) ? array( get_queried_object()->slug ) : $slugs;
$courses = uwp_kerbit_menu( $slugs, $diet, (int) uwp_kerbit_value( 'limit', $block ) );
if ( array() === $courses && '' === $diet ) {
	return;
}

uwp_kerbit_seen( 'menu', $courses );
$heading = uwp_kerbit_text( 'heading', $block );
$on_show = is_tax( 'uwp_course' ) ? get_queried_object()->slug : '';
$is_page = is_post_type_archive( 'uwp_dish' ) || is_tax( 'uwp_course' );
$level   = '' === $heading ? 2 : 3;
$photos  = (bool) uwp_kerbit_value( 'show_photos', $block );
$ground  = uwp_kerbit_ground_style( $block->parsed_block['attrs']['background'] ?? '' );
$wrapper = array(
	'class'                 => 'uwp-section' . ( '' === $ground ? '' : ' wp-block-uwp-kerbit-menu--ground' ),
	'data-wp-interactive'   => 'uwp-kerbit/menu',
	'data-wp-router-region' => wp_unique_prefixed_id( 'uwp-kerbit-menu-' ),
);
?>
<section <?php echo get_block_wrapper_attributes( $wrapper ); ?>>
	<div class="wp-block-uwp-kerbit-menu__sheet"<?php echo '' === $ground ? '' : ' style="' . esc_attr( $ground ) . '"'; ?>>
		<?php
		echo uwp_kerbit_element( 'h2', $heading, 'uwp-title uwp-title--section' );
		echo uwp_kerbit_element( 'p', uwp_kerbit_text( 'text', $block ), 'wp-block-uwp-kerbit-menu__text uwp-text uwp-text--balance' );
		if ( $filter ) {
			echo uwp_kerbit_diet_filter( $diet );
		}
		?>
		<div class="wp-block-uwp-kerbit-menu__courses" data-wp-class--is-loading="state.isLoading" data-wp-bind--aria-busy="state.isLoading">
			<?php
			foreach ( $courses as $course ) :
				// The page of a course already says its name and description.
				$titled = '' === $on_show || $course['slug'] !== $on_show;
				?>
				<div class="wp-block-uwp-kerbit-menu__course uwp-line"<?php echo '' === $course['slug'] ? '' : ' id="' . esc_attr( $course['slug'] ) . '"'; ?>>
					<div class="wp-block-uwp-kerbit-menu__course-head">
						<?php
						if ( $titled ) {
							echo uwp_kerbit_element( "h$level", $course['name'], 'wp-block-uwp-kerbit-menu__course-name uwp-title uwp-title--part uwp-reveal' );
							echo uwp_kerbit_element( 'p', $course['description'], 'wp-block-uwp-kerbit-menu__course-text uwp-text uwp-text--quiet uwp-text--balance uwp-reveal' );
						}
						$dish = $photos ? uwp_kerbit_first_photo( $course['dishes'] ) : null;
						if ( $dish ) {
							// On the page of the menu the first photo is the largest thing in the first screen, so it neither waits nor fades.
							$is_lead = $is_page && $course === $courses[0];
							$loading = $is_lead ? array( 'loading' => 'eager', 'fetchpriority' => 'high' ) : array();
							echo uwp_kerbit_media( get_the_post_thumbnail( $dish, 'full', $loading + array( 'sizes' => uwp_kerbit_sizes( get_post_thumbnail_id( $dish ), array( '(min-width: 64rem) 25vw' => 2 / 5, '(min-width: 43.75rem) 25vw' => 3 / 4, '100vw' => 3 / 2 ) ) ) ), 'wp-block-uwp-kerbit-menu__picture uwp-media--wide' . ( $is_lead ? '' : ' uwp-reveal' ), uwp_kerbit_credit( (int) get_post_thumbnail_id( $dish ) ) );
						}
						?>
					</div>
					<ul class="wp-block-uwp-kerbit-menu__dishes uwp-list" role="list">
						<?php foreach ( $course['dishes'] as $dish ) : ?>
							<li class="wp-block-uwp-kerbit-menu__dish uwp-tile uwp-line <?php echo esc_attr( uwp_kerbit_dish_class( $dish->ID ) ); ?> uwp-reveal" id="dish-<?php echo esc_attr( $dish->post_name ); ?>">
								<?php echo uwp_kerbit_dish_name( $dish, '' === $course['name'] || ! $titled ? $level : $level + 1 ) . uwp_kerbit_dish_details( $dish->ID ); ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
			<?php echo array() === $courses ? uwp_kerbit_element( 'p', __( 'No dish fits this choice today. Ask us, we often find a way.', 'kerbit-dev' ), 'wp-block-uwp-kerbit-menu__empty' ) : ''; ?>
		</div>
		<?php
		echo uwp_kerbit_element( 'p', uwp_kerbit_text( 'note', $block ), 'wp-block-uwp-kerbit-menu__note uwp-line uwp-text uwp-text--small uwp-text--quiet uwp-reveal' );
		echo uwp_kerbit_action( $block );
		?>
	</div>
</section>
