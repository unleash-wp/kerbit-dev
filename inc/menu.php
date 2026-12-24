<?php
/**
 * Courses and dishes: what the menu blocks show and how a price reads.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

/** The named courses in their order, else all in the order they were created. */
function uwp_kerbit_courses( array $slugs ) {
	if ( array() === $slugs ) {
		$terms = get_terms( array( 'taxonomy' => 'uwp_course', 'orderby' => 'term_id' ) );
		return is_wp_error( $terms ) ? array() : $terms;
	}

	return array_filter( array_map( static fn( $slug ) => get_term_by( 'slug', $slug, 'uwp_course' ), $slugs ) );
}

/** Dishes in the order of the menu. $args adds to the query. */
function uwp_kerbit_dishes( array $args ) {
	return get_posts(
		$args + array(
			'post_type'   => 'uwp_dish',
			'numberposts' => 200, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_numberposts -- A menu has no second page.
			'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		)
	);
}

/** Dishes of one course, or those without any course when $term_id is 0. */
function uwp_kerbit_course_dishes( $term_id ) {
	$rule = $term_id
		? array( 'taxonomy' => 'uwp_course', 'terms' => $term_id, 'include_children' => false )
		: array( 'taxonomy' => 'uwp_course', 'operator' => 'NOT EXISTS' );

	return uwp_kerbit_dishes(
		array(
			'tax_query' => array( $rule ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		)
	);
}

/**
 * The dishes of the block House dishes. Without a photo or behind a password they stay out, and so does the dish on show.
 * Nothing chosen by hand shows the ones marked as house dish.
 */
function uwp_kerbit_house_dishes( array $values ) {
	$source  = $values['source'] ?? 'house';
	$picked  = 'picked' === $source ? array_filter( (array) ( $values['picked'] ?? array() ) ) : array();
	$orderby = $values['orderby'] ?? 'place';
	$count   = $picked ? count( $picked ) : max( 1, absint( $values['count'] ?? 8 ) );
	$args    = array(
		'has_password'  => false,
		'post_name__in' => $picked,
		'post__not_in'  => is_singular( 'uwp_dish' ) ? array( get_queried_object_id() ) : array(),
		'meta_query'    => array( array( 'key' => '_thumbnail_id', 'compare' => 'EXISTS' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
	);
	if ( ! $picked && 'all' !== $source ) {
		$args['meta_query'][] = array( 'key' => 'signature', 'value' => '1' );
	}
	if ( in_array( $orderby, array( 'title', 'date' ), true ) ) {
		$args['orderby'] = array( $orderby => 'down' === ( $values['direction'] ?? 'up' ) ? 'DESC' : 'ASC' );
	}

	$dishes = uwp_kerbit_dishes( $args );
	if ( 'place' === $orderby ) {
		$place = static fn( $dish ) => (int) uwp_kerbit_meta( 'place', $dish->ID ) ?: PHP_INT_MAX; // phpcs:ignore Universal.Operators.DisallowShortTernary.Found -- No place comes last.
		usort( $dishes, static fn( $one, $other ) => $place( $one ) <=> $place( $other ) );
	}

	return array_slice( $dishes, 0, $count );
}

/**
 * Whether somebody may be editing. Visitors do not pay for the queries behind the choices of a field. Blocks register before
 * WordPress knows that a request is for REST, so the address decides.
 */
function uwp_kerbit_needs_choices() {
	// phpcs:ignore WordPress.Security -- only compared.
	return is_admin() || defined( 'WP_CLI' ) || isset( $_GET['rest_route'] ) || str_contains( $_SERVER['REQUEST_URI'] ?? '', '/' . rest_get_url_prefix() . '/' );
}

/** Every dish with its name, for a field that picks some. The short name stays the same when a website moves. Easy Fields refuses an empty list. */
function uwp_kerbit_dish_choices() {
	if ( ! uwp_kerbit_needs_choices() ) {
		return array( 'none' => '' );
	}
	$dishes = array_column( uwp_kerbit_dishes( array( 'update_post_meta_cache' => false, 'update_post_term_cache' => false ) ), 'post_title', 'post_name' );

	return $dishes ? $dishes : array( 'none' => __( 'There are no dishes yet.', 'kerbit-dev' ) );
}

/** Only the dishes that fit a diet. Vegan dishes are vegetarian too. */
function uwp_kerbit_filter_diet( array $dishes, $diet ) {
	$fits = 'vegetarian' === $diet ? array( 'vegetarian', 'vegan' ) : array( $diet );

	return array_filter(
		$dishes,
		static fn( $dish ) => ! post_password_required( $dish ) && in_array( uwp_kerbit_meta( 'diet', $dish->ID ), $fits, true )
	);
}

/** The diet the visitor asked for in the address, empty when it is none of ours. */
function uwp_kerbit_requested_diet() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a public filter that changes nothing.
	$diet = isset( $_GET['diet'] ) ? sanitize_key( $_GET['diet'] ) : '';

	return isset( uwp_kerbit_diets()[ $diet ] ) ? $diet : '';
}

/** The first dish that has a photo, null when there is none. */
function uwp_kerbit_first_photo( array $dishes ) {
	foreach ( $dishes as $dish ) {
		if ( has_post_thumbnail( $dish ) && ! post_password_required( $dish ) ) {
			return $dish;
		}
	}

	return null;
}

/** The dish whose photo stands for a course. House dishes come last, because they have a section of their own. */
function uwp_kerbit_course_photo( $term_id ) {
	$dishes = uwp_kerbit_course_dishes( $term_id );
	$house  = array_filter( $dishes, static fn( $dish ) => (bool) uwp_kerbit_meta( 'signature', $dish->ID ) );
	$others = array_diff_key( $dishes, $house );

	return uwp_kerbit_first_photo( array_merge( $others, $house ) );
}

/** A price with the currency of Venue details. Cents show only when there are some. */
function uwp_kerbit_price( $number ) {
	if ( ! is_numeric( $number ) ) {
		return '';
	}

	$number   = (float) $number;
	$price    = number_format_i18n( $number, floor( $number ) === $number ? 0 : 2 );
	$currency = uwp_kerbit_option( 'currency' );
	if ( '' === $currency ) {
		return $price;
	}

	// A no-break space keeps number and sign on one line. A sign in front needs none, letters such as USD do.
	return 'before' === uwp_kerbit_option( 'currency_position' ) ? $currency . ( preg_match( '/\pL$/u', $currency ) ? "\u{a0}" : '' ) . $price : $price . "\u{a0}" . $currency;
}

/** The prices of a dish as list of size and price. */
function uwp_kerbit_dish_prices( $post_id ) {
	$pricing = uwp_kerbit_meta( 'pricing', $post_id );
	if ( 'ask' === $pricing ) {
		return array( array( '', __( 'On request', 'kerbit-dev' ) ) );
	}

	$prices = array( array( '', uwp_kerbit_price( uwp_kerbit_meta( 'price', $post_id ) ) ) );
	if ( 'two' === $pricing ) {
		$prices[0][0] = (string) uwp_kerbit_meta( 'price_label', $post_id );
		$prices[]     = array( (string) uwp_kerbit_meta( 'price_2_label', $post_id ), uwp_kerbit_price( uwp_kerbit_meta( 'price_2', $post_id ) ) );
	}

	return array_values( array_filter( $prices, static fn( $price ) => '' !== $price[1] ) );
}

/** The prices of a dish in one line of text. */
function uwp_kerbit_dish_price_text( $post_id ) {
	return implode( ', ', array_map( static fn( $price ) => trim( implode( ' ', $price ) ), uwp_kerbit_dish_prices( $post_id ) ) );
}

function uwp_kerbit_dish_prices_html( $post_id ) {
	$html = '';
	foreach ( uwp_kerbit_dish_prices( $post_id ) as list( $size, $price ) ) {
		$html .= '<p class="uwp-dish__price uwp-text uwp-text--large">' . uwp_kerbit_element( 'span', $size, 'uwp-dish__size uwp-text uwp-text--small uwp-text--quiet' ) . ' ' . esc_html( $price ) . '</p>';
	}

	return uwp_kerbit_box( $html, 'uwp-dish__prices' );
}

/** Diet and allergens of a dish in one line of text. */
function uwp_kerbit_dish_notes( $post_id ) {
	$stored    = array_filter( (array) uwp_kerbit_meta( 'allergens', $post_id ), 'is_string' );
	$allergens = array_intersect_key( uwp_kerbit_allergens(), array_flip( $stored ) );
	$notes     = array( uwp_kerbit_diets()[ (string) uwp_kerbit_meta( 'diet', $post_id ) ] ?? '' );
	if ( $allergens ) {
		/* translators: %s: list of allergens. */
		$notes[] = sprintf( __( 'Contains %s', 'kerbit-dev' ), implode( ', ', $allergens ) );
	}

	return implode( '. ', array_filter( $notes ) );
}

/** The words Sold out and when the dish is back, empty while there is some left. */
function uwp_kerbit_dish_sold_out( $post_id ) {
	if ( ! uwp_kerbit_meta( 'sold_out', $post_id ) ) {
		return '';
	}

	return implode( '. ', array_filter( array( __( 'Sold out', 'kerbit-dev' ), (string) uwp_kerbit_meta( 'sold_out_note', $post_id ) ) ) );
}

/** The classes of a dish. One that is sold out is struck through. */
function uwp_kerbit_dish_class( $post_id ) {
	return 'uwp-dish' . ( '' === uwp_kerbit_dish_sold_out( $post_id ) || post_password_required( $post_id ) ? '' : ' uwp-dish--sold-out' );
}

/** Price, description and notes of a dish. Nothing for a dish with a password. */
function uwp_kerbit_dish_details( $post_id ) {
	if ( post_password_required( $post_id ) ) {
		return '';
	}

	return uwp_kerbit_dish_prices_html( $post_id )
		. uwp_kerbit_element( 'p', (string) uwp_kerbit_meta( 'description', $post_id ), 'uwp-dish__description' )
		. uwp_kerbit_element( 'p', uwp_kerbit_dish_sold_out( $post_id ), 'uwp-dish__sold-out uwp-text uwp-text--strong uwp-text--accent' )
		. uwp_kerbit_element( 'p', uwp_kerbit_dish_notes( $post_id ), 'uwp-dish__notes uwp-text uwp-text--small uwp-text--quiet' );
}

/**
 * The menu as list of courses with their dishes, without the empty courses.
 * Dishes without a course come last, unless certain courses were asked for. Those bring the courses below them.
 */
function uwp_kerbit_menu( array $slugs, $diet, $limit ) {
	$terms = array();
	foreach ( uwp_kerbit_courses( $slugs ) as $term ) {
		$below  = $slugs ? get_terms( array( 'taxonomy' => 'uwp_course', 'child_of' => $term->term_id, 'orderby' => 'term_id' ) ) : array();
		$terms += array_column( array( $term, ...$below ), null, 'term_id' );
	}
	if ( array() === $slugs ) {
		$terms[] = (object) array( 'term_id' => 0, 'slug' => '', 'name' => '', 'description' => '' );
	}

	$menu = array();
	foreach ( $terms as $term ) {
		$dishes = uwp_kerbit_course_dishes( $term->term_id );
		$dishes = '' === $diet ? $dishes : uwp_kerbit_filter_diet( $dishes, $diet );
		$dishes = $limit > 0 ? array_slice( $dishes, 0, $limit ) : $dishes;
		if ( $dishes ) {
			$menu[] = array(
				'slug'        => $term->slug,
				'name'        => uwp_kerbit_plain( $term->name ),
				'description' => $term->description,
				'dishes'      => $dishes,
			);
		}
	}

	return $menu;
}

/** Text that WordPress stores with entities, as plain text. */
function uwp_kerbit_plain( $text ) {
	return html_entity_decode( $text, ENT_QUOTES, 'UTF-8' );
}

/** Whether the page of a dish has something to read. Nothing links to one without a text. */
function uwp_kerbit_has_text( $dish ) {
	return '' !== trim( $dish->post_content );
}

/** The name of a dish as heading. It links to the page of the dish when there is something to read there, else to the other address. */
function uwp_kerbit_dish_name( $dish, $level, $otherwise = '' ) {
	$name = esc_html( uwp_kerbit_plain( get_the_title( $dish ) ) );
	$url  = uwp_kerbit_has_text( $dish ) ? get_permalink( $dish ) : $otherwise;
	if ( '' !== $url ) {
		$name = sprintf( '<a class="uwp-dish__link uwp-tile__link uwp-link uwp-link--quiet" href="%1$s">%2$s</a>', esc_url( $url ), $name );
	}

	return sprintf( '<h%1$d class="uwp-dish__name uwp-title uwp-title--card">%2$s</h%1$d>', $level, $name );
}

/** Links that filter the menu. Without JavaScript they load the page again. */
function uwp_kerbit_diet_filter( $current ) {
	$items = '';
	foreach ( array( '' => __( 'All dishes', 'kerbit-dev' ) ) + uwp_kerbit_diets() as $diet => $label ) {
		$items .= sprintf(
			'<li><a class="uwp-link uwp-link--quiet uwp-link--tall" href="%1$s" data-wp-on--click="actions.filter"%2$s>%3$s</a></li>',
			esc_url( '' === $diet ? remove_query_arg( 'diet' ) : add_query_arg( 'diet', $diet ) ),
			$diet === $current ? ' aria-current="true"' : '',
			esc_html( $label )
		);
	}

	return sprintf(
		'<nav aria-label="%1$s"><ul class="wp-block-uwp-kerbit-menu__filter uwp-list" role="list">%2$s</ul></nav>',
		esc_attr__( 'Filter the menu', 'kerbit-dev' ),
		$items
	);
}
