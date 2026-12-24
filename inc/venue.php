<?php
/**
 * Contact, reservation and social links from Venue details, ready for the blocks and bindings.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

/** Every plain character in code. antispambot() picks some at random, so a number can stay readable and the page is never twice the same. */
function uwp_kerbit_hidden( $value ) {
	return preg_replace_callback( '/[\x00-\x7f]/', static fn( $found ) => '&#' . ord( $found[0] ) . ';', $value );
}

/** An address ready to print. Robots cannot read a phone number or an email in it, browsers can. */
function uwp_kerbit_href( $url ) {
	return esc_url( preg_replace_callback( '/^(?:tel|mailto|sms):\K[^?]+/i', static fn( $found ) => uwp_kerbit_hidden( $found[0] ), $url ) );
}

function uwp_kerbit_phone_url( $phone ) {
	// The zero in +43 (0)1 is only for calls from inside the country.
	$phone  = preg_replace( '/^(\s*(?:\+|00)[^(]*)\(0\)/', '$1', $phone );
	$number = preg_replace( '/[^0-9+]/', '', $phone );

	return '' === $number ? '' : 'tel:' . $number;
}

function uwp_kerbit_email_url( $email ) {
	return is_email( $email ) ? 'mailto:' . $email : '';
}

/** Address and text of the reservation button. The address is empty when guests cannot reserve. */
function uwp_kerbit_reservation() {
	$phone = uwp_kerbit_option( 'reserve_phone' );
	$email = uwp_kerbit_option( 'reserve_email' );
	$urls  = array(
		'phone' => uwp_kerbit_phone_url( '' === $phone ? uwp_kerbit_option( 'phone' ) : $phone ),
		'email' => uwp_kerbit_email_url( '' === $email ? uwp_kerbit_option( 'email' ) : $email ),
		'link'  => uwp_kerbit_option( 'reserve_url' ),
	);

	return array(
		'url'   => $urls[ uwp_kerbit_option( 'reserve_by' ) ] ?? '',
		'title' => uwp_kerbit_option( 'reserve_label' ),
	);
}

function uwp_kerbit_filled_links( array $links ) {
	return array_filter( $links, static fn( $link ) => '' !== esc_url( $link['url'] ) );
}

/** Phone, email and map as links with address and text, without the empty ones. */
function uwp_kerbit_contact_links() {
	$phone = uwp_kerbit_option( 'phone' );
	$email = uwp_kerbit_option( 'email' );

	return uwp_kerbit_filled_links(
		array(
			'phone' => array( 'url' => uwp_kerbit_phone_url( $phone ), 'title' => uwp_kerbit_hidden( $phone ) ),
			'email' => array( 'url' => uwp_kerbit_email_url( $email ), 'title' => uwp_kerbit_hidden( $email ) ),
			'map'   => array( 'url' => uwp_kerbit_option( 'map' ), 'title' => __( 'Show on the map', 'kerbit-dev' ) ),
		)
	);
}

function uwp_kerbit_social_links() {
	$links = array();
	foreach ( uwp_kerbit_social_networks() as $name => $label ) {
		$links[ $name ] = array( 'url' => uwp_kerbit_option( $name ), 'title' => $label );
	}

	return uwp_kerbit_filled_links( $links );
}

/** Links as a list, with the classes for the list, its entries and the links. */
function uwp_kerbit_link_list( array $links, $list_class, $item_class, $link_class ) {
	$items = '';
	foreach ( $links as $link ) {
		$items .= sprintf( '<li class="%3$s"><a class="%4$s" href="%1$s">%2$s</a></li>', uwp_kerbit_href( $link['url'] ), esc_html( $link['title'] ), esc_attr( $item_class ), esc_attr( $link_class ) );
	}

	return '' === $items ? '' : sprintf( '<ul class="uwp-list %1$s" role="list">%2$s</ul>', esc_attr( $list_class ), $items );
}

/** Street and city, one below the other. */
function uwp_kerbit_address_html() {
	$lines = array_filter( array( uwp_kerbit_option( 'street' ), uwp_kerbit_option( 'city' ) ), 'strlen' );

	return implode( '<br>', array_map( 'esc_html', $lines ) );
}

/** A link from address and text. Without an address only the text, without a text nothing. */
function uwp_kerbit_text_link( array $link ) {
	$url  = uwp_kerbit_href( $link['url'] );
	$text = esc_html( $link['title'] );

	return '' === $text || '' === $url ? $text : sprintf( '<a href="%1$s">%2$s</a>', $url, $text );
}

/** Street and city in one line, which breaks only between the two. With a map link it leads there. */
function uwp_kerbit_address_line() {
	$lines = array_filter( array( uwp_kerbit_option( 'street' ), uwp_kerbit_option( 'city' ) ), 'strlen' );

	return uwp_kerbit_text_link( array( 'url' => uwp_kerbit_option( 'map' ), 'title' => implode( ', ', str_replace( ' ', "\u{a0}", $lines ) ) ) );
}

/** The profiles as icons. A network without an icon in the set shows its name. */
function uwp_kerbit_social_html() {
	$items = '';
	foreach ( uwp_kerbit_social_links() as $name => $link ) {
		$icon   = uwp_kerbit_icon( 'uwp-kerbit/' . $name, 'uwp-round__icon' );
		$label  = esc_html( $link['title'] );
		$items .= sprintf(
			'<li><a class="%1$s" href="%2$s">%3$s</a></li>',
			'' === $icon ? 'uwp-link uwp-link--quiet' : 'wp-block-uwp-kerbit-social__icon uwp-round uwp-round--plain has-icon',
			uwp_kerbit_href( $link['url'] ),
			'' === $icon ? $label : $icon . '<span class="screen-reader-text">' . $label . '</span>'
		);
	}

	return '' === $items ? '' : sprintf( '<ul class="wp-block-uwp-kerbit-social__links uwp-list" role="list">%s</ul>', $items );
}

/** The notice above the header, empty when it is off or its last day is over. */
function uwp_kerbit_notice() {
	$until = uwp_kerbit_option( 'notice_until' );

	if ( ! uwp_kerbit_option( 'notice_show' ) || ( '' !== $until && $until < wp_date( 'Y-m-d' ) ) ) {
		return '';
	}

	return uwp_kerbit_option( 'notice_text' );
}
