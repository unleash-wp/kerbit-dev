<?php
/**
 * The settings page Venue details, one function for each tab.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

/** Field prefixes of the weekdays, keyed like date( 'w' ): 0 is Sunday. */
function uwp_kerbit_days() {
	return array( 'sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat' );
}

function uwp_kerbit_contact_fields() {
	return array(
		'contact_tab' => uwp_kerbit_tab( __( 'Contact', 'kerbit-dev' ) ),
		'street'      => array( 'type' => 'string', 'label' => __( 'Street and number', 'kerbit-dev' ) ),
		'city'        => array( 'type' => 'string', 'label' => __( 'Postcode and city', 'kerbit-dev' ) ),
		'phone'       => array( 'type' => 'tel', 'label' => __( 'Phone', 'kerbit-dev' ) ),
		'email'       => array( 'type' => 'email', 'label' => __( 'Email', 'kerbit-dev' ) ),
		'map'         => array( 'type' => 'url', 'label' => __( 'Link to the map', 'kerbit-dev' ) ),
	);
}

function uwp_kerbit_day_fields( $day, $label ) {
	$open  = uwp_kerbit_when( $day . '_service', 'day', 'split' );
	$split = uwp_kerbit_when( $day . '_service', 'split' );

	return array(
		$day . '_service' => array(
			'type'    => 'radio',
			'label'   => $label,
			'choices' => array(
				'closed' => __( 'Closed', 'kerbit-dev' ),
				'day'    => __( 'Once', 'kerbit-dev' ),
				'split'  => __( 'Twice, with a break', 'kerbit-dev' ),
			),
			'default' => 'closed',
		),
		$day . '_from'    => array( 'type' => 'time_picker', 'label' => __( 'From', 'kerbit-dev' ), 'conditions' => $open ),
		$day . '_to'      => array(
			'type'       => 'time_picker',
			'label'      => __( 'To', 'kerbit-dev' ),
			'help'       => __( 'A time after midnight counts as the next day.', 'kerbit-dev' ),
			'conditions' => $open,
		),
		$day . '_from_2'  => array( 'type' => 'time_picker', 'label' => __( 'From, after the break', 'kerbit-dev' ), 'conditions' => $split ),
		$day . '_to_2'    => array( 'type' => 'time_picker', 'label' => __( 'To, after the break', 'kerbit-dev' ), 'conditions' => $split ),
	);
}

function uwp_kerbit_hours_fields() {
	global $wp_locale;

	$fields = array( 'hours_tab' => uwp_kerbit_tab( __( 'Opening hours', 'kerbit-dev' ) ) );
	foreach ( uwp_kerbit_weekdays() as $weekday ) {
		$fields += uwp_kerbit_day_fields( uwp_kerbit_days()[ $weekday ], $wp_locale->get_weekday( $weekday ) );
	}

	return $fields;
}

function uwp_kerbit_reservation_fields() {
	return array(
		'reserve_tab'   => uwp_kerbit_tab( __( 'Reservations', 'kerbit-dev' ) ),
		'reserve_by'    => array(
			'type'    => 'radio',
			'label'   => __( 'Guests reserve by', 'kerbit-dev' ),
			'help'    => __( 'Every reservation button of the website follows this choice.', 'kerbit-dev' ),
			'choices' => array(
				'phone' => __( 'Phone', 'kerbit-dev' ),
				'email' => __( 'Email', 'kerbit-dev' ),
				'link'  => __( 'Link', 'kerbit-dev' ),
				'none'  => __( 'Not at all', 'kerbit-dev' ),
			),
			'default' => 'phone',
		),
		'reserve_phone' => array(
			'type'       => 'tel',
			'label'      => __( 'Phone for reservations', 'kerbit-dev' ),
			'help'       => __( 'Leave empty to use the number under Contact.', 'kerbit-dev' ),
			'conditions' => uwp_kerbit_when( 'reserve_by', 'phone' ),
		),
		'reserve_email' => array(
			'type'       => 'email',
			'label'      => __( 'Email for reservations', 'kerbit-dev' ),
			'help'       => __( 'Leave empty to use the address under Contact.', 'kerbit-dev' ),
			'conditions' => uwp_kerbit_when( 'reserve_by', 'email' ),
		),
		'reserve_url'   => array(
			'type'       => 'url',
			'label'      => __( 'Address of your booking page', 'kerbit-dev' ),
			'conditions' => uwp_kerbit_when( 'reserve_by', 'link' ),
		),
		'reserve_label' => array(
			'type'       => 'string',
			'label'      => __( 'Text of the button', 'kerbit-dev' ),
			'default'    => __( 'Reserve a table', 'kerbit-dev' ),
			'conditions' => uwp_kerbit_when( 'reserve_by', 'phone', 'email', 'link' ),
		),
	);
}

