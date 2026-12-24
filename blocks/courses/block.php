<?php
/**
 * Block: Courses.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'         => 'uwp-kerbit/courses',
	'api_version'  => 3,
	'version'      => '1.0.0',
	'title'        => __( 'Courses', 'kerbit-dev' ),
	'description'  => __( 'A large index of your courses. The picture is the photo of a dish.', 'kerbit-dev' ),
	'category'     => 'unleashwp',
	'icon'         => 'list-view',
	'supports'     => array( 'align' => array( 'full' ), 'anchor' => true ),
	'edit_mode'    => 'sidebar',
	'easy_fields'  => array(
		'heading' => array( 'type' => 'string', 'label' => __( 'Heading', 'kerbit-dev' ) ),
		'courses' => uwp_kerbit_courses_field(),
	),
	'example'      => array(
		'attributes' => array(
			'heading' => __( 'What we serve', 'kerbit-dev' ),
		),
	),
	'style'        => array( 'uwp-title', 'uwp-section', 'uwp-list', 'uwp-media', 'uwp-tile', 'uwp-line', 'file:./style.css' ),
	'editor_style' => 'uwp-kerbit-editor',
);
