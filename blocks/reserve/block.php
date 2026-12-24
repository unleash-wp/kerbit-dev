<?php
/**
 * Block: Reservation button.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'         => 'uwp-kerbit/reserve',
	'api_version'  => 3,
	'version'      => '1.0.0',
	'title'        => __( 'Reservation button', 'kerbit-dev' ),
	'description'  => __( 'Calls, writes or opens your booking page, as you chose under Venue details.', 'kerbit-dev' ),
	'category'     => 'unleashwp',
	'icon'         => 'calendar-alt',
	'edit_mode'    => 'sidebar',
	'easy_fields'  => array(
		'look' => array(
			'type'    => 'button_group',
			'label'   => __( 'Look', 'kerbit-dev' ),
			'choices' => array(
				'solid'   => __( 'Filled', 'kerbit-dev' ),
				'outline' => __( 'Outline', 'kerbit-dev' ),
			),
			'default' => 'solid',
		),
		'size' => array(
			'type'    => 'button_group',
			'label'   => __( 'Size', 'kerbit-dev' ),
			'choices' => array(
				'normal' => __( 'Normal', 'kerbit-dev' ),
				'small'  => __( 'Small', 'kerbit-dev' ),
			),
			'default' => 'normal',
		),
	),
	'example'      => array(),
	'style'        => array( 'uwp-button', 'file:./style.css' ),
	'editor_style' => 'uwp-kerbit-editor',
);
