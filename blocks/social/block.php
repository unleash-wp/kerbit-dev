<?php
/**
 * Block: Social links.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'         => 'uwp-kerbit/social',
	'api_version'  => 3,
	'version'      => '1.0.0',
	'title'        => __( 'Social links', 'kerbit-dev' ),
	'description'  => __( 'The profiles you filled in under Venue details.', 'kerbit-dev' ),
	'category'     => 'unleashwp',
	'icon'         => 'share',
	'supports'     => array( 'autoRegister' => true ),
	'example'      => array(),
	'style'        => array( 'uwp-list', 'uwp-round', 'file:./style.css' ),
	'editor_style' => 'uwp-kerbit-editor',
);
