<?php
/**
 * The list of dishes in the admin shows what matters in service.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

function uwp_kerbit_dish_columns( $columns ) {
	unset( $columns['date'] );

	return $columns + array(
		'price'        => __( 'Price', 'kerbit-dev' ),
		'availability' => __( 'Availability', 'kerbit-dev' ),
	);
}
add_filter( 'manage_uwp_dish_posts_columns', 'uwp_kerbit_dish_columns' );

function uwp_kerbit_dish_column( $column, $post_id ) {
	if ( 'price' === $column ) {
		echo esc_html( uwp_kerbit_dish_price_text( $post_id ) );
	}
	if ( 'availability' === $column ) {
		$sold_out = uwp_kerbit_dish_sold_out( $post_id );
		echo esc_html( '' === $sold_out ? __( 'Available', 'kerbit-dev' ) : $sold_out );
	}
}
add_action( 'manage_uwp_dish_posts_custom_column', 'uwp_kerbit_dish_column', 10, 2 );

/** The list starts in the order guests see. */
function uwp_kerbit_dish_list_order( $query ) {
	if ( is_admin() && $query->is_main_query() && 'uwp_dish' === $query->get( 'post_type' ) && ! $query->get( 'orderby' ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
	}
}
add_action( 'pre_get_posts', 'uwp_kerbit_dish_list_order' );
