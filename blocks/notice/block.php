<?php
/**
 * Block: Notice.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'               => 'uwp-kerbit/notice',
	'api_version'        => 3,
	'version'            => '1.0.0',
	'title'              => __( 'Notice', 'kerbit-dev' ),
	'description'        => __( 'A line for holidays or a private party. You switch it on under Venue details.', 'kerbit-dev' ),
	'category'           => 'unleashwp',
	'icon'               => 'info-outline',
	'supports'           => array( 'interactivity' => true, 'autoRegister' => true ),
	'example'            => array(),
	'style'              => array( 'uwp-text', 'uwp-ground', 'file:./style.css' ),
	'editor_style'       => 'uwp-kerbit-editor',
	'view_script_module' => 'file:./view.js',
);
