<?php
/**
 * Block: Dish details.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'         => 'uwp-kerbit/dish',
	'api_version'  => 3,
	'version'      => '1.0.0',
	'title'        => __( 'Dish details', 'kerbit-dev' ),
	'description'  => __( 'Price, description and allergens of the dish that is shown. For the template of a dish.', 'kerbit-dev' ),
	'category'     => 'unleashwp',
	'icon'         => 'carrot',
	'uses_context' => array( 'postId' ),
	'supports'     => array( 'autoRegister' => true ),
	'example'      => array(),
	'style'        => array( 'uwp-text', 'uwp-dish', 'file:./style.css' ),
	'editor_style' => 'uwp-kerbit-editor',
);
