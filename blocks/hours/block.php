<?php
/**
 * Block: Opening hours.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'               => 'uwp-kerbit/hours',
	'api_version'        => 3,
	'version'            => '1.0.0',
	'title'              => __( 'Opening hours', 'kerbit-dev' ),
	'description'        => __( 'The week with today marked, day by day or with equal days together. You change the times under Venue details.', 'kerbit-dev' ),
	'category'           => 'unleashwp',
	'icon'               => 'clock',
	'supports'           => array( 'interactivity' => true, 'anchor' => true ),
	'edit_mode'          => 'sidebar',
	'easy_fields'        => array(
		'view'    => array(
			'type'    => 'radio',
			'label'   => __( 'Show', 'kerbit-dev' ),
			'choices' => array(
				'days'   => __( 'Each day', 'kerbit-dev' ),
				'groups' => __( 'Equal days together', 'kerbit-dev' ),
			),
			'default' => 'days',
		),
		'heading' => array( 'type' => 'string', 'label' => __( 'Heading', 'kerbit-dev' ) ),
		'text'    => array( 'type' => 'textarea', 'label' => __( 'Text', 'kerbit-dev' ), 'rows' => 3 ),
	),
	'example'            => array(
		'attributes' => array(
			'heading' => __( 'Opening hours', 'kerbit-dev' ),
		),
	),
	'style'              => array( 'uwp-title', 'uwp-text', 'uwp-line', 'file:./style.css' ),
	'editor_style'       => 'uwp-kerbit-editor',
	'view_script_module' => 'file:./view.js',
);
