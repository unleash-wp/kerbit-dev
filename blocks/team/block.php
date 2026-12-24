<?php
/**
 * Block: Team.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'         => 'uwp-kerbit/team',
	'api_version'  => 3,
	'version'      => '1.0.0',
	'title'        => __( 'Team', 'kerbit-dev' ),
	'description'  => __( 'A photo beside a heading, and below it up to four people with photo, name, job and one sentence.', 'kerbit-dev' ),
	'category'     => 'unleashwp',
	'icon'         => 'groups',
	'supports'     => array( 'align' => array( 'full' ), 'anchor' => true ),
	'edit_mode'    => 'panel',
	'easy_fields'  => uwp_kerbit_content_fields()
	+ uwp_kerbit_picture_fields()
	+ array(
		'link_tab' => array( 'type' => 'tab', 'label' => __( 'Link', 'kerbit-dev' ) ),
		'link'     => uwp_kerbit_link_field(),
	)
	+ uwp_kerbit_people_fields(),
	'example'      => array(
		'attributes' => array(
			'heading' => __( 'The people who cook for you', 'kerbit-dev' ),
			'name_1'  => 'Robin Hale',
			'role_1'  => __( 'Head chef', 'kerbit-dev' ),
			'line_1'  => __( 'Lights the fire every morning and stays until the last plate.', 'kerbit-dev' ),
		),
	),
	'style'        => array( 'uwp-title', 'uwp-text', 'uwp-section', 'uwp-words', 'uwp-list', 'uwp-media', 'uwp-button', 'file:./style.css' ),
	'editor_style' => 'uwp-kerbit-editor',
);
