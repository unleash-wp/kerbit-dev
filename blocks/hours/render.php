<?php
/**
 * Opening hours: the output.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

if ( ! uwp_kerbit_has_hours() ) {
	return;
}

$today = (int) wp_date( 'w' );
wp_interactivity_config( 'uwp-kerbit/hours', array( 'timeZone' => wp_timezone_string() ) );
$is_short   = 'groups' === uwp_kerbit_choice( 'view', $block, 'days' );
$groups     = $is_short ? uwp_kerbit_weekday_groups() : array_chunk( uwp_kerbit_weekdays(), 1 );
$class_name = $is_short ? 'wp-block-uwp-kerbit-hours--short' : '';
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => $class_name, 'data-wp-interactive' => 'uwp-kerbit/hours' ) ); ?>>
	<?php echo uwp_kerbit_element( 'h2', uwp_kerbit_text( 'heading', $block ), 'uwp-title uwp-title--card' ); ?>
	<table class="wp-block-uwp-kerbit-hours__table">
		<tbody>
			<?php
			foreach ( $groups as $weekdays ) :
				$context = array( 'days' => $weekdays, 'current' => in_array( $today, $weekdays, true ) ? 'date' : null );
				?>
				<tr class="wp-block-uwp-kerbit-hours__day uwp-line uwp-text" <?php echo wp_interactivity_data_wp_context( $context ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?> data-wp-init="callbacks.mark" data-wp-bind--aria-current="context.current" data-wp-class--uwp-text--accent="context.current">
					<th class="wp-block-uwp-kerbit-hours__name uwp-text" scope="row"><?php echo esc_html( uwp_kerbit_weekdays_text( $weekdays ) ); ?></th>
					<td class="wp-block-uwp-kerbit-hours__times"><?php echo uwp_kerbit_services_html( $weekdays[0] ); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php echo uwp_kerbit_element( 'p', uwp_kerbit_text( 'text', $block ), 'uwp-text uwp-text--small uwp-text--quiet' ); ?>
</div>
