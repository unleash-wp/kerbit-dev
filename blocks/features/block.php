<?php
/**
 * Block: Features with icons.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'         => 'uwp-kerbit/features',
	'api_version'  => 3,
	'version'      => '1.0.0',
	'title'        => __( 'Features with icons', 'kerbit-dev' ),
	'description'  => __( 'A photo beside a heading and up to six entries, each with an icon that draws itself.', 'kerbit-dev' ),
	'category'     => 'unleashwp',
	'icon'         => 'awards',
	'supports'     => array( 'align' => array( 'full' ), 'anchor' => true ),
	'edit_mode'    => 'panel',
	'easy_fields'  => uwp_kerbit_content_fields()
	+ uwp_kerbit_picture_fields()
	+ array(
		'edge' => array(
			'type'  => 'boolean',
			'label' => __( 'The picture reaches the edge of the screen', 'kerbit-dev' ),
		),
	)
	+ uwp_kerbit_entry_fields(),
	'example'      => array(
		'attributes' => array(
			'heading' => __( 'What we take our time for', 'kerbit-dev' ),
			'icon_1'  => 'uwp-kerbit/oak-fire',
			'title_1' => __( 'Oak fire', 'kerbit-dev' ),
			'text_1'  => __( 'We light it hours before the first guest, so the embers are ready when you sit down.', 'kerbit-dev' ),
		),
	),
	'style'        => array( 'uwp-title', 'uwp-text', 'uwp-section', 'uwp-words', 'uwp-list', 'uwp-media', 'file:./style.css' ),
	'editor_style' => 'uwp-kerbit-editor',
);
