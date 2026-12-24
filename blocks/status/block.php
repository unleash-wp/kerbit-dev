<?php
/**
 * Block: Opening status.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'               => 'uwp-kerbit/status',
	'api_version'        => 3,
	'version'            => '1.0.0',
	'title'              => __( 'Opening status', 'kerbit-dev' ),
	'description'        => __( 'Says whether you are open now and until when. The times come from Venue details.', 'kerbit-dev' ),
	'category'           => 'unleashwp',
	'icon'               => 'marker',
	'supports'           => array( 'interactivity' => true, 'autoRegister' => true ),
	'example'            => array(),
	'style'              => array( 'uwp-text', 'file:./style.css' ),
	'editor_style'       => 'uwp-kerbit-editor',
	'view_script_module' => 'file:./view.js',
);
