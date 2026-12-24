<?php
/**
 * The dish post type and its courses. They stay registered without Easy Fields.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

function uwp_kerbit_register_content() {
	register_post_type(
		'uwp_dish',
		array(
			'labels'       => array(
				'name'          => __( 'Dishes', 'kerbit-dev' ),
				'singular_name' => __( 'Dish', 'kerbit-dev' ),
				'add_new_item'  => __( 'Add dish', 'kerbit-dev' ),
				'edit_item'     => __( 'Edit dish', 'kerbit-dev' ),
				'all_items'     => __( 'All dishes', 'kerbit-dev' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-food',
			'has_archive'  => 'dishes',
			'rewrite'      => array( 'slug' => 'dish' ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'custom-fields', 'page-attributes' ),
		)
	);

	register_taxonomy(
		'uwp_course',
		'uwp_dish',
		array(
			'labels'            => array(
				'name'          => __( 'Courses', 'kerbit-dev' ),
				'singular_name' => __( 'Course', 'kerbit-dev' ),
				'add_new_item'  => __( 'Add course', 'kerbit-dev' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'course' ),
		)
	);
}
// Before the blocks at 10, their Courses field offers the terms.
add_action( 'init', 'uwp_kerbit_register_content', 5 );

/** The addresses of dishes and courses work right after the switch. WordPress builds the rules on the next request. */
function uwp_kerbit_reset_rewrite_rules() {
	delete_option( 'rewrite_rules' );
}
add_action( 'after_switch_theme', 'uwp_kerbit_reset_rewrite_rules' );
