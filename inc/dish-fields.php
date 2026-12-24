<?php
/**
 * The fields of a dish.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

/** The fourteen allergens EU law asks a menu to name. */
function uwp_kerbit_allergens() {
	return array(
		'gluten'    => __( 'Gluten', 'kerbit-dev' ),
		'shellfish' => __( 'Crustaceans', 'kerbit-dev' ),
		'egg'       => __( 'Egg', 'kerbit-dev' ),
		'fish'      => __( 'Fish', 'kerbit-dev' ),
		'peanut'    => __( 'Peanuts', 'kerbit-dev' ),
		'soy'       => __( 'Soy', 'kerbit-dev' ),
		'milk'      => __( 'Milk', 'kerbit-dev' ),
		'nuts'      => __( 'Tree nuts', 'kerbit-dev' ),
		'celery'    => __( 'Celery', 'kerbit-dev' ),
		'mustard'   => __( 'Mustard', 'kerbit-dev' ),
		'sesame'    => __( 'Sesame', 'kerbit-dev' ),
		'sulphites' => __( 'Sulphites', 'kerbit-dev' ),
		'lupin'     => __( 'Lupin', 'kerbit-dev' ),
		'molluscs'  => __( 'Molluscs', 'kerbit-dev' ),
	);
}

function uwp_kerbit_diets() {
	return array(
		'vegetarian' => __( 'Vegetarian', 'kerbit-dev' ),
		'vegan'      => __( 'Vegan', 'kerbit-dev' ),
	);
}

function uwp_kerbit_dish_fields() {
	return array(
		'pricing'       => array(
			'type'    => 'radio',
			'label'   => __( 'Pricing', 'kerbit-dev' ),
			'choices' => array(
				'one' => __( 'One price', 'kerbit-dev' ),
				'two' => __( 'Two sizes', 'kerbit-dev' ),
				'ask' => __( 'On request', 'kerbit-dev' ),
			),
			'default' => 'one',
		),
		'price_label'   => array(
			'type'       => 'string',
			'label'      => __( 'First size', 'kerbit-dev' ),
			'help'       => __( 'For example Glass.', 'kerbit-dev' ),
			'conditions' => uwp_kerbit_when( 'pricing', 'two' ),
		),
		'price'         => array(
			'type'       => 'number',
			'label'      => __( 'Price', 'kerbit-dev' ),
			'help'       => __( 'Only the number. The currency comes from Venue details.', 'kerbit-dev' ),
			'conditions' => uwp_kerbit_when( 'pricing', 'one', 'two' ),
		),
		'price_2_label' => array(
			'type'       => 'string',
			'label'      => __( 'Second size', 'kerbit-dev' ),
			'help'       => __( 'For example Bottle.', 'kerbit-dev' ),
			'conditions' => uwp_kerbit_when( 'pricing', 'two' ),
		),
		'price_2'       => array(
			'type'       => 'number',
			'label'      => __( 'Second price', 'kerbit-dev' ),
			'conditions' => uwp_kerbit_when( 'pricing', 'two' ),
		),
		'description'   => array(
			'type'  => 'textarea',
			'label' => __( 'Description', 'kerbit-dev' ),
			'help'  => __( 'One line for the menu. The text above is for the page of the dish.', 'kerbit-dev' ),
			'rows'  => 2,
		),
		'sold_out'      => array(
			'type'    => 'true_false',
			'label'   => __( 'Sold out', 'kerbit-dev' ),
			'message' => __( 'Sold out. The dish stays on the menu and says so.', 'kerbit-dev' ),
		),
		'sold_out_note' => array(
			'type'       => 'string',
			'label'      => __( 'When it is back', 'kerbit-dev' ),
			'help'       => __( 'For example Back on Thursday.', 'kerbit-dev' ),
			'conditions' => uwp_kerbit_when( 'sold_out', '1' ),
		),
		'signature'     => array(
			'type'    => 'true_false',
			'label'   => __( 'House dish', 'kerbit-dev' ),
			'message' => __( 'House dish. The block House dishes shows it, if it has a photo.', 'kerbit-dev' ),
		),
		'place'         => array(
			'type'       => 'integer',
			'label'      => __( 'Place among the house dishes', 'kerbit-dev' ),
			'help'       => __( '1 comes first. Without a number it follows after the others.', 'kerbit-dev' ),
			'minimum'    => 1,
			'conditions' => uwp_kerbit_when( 'signature', '1' ),
		),
		'guests'        => array(
			'type'  => 'accordion',
			'label' => __( 'Diet and allergens', 'kerbit-dev' ),
		),
		'diet'          => array(
			'type'    => 'radio',
			'label'   => __( 'Diet', 'kerbit-dev' ),
			'help'    => __( 'Guests can filter the menu by it.', 'kerbit-dev' ),
			'choices' => array( 'any' => __( 'No label', 'kerbit-dev' ) ) + uwp_kerbit_diets(),
			'default' => 'any',
		),
		'allergens'     => array(
			'type'    => 'checkbox',
			'label'   => __( 'Allergens', 'kerbit-dev' ),
			'choices' => uwp_kerbit_allergens(),
			'layout'  => 'vertical',
		),
	);
}

function uwp_kerbit_register_dish_fields() {
	if ( ! defined( 'EASY_FIELDS_VERSION' ) ) {
		return;
	}

	easy_fields_register_group(
		'uwp_dish',
		uwp_kerbit_dish_fields(),
		array(
			'title'    => __( 'On the menu', 'kerbit-dev' ),
			'position' => 'sidebar',
			'style'    => 'panel',
		)
	);
}
add_action( 'init', 'uwp_kerbit_register_dish_fields' );
