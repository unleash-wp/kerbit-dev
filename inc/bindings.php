<?php
/**
 * Block Bindings: core blocks print Venue details and the values of a dish.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

/** A value of Venue details for a core block. Empty when nothing is filled in, the block then prints nothing. */
function uwp_kerbit_venue_binding( $args, $block, $attribute ) {
	$key   = is_string( $args['key'] ?? null ) ? $args['key'] : '';
	$links = uwp_kerbit_contact_links();

	if ( isset( $links[ $key ] ) ) {
		$url = esc_url( $links[ $key ]['url'] );
		return 'url' === $attribute ? $url : sprintf( '<a href="%1$s">%2$s</a>', $url, esc_html( $links[ $key ]['title'] ) );
	}
	if ( 'address' === $key && '' !== uwp_kerbit_address_html() ) {
		return uwp_kerbit_address_html();
	}
	if ( 'address_line' === $key ) {
		return uwp_kerbit_address_line();
	}
	if ( 'reserve' === $key ) {
		$link = uwp_kerbit_reservation();
		return '' === esc_url( $link['url'] ) ? '' : uwp_kerbit_text_link( $link );
	}
	if ( 'copyright' === $key ) {
		return esc_html( '© ' . wp_date( 'Y' ) . ' ' . uwp_kerbit_plain( get_bloginfo( 'name', 'display' ) ) );
	}
	if ( in_array( $key, array( 'today_line', 'today' ), true ) && uwp_kerbit_has_hours() ) {
		return uwp_kerbit_today_html( array_map( 'today' === $key ? 'uwp_kerbit_services_text' : 'uwp_kerbit_day_text', range( 0, 6 ) ) );
	}

	return '';
}

/** A value of the dish that is shown. Empty for a dish with a password. */
function uwp_kerbit_dish_binding( $args, $block ) {
	$post_id = (int) ( $block->context['postId'] ?? 0 );
	if ( 'uwp_dish' !== get_post_type( $post_id ) || post_password_required( $post_id ) ) {
		return '';
	}

	switch ( $args['key'] ?? '' ) {
		case 'price':
			return esc_html( uwp_kerbit_dish_price_text( $post_id ) );
		case 'description':
			return esc_html( (string) uwp_kerbit_meta( 'description', $post_id ) );
		default:
			return '';
	}
}

/** A core block whose bound values are all empty prints nothing, not even its empty element. Authors can store any shape, so it is checked. */
function uwp_kerbit_hide_empty_bindings( $html, $parsed, $block ) {
	$bindings = $parsed['attrs']['metadata']['bindings'] ?? array();
	$bindings = array_filter(
		is_array( $bindings ) ? $bindings : array(),
		static fn( $binding ) => is_array( $binding ) && is_string( $binding['source'] ?? null ) && is_array( $binding['args'] ?? array() ) && str_starts_with( $binding['source'], 'uwp-kerbit/' )
	);
	foreach ( $bindings as $attribute => $binding ) {
		$source = get_block_bindings_source( $binding['source'] );
		if ( ! $source || '' !== $source->get_value( $binding['args'] ?? array(), $block, $attribute ) ) {
			return $html;
		}
	}

	return array() === $bindings ? $html : '';
}
add_filter( 'render_block', 'uwp_kerbit_hide_empty_bindings', 10, 3 );

/** WordPress cleans a bound text and makes the number in its links readable again. */
function uwp_kerbit_guard_bound_links( $html, $parsed ) {
	if ( ! isset( $parsed['attrs']['metadata']['bindings'] ) ) {
		return $html;
	}

	return preg_replace_callback( '/href="\K(?:tel|mailto|sms):[^"]+/i', static fn( $found ) => uwp_kerbit_href( html_entity_decode( $found[0] ) ), $html );
}
add_filter( 'render_block', 'uwp_kerbit_guard_bound_links', 11, 2 );

/** Gives the editor the same values. An empty one says there where to fill it in. */
function uwp_kerbit_editor_bindings() {
	$values = array(
		'address'      => __( 'Add your address under Venue details.', 'kerbit-dev' ),
		'address_line' => __( 'Add your address under Venue details.', 'kerbit-dev' ),
		'map'          => __( 'Add a map link under Venue details.', 'kerbit-dev' ),
		'today'        => __( 'Add your hours under Venue details.', 'kerbit-dev' ),
		'today_line'   => __( 'Add your hours under Venue details.', 'kerbit-dev' ),
		'reserve'      => __( 'Say under Venue details how guests reserve.', 'kerbit-dev' ),
		'phone'        => __( 'Add your phone number under Venue details.', 'kerbit-dev' ),
		'email'        => __( 'Add your email under Venue details.', 'kerbit-dev' ),
		'copyright'    => '',
	);
	foreach ( $values as $key => $hint ) {
		$value          = uwp_kerbit_venue_binding( array( 'key' => $key ), null, 'content' );
		$values[ $key ] = '' === $value ? $hint : wp_kses( $value, array( 'a' => array( 'href' => true ), 'br' => array() ) );
	}

	$asset = uwp_kerbit_asset( 'assets/js/bindings.js' );
	wp_enqueue_script( 'uwp-kerbit-bindings', $asset['url'], array( 'wp-blocks' ), $asset['version'], true );
	wp_add_inline_script( 'uwp-kerbit-bindings', 'window.uwpKerbitVenue = ' . wp_json_encode( $values, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES ) . ';', 'before' );
}
add_action( 'enqueue_block_editor_assets', 'uwp_kerbit_editor_bindings' );

function uwp_kerbit_register_bindings() {
	register_block_bindings_source(
		'uwp-kerbit/venue',
		array(
			'label'              => __( 'Venue details', 'kerbit-dev' ),
			'get_value_callback' => 'uwp_kerbit_venue_binding',
		)
	);
	register_block_bindings_source(
		'uwp-kerbit/dish',
		array(
			'label'              => __( 'Dish', 'kerbit-dev' ),
			'get_value_callback' => 'uwp_kerbit_dish_binding',
			'uses_context'       => array( 'postId' ),
		)
	);
}
add_action( 'init', 'uwp_kerbit_register_bindings' );