function uwp_kerbit_notice_fields() {
	$shown = uwp_kerbit_when( 'notice_show', '1' );

	return array(
		'notice_tab'   => uwp_kerbit_tab( __( 'Notice', 'kerbit-dev' ) ),
		'notice_show'  => array(
			'type'    => 'true_false',
			'label'   => __( 'Notice above the header', 'kerbit-dev' ),
			'message' => __( 'For holidays or a private party.', 'kerbit-dev' ),
		),
		'notice_text'  => array( 'type' => 'string', 'label' => __( 'Text', 'kerbit-dev' ), 'conditions' => $shown ),
		'notice_until' => array(
			'type'       => 'date_picker',
			'label'      => __( 'Last day', 'kerbit-dev' ),
			'help'       => __( 'The notice disappears by itself after this day.', 'kerbit-dev' ),
			'conditions' => $shown,
		),
	);
}

function uwp_kerbit_price_fields() {
	return array(
		'price_tab'         => uwp_kerbit_tab( __( 'Prices', 'kerbit-dev' ) ),
		'currency'          => array( 'type' => 'string', 'label' => __( 'Currency sign', 'kerbit-dev' ), 'default' => '€' ),
		'currency_position' => array(
			'type'    => 'radio',
			'label'   => __( 'Place of the sign', 'kerbit-dev' ),
			'choices' => array(
				'after'  => __( 'After the price', 'kerbit-dev' ),
				'before' => __( 'Before the price', 'kerbit-dev' ),
			),
			'default' => 'after',
		),
	);
}

function uwp_kerbit_social_networks() {
	return array(
		'instagram'   => 'Instagram',
		'facebook'    => 'Facebook',
		'linkedin'    => 'LinkedIn',
		'youtube'     => 'YouTube',
		'tiktok'      => 'TikTok',
		'tripadvisor' => 'Tripadvisor',
	);
}

function uwp_kerbit_social_fields() {
	$fields = array( 'social_tab' => uwp_kerbit_tab( __( 'Social links', 'kerbit-dev' ) ) );
	foreach ( uwp_kerbit_social_networks() as $name => $label ) {
		$fields[ $name ] = array( 'type' => 'url', 'label' => $label );
	}

	return $fields;
}

/** Every field of the page "Venue details". */
function uwp_kerbit_venue_fields() {
	return uwp_kerbit_contact_fields() + uwp_kerbit_hours_fields() + uwp_kerbit_reservation_fields() + uwp_kerbit_notice_fields() + uwp_kerbit_price_fields() + uwp_kerbit_social_fields();
}

function uwp_kerbit_register_venue_page() {
	if ( ! defined( 'EASY_FIELDS_VERSION' ) ) {
		return;
	}

	easy_fields_register_options_page(
		array(
			'menu_slug'  => 'uwp-kerbit-venue',
			'page_title' => __( 'Venue details', 'kerbit-dev' ),
			'post_id'    => 'uwp_kerbit',
			'icon_url'   => 'dashicons-store',
			'position'   => 21,
		)
	);
	easy_fields_register_options_fields( 'uwp-kerbit-venue', uwp_kerbit_venue_fields() );
}
add_action( 'init', 'uwp_kerbit_register_venue_page' );
