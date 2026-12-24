<?php
/**
 * Block: Visit us.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'         => 'uwp-kerbit/visit',
	'api_version'  => 3,
	'version'      => '1.0.0',
	'title'        => __( 'Visit us', 'kerbit-dev' ),
	'description'  => __( 'How to find you, with address and hours from Venue details.', 'kerbit-dev' ),
	'category'     => 'unleashwp',
	'icon'         => 'building',
	'supports'     => array( 'align' => array( 'full' ), 'anchor' => true ),
	'edit_mode'    => 'panel',
	'easy_fields'  => uwp_kerbit_content_fields()
	+ uwp_kerbit_picture_fields()
	+ uwp_kerbit_action_fields(),
	'example'      => array(
		'attributes' => array(
			'heading' => __( 'Find us', 'kerbit-dev' ),
		),
	),
	'style'        => array( 'uwp-title', 'uwp-text', 'uwp-section', 'uwp-media', 'uwp-ground', 'uwp-button', 'file:./style.css' ),
	'editor_style' => 'uwp-kerbit-editor',
);
