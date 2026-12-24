<?php
/**
 * Block: Call to action.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'         => 'uwp-kerbit/cta',
	'api_version'  => 3,
	'version'      => '1.0.0',
	'title'        => __( 'Call to action', 'kerbit-dev' ),
	'description'  => __( 'Closes a page with one clear next step.', 'kerbit-dev' ),
	'category'     => 'unleashwp',
	'icon'         => 'megaphone',
	'supports'     => array( 'align' => array( 'full' ), 'anchor' => true ),
	'edit_mode'    => 'panel',
	'easy_fields'  => uwp_kerbit_content_fields()
	+ uwp_kerbit_picture_fields()
	+ uwp_kerbit_action_fields(),
	'example'      => array(
		'attributes' => array(
			'heading' => __( 'Reserve your table', 'kerbit-dev' ),
		),
	),
	'style'        => array( 'uwp-title', 'uwp-text', 'uwp-section', 'uwp-words', 'uwp-media', 'uwp-ground', 'uwp-button', 'file:./style.css' ),
	'editor_style' => 'uwp-kerbit-editor',
);
