<?php
/**
 * Block: Menu.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'               => 'uwp-kerbit/menu',
	'api_version'        => 3,
	'version'            => '1.0.0',
	'title'              => __( 'Menu', 'kerbit-dev' ),
	'description'        => __( 'Your dishes with prices and allergens, grouped by course.', 'kerbit-dev' ),
	'category'           => 'unleashwp',
	'icon'               => 'food',
	'supports'           => array( 'align' => array( 'full' ), 'anchor' => true, 'interactivity' => true ),
	'edit_mode'          => 'panel',
	'easy_fields'        => uwp_kerbit_content_fields()
	+ array(
		'courses' => uwp_kerbit_courses_field(),
		'limit'   => array(
			'type'    => 'integer',
			'label'   => __( 'Dishes per course', 'kerbit-dev' ),
			'help'    => __( '0 shows all of them.', 'kerbit-dev' ),
			'minimum' => 0,
			'maximum' => 12,
			'default' => 0,
		),
		'note'    => array(
			'type'  => 'textarea',
			'label' => __( 'Note below the menu', 'kerbit-dev' ),
			'rows'  => 2,
		),
	)
	+ uwp_kerbit_action_fields()
	+ array(
		'display_tab' => array( 'type' => 'tab', 'label' => __( 'Display', 'kerbit-dev' ) ),
		'background'  => array(
			'type'  => 'color',
			'label' => __( 'Background', 'kerbit-dev' ),
			'help'  => __( 'Without a color the menu stands on the page. The text follows the color.', 'kerbit-dev' ),
		),
		'show_photos' => array(
			'type'    => 'true_false',
			'label'   => __( 'Photos', 'kerbit-dev' ),
			'message' => __( 'Show one photo beside each course.', 'kerbit-dev' ),
			'default' => true,
		),
		'show_filter' => array(
			'type'    => 'true_false',
			'label'   => __( 'Filter', 'kerbit-dev' ),
			'message' => __( 'Guests can show only vegetarian or vegan dishes.', 'kerbit-dev' ),
		),
	),
	'example'            => array(
		'attributes' => array(
			'heading' => __( 'Our menu', 'kerbit-dev' ),
		),
	),
	'style'              => array( 'uwp-title', 'uwp-text', 'uwp-section', 'uwp-list', 'uwp-media', 'uwp-tile', 'uwp-line', 'uwp-link', 'uwp-dish', 'uwp-button', 'file:./style.css' ),
	'editor_style'       => 'uwp-kerbit-editor',
	'view_script_module' => 'file:./view.js',
);
