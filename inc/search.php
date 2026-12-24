<?php
/**
 * What the search finds and what each result says.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

/** Pages from the menu "Legal", such as an imprint or the credits. They stand in every footer, so no result leads there. */
function uwp_kerbit_legal_pages() {
	$menu  = uwp_kerbit_menu_id( 'uwp_kerbit_legal_menu' );
	$links = $menu ? array_column( parse_blocks( get_post( $menu )->post_content ), 'attrs' ) : array();

	return array_column( wp_list_filter( $links, array( 'kind' => 'post-type' ) ), 'id' );
}

function uwp_kerbit_search_without_legal( $query ) {
	if ( $query->is_main_query() && $query->is_search() && ! is_admin() ) {
		$query->set( 'post__not_in', array_merge( (array) $query->get( 'post__not_in' ), uwp_kerbit_legal_pages() ) );
	}
}
add_action( 'pre_get_posts', 'uwp_kerbit_search_without_legal' );

/** The day a page or a dish was made tells a visitor nothing. */
function uwp_kerbit_date_of_posts( $html, $parsed, $block ) {
	return 'post' === get_post_type( $block->context['postId'] ?? 0 ) ? $html : '';
}
add_filter( 'render_block_core/post-date', 'uwp_kerbit_date_of_posts', 10, 3 );

/** A dish introduces itself with the line from the menu. */
function uwp_kerbit_dish_excerpt( $excerpt, $post ) {
	return '' === $excerpt && 'uwp_dish' === $post->post_type ? (string) uwp_kerbit_meta( 'description', $post->ID ) : $excerpt;
}
add_filter( 'get_the_excerpt', 'uwp_kerbit_dish_excerpt', 5, 2 );
