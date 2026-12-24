<?php
/**
 * Block: Quick bar.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'         => 'uwp-kerbit/quick-bar',
	'api_version'  => 3,
	'version'      => '1.0.0',
	'title'        => __( 'Quick bar', 'kerbit-dev' ),
	'description'  => __( 'Phone, map and reservation at the lower edge of a phone. Larger screens do not show it.', 'kerbit-dev' ),
	'category'     => 'unleashwp',
	'icon'         => 'smartphone',
	'edit_mode'    => 'sidebar',
	'easy_fields'  => array(
		'call'    => array(
			'type'    => 'string',
			'label'   => __( 'Text for the phone', 'kerbit-dev' ),
			'help'    => __( 'The number, the map and the reservation come from Venue details.', 'kerbit-dev' ),
			'default' => __( 'Call', 'kerbit-dev' ),
		),
		'find_us' => array(
			'type'    => 'string',
			'label'   => __( 'Text for the map', 'kerbit-dev' ),
			'default' => __( 'Find us', 'kerbit-dev' ),
		),
	),
	'example'      => array(),
	'style'        => array( 'uwp-text', 'uwp-list', 'uwp-line', 'uwp-ground', 'file:./style.css' ),
	'editor_style' => array( 'file:./editor.css', 'uwp-kerbit-editor' ),
);
