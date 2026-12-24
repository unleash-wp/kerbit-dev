<?php
/**
 * Block: Contact details.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'         => 'uwp-kerbit/contact',
	'api_version'  => 3,
	'version'      => '1.0.0',
	'title'        => __( 'Contact details', 'kerbit-dev' ),
	'description'  => __( 'Address, phone, email and map from Venue details.', 'kerbit-dev' ),
	'category'     => 'unleashwp',
	'icon'         => 'location',
	'edit_mode'    => 'sidebar',
	'easy_fields'  => array(
		'show' => array(
			'type'    => 'radio',
			'label'   => __( 'Show', 'kerbit-dev' ),
			'choices' => array(
				'all'     => __( 'Everything', 'kerbit-dev' ),
				'place'   => __( 'Address and map', 'kerbit-dev' ),
				'contact' => __( 'Phone and email', 'kerbit-dev' ),
			),
			'default' => 'all',
		),
	),
	'example'      => array(),
	'style'        => array( 'uwp-list', 'uwp-link', 'file:./style.css' ),
	'editor_style' => 'uwp-kerbit-editor',
);
