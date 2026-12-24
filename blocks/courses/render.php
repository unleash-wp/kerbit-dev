<?php
/**
 * Courses: the output.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$courses = uwp_kerbit_courses( uwp_kerbit_list( 'courses', $block ) );
if ( array() === $courses ) {
	return;
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-section' ) ); ?>>
	<?php echo uwp_kerbit_element( 'h2', uwp_kerbit_text( 'heading', $block ), 'wp-block-uwp-kerbit-courses__heading uwp-title uwp-title--section uwp-reveal' ); ?>
	<?php // The list fades in as a whole. A row that moves would become the frame of its photo. ?>
	<ul class="wp-block-uwp-kerbit-courses__list uwp-list uwp-reveal" role="list">
		<?php foreach ( $courses as $course ) : ?>
			<li class="wp-block-uwp-kerbit-courses__item uwp-tile uwp-line uwp-line--sweep">
				<?php
				$dish = uwp_kerbit_course_photo( $course->term_id );
				if ( $dish ) {
					echo uwp_kerbit_media( get_the_post_thumbnail( $dish, 'full', array( 'alt' => '', 'sizes' => uwp_kerbit_sizes( get_post_thumbnail_id( $dish ), array( '(min-width: 64rem) 39vw' => 3 / 4, '5rem' => 1 ) ) ) ), 'wp-block-uwp-kerbit-courses__picture uwp-media--square', uwp_kerbit_credit( (int) get_post_thumbnail_id( $dish ), true ) );
				}
				?>
				<a class="wp-block-uwp-kerbit-courses__link uwp-tile__link uwp-title uwp-title--part" href="<?php echo esc_url( get_term_link( $course ) ); ?>">
					<span class="uwp-tile__name"><?php echo esc_html( $course->name ); ?></span>
					<?php echo uwp_kerbit_icon( 'uwp-kerbit/chevron-right', 'wp-block-uwp-kerbit-courses__arrow uwp-tile__chevron' ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
