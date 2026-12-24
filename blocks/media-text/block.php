<?php
/**
 * Block: Picture and text.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'         => 'uwp-kerbit/media-text',
	'api_version'  => 3,
	'version'      => '1.0.0',
	'title'        => __( 'Picture and text', 'kerbit-dev' ),
	'description'  => __( 'Tells one part of your story beside a large picture.', 'kerbit-dev' ),
	'category'     => 'unleashwp',
	'icon'         => 'align-pull-left',
	'supports'     => array( 'align' => array( 'full' ), 'anchor' => true ),
	'edit_mode'    => 'panel',
	'easy_fields'  => uwp_kerbit_content_fields()
	+ uwp_kerbit_picture_fields()
	+ array(
		'image_2' => array(
			'type'         => 'image',
			'label'        => __( 'Second, smaller picture', 'kerbit-dev' ),
			'help'         => __( 'Stands in front of the first one.', 'kerbit-dev' ),
			'alt_required' => true,
			'conditions'   => uwp_kerbit_when( 'layout', 'inset' ),
		),
	)
	+ uwp_kerbit_action_fields()
	+ array(
		'display_tab' => array( 'type' => 'tab', 'label' => __( 'Display', 'kerbit-dev' ) ),
		'layout'      => array(
			'type'    => 'radio',
			'label'   => __( 'Picture', 'kerbit-dev' ),
			'choices' => array(
				'inset' => __( 'With space around', 'kerbit-dev' ),
				'bleed' => __( 'To the edge', 'kerbit-dev' ),
			),
			'default' => 'inset',
		),
		'side'        => array(
			'type'    => 'button_group',
			'label'   => __( 'Picture side', 'kerbit-dev' ),
			'choices' => array(
				'left'  => __( 'Left', 'kerbit-dev' ),
				'right' => __( 'Right', 'kerbit-dev' ),
			),
			'default' => 'left',
		),
	),
	'example'      => array(
		'attributes' => array(
			'heading' => __( 'Where we cook', 'kerbit-dev' ),
			'text'    => __( 'The kitchen is open to the room, so you see who prepares your dinner.', 'kerbit-dev' ),
		),
	),
	'style'        => array( 'uwp-title', 'uwp-text', 'uwp-section', 'uwp-words', 'uwp-media', 'uwp-ground', 'uwp-button', 'file:./style.css' ),
	'editor_style' => 'uwp-kerbit-editor',
);
