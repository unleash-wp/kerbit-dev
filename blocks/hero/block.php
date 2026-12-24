<?php
/**
 * Block: Hero.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'         => 'uwp-kerbit/hero',
	'api_version'  => 3,
	'version'      => '1.0.0',
	'title'        => __( 'Hero', 'kerbit-dev' ),
	'description'  => __( 'Opens a page with its main heading, a large picture and a button.', 'kerbit-dev' ),
	'category'     => 'unleashwp',
	'icon'         => 'cover-image',
	'supports'     => array( 'align' => array( 'full' ), 'anchor' => true, 'multiple' => false ),
	'edit_mode'    => 'panel',
	'easy_fields'  => uwp_kerbit_content_fields()
	+ uwp_kerbit_picture_fields()
	+ uwp_kerbit_action_fields()
	+ array(
		'second_link' => array(
			'type'       => 'link',
			'label'      => __( 'Second link', 'kerbit-dev' ),
			'with_title' => true,
			'conditions' => uwp_kerbit_when( 'action', 'reserve', 'link' ),
		),
		'display_tab' => array( 'type' => 'tab', 'label' => __( 'Display', 'kerbit-dev' ) ),
		'height'      => array(
			'type'    => 'button_group',
			'label'   => __( 'Height', 'kerbit-dev' ),
			'choices' => array(
				'screen' => __( 'Tall', 'kerbit-dev' ),
				'short'  => __( 'Shorter', 'kerbit-dev' ),
			),
			'default' => 'screen',
		),
		'show_status' => array(
			'type'    => 'true_false',
			'label'   => __( 'Opening status', 'kerbit-dev' ),
			'message' => __( 'Say whether you are open now.', 'kerbit-dev' ),
		),
	),
	'example'      => array(
		'attributes' => array(
			'heading' => __( 'A table is waiting for you', 'kerbit-dev' ),
		),
	),
	'style'        => array( 'uwp-title', 'uwp-section', 'uwp-words', 'uwp-media', 'uwp-veil', 'uwp-ground', 'uwp-button', 'file:./style.css' ),
	'editor_style' => 'uwp-kerbit-editor',
);
