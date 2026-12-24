<?php
/**
 * Block: Credit.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'         => 'uwp-kerbit/credit',
	'api_version'  => 3,
	'version'      => '1.0.0',
	'title'        => __( 'Credit', 'kerbit-dev' ),
	'description'  => __( 'Says at the end of the page what the website is built with.', 'kerbit-dev' ),
	'category'     => 'unleashwp',
	'icon'         => 'heart',
	'edit_mode'    => 'sidebar',
	'easy_fields'  => array(
		'show'            => array(
			'type'    => 'true_false',
			'label'   => __( 'Credit', 'kerbit-dev' ),
			'message' => __( 'Show this line.', 'kerbit-dev' ),
			'default' => true,
		),
		'text'            => array(
			'type'       => 'string',
			'label'      => __( 'Text', 'kerbit-dev' ),
			'help'       => __( 'The words Easy Fields become a link.', 'kerbit-dev' ),
			'default'    => __( 'Built with Easy Fields and Claude', 'kerbit-dev' ),
			'conditions' => uwp_kerbit_when( 'show', '1' ),
		),
		'show_kreo_pulse' => array(
			'type'       => 'true_false',
			'label'      => __( 'Agency', 'kerbit-dev' ),
			'message'    => __( 'Name Kreo Pulse, the agency behind this website.', 'kerbit-dev' ),
			'default'    => false,
			'conditions' => uwp_kerbit_when( 'show', '1' ),
		),
	),
	'example'      => array(),
	'style'        => array( 'uwp-text', 'uwp-link', 'file:./style.css' ),
	'editor_style' => 'uwp-kerbit-editor',
);
