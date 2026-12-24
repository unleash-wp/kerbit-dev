<?php
/**
 * Opening hours: what is stored, how it reads, and whether the place is open now.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

/** The numbers of the weekdays, starting with the first day of the week of the site. */
function uwp_kerbit_weekdays() {
	$start = (int) get_option( 'start_of_week', 1 );

	return array_map( static fn( $day ) => ( $start + $day ) % 7, range( 0, 6 ) );
}

/** The opening times of a weekday as list of from and to, such as 17:00:00. Empty when closed. */
function uwp_kerbit_services( $weekday ) {
	$day     = uwp_kerbit_days()[ $weekday ];
	$service = uwp_kerbit_option( $day . '_service' );
	$times   = array();

	if ( in_array( $service, array( 'day', 'split' ), true ) ) {
		$times[] = array( uwp_kerbit_option( $day . '_from' ), uwp_kerbit_option( $day . '_to' ) );
	}
	if ( 'split' === $service ) {
		$times[] = array( uwp_kerbit_option( $day . '_from_2' ), uwp_kerbit_option( $day . '_to_2' ) );
	}

	return array_values( array_filter( $times, static fn( $time ) => '' !== $time[0] && '' !== $time[1] ) );
}

/** The opening times of a weekday in a sentence for that day. */
function uwp_kerbit_day_text( $weekday ) {
	/* translators: %s: opening times, such as 17:00 to 23:00. */
	return array() === uwp_kerbit_services( $weekday ) ? __( 'Closed today', 'kerbit-dev' ) : sprintf( __( 'Today from %s', 'kerbit-dev' ), uwp_kerbit_services_text( $weekday ) );
}

/** One text for each weekday, starting with Sunday. The page shows the one of today and changes it when it comes from a cache. */
function uwp_kerbit_today_html( array $texts ) {
	$text = $texts[ (int) wp_date( 'w' ) ];

	wp_interactivity_config( 'uwp-kerbit/hours', array( 'timeZone' => wp_timezone_string() ) );
	wp_enqueue_script_module( 'uwp-kerbit-hours-view-script-module' );

	return sprintf(
		'<span data-wp-interactive="uwp-kerbit/hours" %1$s data-wp-init="callbacks.tell" data-wp-text="context.text">%2$s</span>',
		wp_interactivity_data_wp_context( array( 'texts' => $texts, 'text' => $text ) ),
		esc_html( $text )
	);
}

/** False until the first opening time is filled in. An empty table would say that the place is always closed. */
function uwp_kerbit_has_hours() {
	return array() !== array_filter( array_map( 'uwp_kerbit_services', range( 0, 6 ) ) );
}

/** The opening times of a weekday as text. */
function uwp_kerbit_services_text( $weekday ) {
	$format   = get_option( 'time_format' );
	$services = array_map(
		static fn( $time ) => sprintf(
			/* translators: 1: opening time, 2: closing time. */
			__( '%1$s to %2$s', 'kerbit-dev' ),
			mysql2date( $format, '2000-01-01 ' . $time[0] ),
			mysql2date( $format, '2000-01-01 ' . $time[1] )
		),
		uwp_kerbit_services( $weekday )
	);

	return $services ? implode( ', ', $services ) : __( 'Closed', 'kerbit-dev' );
}

/** The same as markup. A line breaks between two services, never inside one. */
function uwp_kerbit_services_html( $weekday ) {
	$services = explode( ', ', uwp_kerbit_services_text( $weekday ) );

	return '<span class="wp-block-uwp-kerbit-hours__service">' . implode( ',</span> <span class="wp-block-uwp-kerbit-hours__service">', array_map( 'esc_html', $services ) ) . '</span>';
}

/** The weekdays in groups: days that follow each other with the same times. Sunday and Monday do too, wherever the week starts. */
function uwp_kerbit_weekday_groups() {
	$groups = array();
	$last   = null;
	foreach ( uwp_kerbit_weekdays() as $weekday ) {
		$times = uwp_kerbit_services( $weekday );
		if ( $times === $last ) {
			$groups[ array_key_last( $groups ) ][] = $weekday;
		} else {
			$groups[] = array( $weekday );
		}
		$last = $times;
	}
	if ( count( $groups ) > 1 && uwp_kerbit_services( $groups[0][0] ) === $last ) {
		array_push( $groups[ array_key_last( $groups ) ], ...array_shift( $groups ) );
	}

	return $groups;
}

/** The name of a group, such as Wednesday and Thursday or Monday to Friday. */
function uwp_kerbit_weekdays_text( array $weekdays ) {
	global $wp_locale;

	$first = $wp_locale->get_weekday( $weekdays[0] );
	$last  = $wp_locale->get_weekday( end( $weekdays ) );
	switch ( count( $weekdays ) ) {
		case 1:
			return $first;
		case 2:
			/* translators: 1: weekday, 2: the weekday after it. */
			return sprintf( __( '%1$s and %2$s', 'kerbit-dev' ), $first, $last );
		case 7:
			return __( 'Every day', 'kerbit-dev' );
		default:
			/* translators: 1: first weekday, 2: last weekday. */
			return sprintf( _x( '%1$s to %2$s', 'weekdays', 'kerbit-dev' ), $first, $last );
	}
}

/** Opening and closing moments from yesterday to a week from now. Yesterday can last until after midnight. */
function uwp_kerbit_periods( DateTimeImmutable $now ) {
	$periods = array();

	for ( $offset = -1; $offset <= 7; $offset++ ) {
		$date = $now->setTime( 0, 0 )->modify( $offset . ' days' );
		foreach ( uwp_kerbit_services( (int) $date->format( 'w' ) ) as list( $from, $to ) ) {
			$opens     = $date->modify( $from );
			$closes    = $date->modify( $to );
			$periods[] = array( $opens, $closes > $opens ? $closes : $closes->modify( '+1 day' ) );
		}
	}

	return $periods;
}

function uwp_kerbit_status_change( $at, $open, $text ) {
	return array( 'at' => $at, 'open' => $open, 'text' => $text );
}

/**
 * The status now and every later change of it, so a cached page moves on to the right text by itself.
 *
 * @return array List of at (timestamp), open and text.
 */
function uwp_kerbit_status_changes( ?DateTimeImmutable $now = null ) {
	$now     = $now ?? current_datetime();
	$format  = get_option( 'time_format' );
	$changes = array();
	$closed  = 0;

	foreach ( uwp_kerbit_periods( $now ) as list( $opens, $closes ) ) {
		$start    = $opens->getTimestamp();
		$midnight = $opens->setTime( 0, 0 )->getTimestamp();
		$time     = wp_date( $format, $start );

		if ( $midnight > $closed ) {
			/* translators: 1: weekday, 2: time. */
			$changes[] = uwp_kerbit_status_change( $closed, false, sprintf( __( 'Opens %1$s at %2$s', 'kerbit-dev' ), wp_date( 'l', $start ), $time ) );
		}
		/* translators: %s: time. */
		$changes[] = uwp_kerbit_status_change( max( $midnight, $closed ), false, sprintf( __( 'Opens today at %s', 'kerbit-dev' ), $time ) );

		$closed = $closes->getTimestamp();
		/* translators: %s: time. */
		$changes[] = uwp_kerbit_status_change( $start, true, sprintf( __( 'Open until %s', 'kerbit-dev' ), wp_date( $format, $closed ) ) );
	}

	$past = count( array_filter( $changes, static fn( $change ) => $change['at'] <= $now->getTimestamp() ) );

	return array_slice( $changes, max( 0, $past - 1 ) );
}
