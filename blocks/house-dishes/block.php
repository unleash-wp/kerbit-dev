<?php
/**
 * Block: House dishes.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'               => 'uwp-kerbit/house-dishes',
	'api_version'        => 3,
	'version'            => '1.0.0',
	'title'              => __( 'House dishes', 'kerbit-dev' ),
	'description'        => __( 'Large photos of dishes to slide through.', 'kerbit-dev' ),
	'category'           => 'unleashwp',
	'icon'               => 'images-alt2',
	'supports'           => array( 'align' => array( 'full' ), 'anchor' => true ),
	'edit_mode'          => 'panel',
	'easy_fields'        => uwp_kerbit_content_fields()
	+ array(
		'dishes_tab' => array( 'type' => 'tab', 'label' => __( 'Dishes', 'kerbit-dev' ) ),
		'source'     => array(
			'type'    => 'radio',
			'label'   => __( 'Which dishes', 'kerbit-dev' ),
			'help'    => __( 'A dish without a photo stays out.', 'kerbit-dev' ),
			'choices' => array(
				'house'  => __( 'Marked as house dish', 'kerbit-dev' ),
				'all'    => __( 'All dishes', 'kerbit-dev' ),
				'picked' => __( 'Chosen by hand', 'kerbit-dev' ),
			),
			'default' => 'house',
		),
		'picked'     => array(
			'type'       => 'checkbox',
			'label'      => __( 'Dishes to show', 'kerbit-dev' ),
			'choices'    => uwp_kerbit_dish_choices(),
			'layout'     => 'vertical',
			'conditions' => uwp_kerbit_when( 'source', 'picked' ),
		),
		'orderby'    => array(
			'type'    => 'select',
			'label'   => __( 'Sort by', 'kerbit-dev' ),
			'choices' => array(
				'place' => __( 'Place among the house dishes', 'kerbit-dev' ),
				'menu'  => __( 'Order of the menu', 'kerbit-dev' ),
				'title' => __( 'Name', 'kerbit-dev' ),
				'date'  => __( 'Date', 'kerbit-dev' ),
			),
			'default' => 'place',
		),
		'direction'  => array(
			'type'       => 'button_group',
			'label'      => __( 'Direction', 'kerbit-dev' ),
			'choices'    => array(
				'up'   => __( 'Ascending', 'kerbit-dev' ),
				'down' => __( 'Descending', 'kerbit-dev' ),
			),
			'default'    => 'up',
			'conditions' => uwp_kerbit_when( 'orderby', 'title', 'date' ),
		),
		'count'      => array(
			'type'       => 'integer',
			'label'      => __( 'Number of dishes', 'kerbit-dev' ),
			'minimum'    => 1,
			'maximum'    => 24,
			'default'    => 8,
			'conditions' => uwp_kerbit_when( 'source', 'house', 'all' ),
		),
	),
	'example'            => array(
		'attributes' => array(
			'heading' => __( 'Dishes of the house', 'kerbit-dev' ),
		),
	),
	'style'              => array( 'uwp-title', 'uwp-text', 'uwp-section', 'uwp-list', 'uwp-media', 'uwp-tile', 'uwp-link', 'uwp-round', 'uwp-dish', 'file:./style.css' ),
	'editor_style'       => 'uwp-kerbit-editor',
	'view_script_module' => 'file:./view.js',
);
