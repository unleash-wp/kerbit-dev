<?php
/**
 * Block: Quote.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'         => 'uwp-kerbit/quote',
	'api_version'  => 3,
	'version'      => '1.0.0',
	'title'        => __( 'Quote', 'kerbit-dev' ),
	'description'  => __( 'One sentence from a guest or from you.', 'kerbit-dev' ),
	'category'     => 'unleashwp',
	'icon'         => 'format-quote',
	'supports'     => array( 'align' => array( 'full' ), 'anchor' => true ),
	'edit_mode'    => 'sidebar',
	'easy_fields'  => array(
		'quote'  => array( 'type' => 'textarea', 'label' => __( 'Quote', 'kerbit-dev' ), 'rows' => 3 ),
		'author' => array( 'type' => 'string', 'label' => __( 'Who said it', 'kerbit-dev' ) ),
	)
	+ array_diff_key( uwp_kerbit_picture_fields(), array( 'picture_tab' => 0 ) ),
	'example'      => array(
		'attributes' => array(
			'quote' => __( 'We came for one glass and stayed for dinner.', 'kerbit-dev' ),
		),
	),
	'style'        => array( 'uwp-title', 'uwp-text', 'uwp-section', 'uwp-media', 'uwp-veil', 'uwp-ground', 'file:./style.css' ),
	'editor_style' => 'uwp-kerbit-editor',
);
