<?php
/**
 * Field groups that several blocks share.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

/** Shows a field only while another field has one of these values. */
function uwp_kerbit_when( $field, ...$values ) {
	return array_map(
		static fn( $value ) => array(
			array(
				'field'    => $field,
				'operator' => '==',
				'value'    => $value,
			),
		),
		$values
	);
}

function uwp_kerbit_tab( $label ) {
	return array(
		'type'  => 'tab',
		'label' => $label,
	);
}

/** Tab Content: what most sections begin with. */
function uwp_kerbit_content_fields() {
	return array(
		'content_tab' => uwp_kerbit_tab( __( 'Content', 'kerbit-dev' ) ),
		'heading'     => array( 'type' => 'string', 'label' => __( 'Heading', 'kerbit-dev' ) ),
		'text'        => array( 'type' => 'textarea', 'label' => __( 'Text', 'kerbit-dev' ), 'rows' => 3 ),
	);
}

/** Tab Picture: the picture and which part of it stays visible when it is cut. */
function uwp_kerbit_picture_fields() {
	return array(
		'picture_tab' => uwp_kerbit_tab( __( 'Picture', 'kerbit-dev' ) ),
		'image'       => array(
			'type'         => 'image',
			'label'        => __( 'Picture', 'kerbit-dev' ),
			'help'         => __( 'At least 2000 pixels wide. The section also works without a picture.', 'kerbit-dev' ),
			'alt_required' => true,
		),
		'focus'       => array(
			'type'       => 'button_group',
			'label'      => __( 'Keep in view', 'kerbit-dev' ),
			'help'       => __( 'Small screens cut the picture. Choose the part that has to stay.', 'kerbit-dev' ),
			'choices'    => array(
				'left'   => __( 'Left', 'kerbit-dev' ),
				'center' => __( 'Center', 'kerbit-dev' ),
				'right'  => __( 'Right', 'kerbit-dev' ),
			),
			'default'    => 'center',
			'conditions' => array(
				array(
					array(
						'field'    => 'image',
						'operator' => '!=empty',
					),
				),
			),
		),
	);
}

/** Tab Link: where the button of the section leads. */
function uwp_kerbit_action_fields() {
	return array(
		'link_tab' => uwp_kerbit_tab( __( 'Link', 'kerbit-dev' ) ),
		'action'   => array(
			'type'    => 'radio',
			'label'   => __( 'Button', 'kerbit-dev' ),
			'help'    => __( 'The reservation button follows Venue details, so you change it in one place.', 'kerbit-dev' ),
			'choices' => array(
				'none'    => __( 'None', 'kerbit-dev' ),
				'reserve' => __( 'Reservation', 'kerbit-dev' ),
				'link'    => __( 'My own link', 'kerbit-dev' ),
			),
			'default' => 'none',
		),
		'link'     => uwp_kerbit_link_field() + array( 'conditions' => uwp_kerbit_when( 'action', 'link' ) ),
	);
}

/** Field for one link: address, words and whether it opens in a new tab. */
function uwp_kerbit_link_field() {
	return array(
		'type'       => 'link',
		'label'      => __( 'Link', 'kerbit-dev' ),
		'help'       => __( 'The link text is the text of the button.', 'kerbit-dev' ),
		'with_title' => true,
	);
}

/** Whether Easy SVG Pro offers its icon picker for fields. */
function uwp_kerbit_has_icon_picker() {
	$types = apply_filters( 'unleashwp_fields_types', array() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- The list of field types of Easy Fields.

	return ! empty( $types['icon']['active'] );
}

/** Says that the icon picker belongs to a paid plugin. It stands at the field and in the sidebar of the block. */
function uwp_kerbit_icon_hint() {
	return uwp_kerbit_has_icon_picker()
		? __( 'This icon picker is part of Easy SVG Pro, a paid plugin.', 'kerbit-dev' )
		: __( 'Easy SVG Pro, a paid plugin, replaces this list with an icon picker.', 'kerbit-dev' );
}

/** Field to pick an icon of the theme. With Easy SVG Pro it is the icon picker, without it a list. Both store the same name, so the choice stays when the plugin goes. */
function uwp_kerbit_icon_field() {
	$field = array( 'label' => __( 'Icon', 'kerbit-dev' ), 'help' => uwp_kerbit_icon_hint(), 'default' => 'uwp-kerbit/oak-fire' );
	if ( uwp_kerbit_has_icon_picker() ) {
		return $field + array( 'type' => 'icon', 'collections' => array( 'uwp-kerbit' ) );
	}

	return $field + array( 'type' => 'select', 'choices' => uwp_kerbit_icon_choices() );
}

/** Entries of the block Features. Easy Fields has a repeater only in Pro, so their number is fixed. */
const UWP_KERBIT_ENTRIES = 6;

function uwp_kerbit_entry_fields() {
	$fields = array();
	for ( $number = 1; $number <= UWP_KERBIT_ENTRIES; $number++ ) {
		$fields += array(
			/* translators: %d: number of the entry */
			"entry_$number" => uwp_kerbit_tab( sprintf( __( 'Entry %d', 'kerbit-dev' ), $number ) ),
			"icon_$number"  => uwp_kerbit_icon_field(),
			"title_$number" => array( 'type' => 'string', 'label' => __( 'Title', 'kerbit-dev' ) ),
			"text_$number"  => array( 'type' => 'textarea', 'label' => __( 'Sentence', 'kerbit-dev' ), 'rows' => 2 ),
		);
	}

	return $fields;
}

/** People of the block Team, a fixed number for the same reason. */
const UWP_KERBIT_PEOPLE = 4;

function uwp_kerbit_people_fields() {
	$fields = array();
	for ( $number = 1; $number <= UWP_KERBIT_PEOPLE; $number++ ) {
		$fields += array(
			/* translators: %d: number of the person */
			"person_$number" => uwp_kerbit_tab( sprintf( __( 'Person %d', 'kerbit-dev' ), $number ) ),
			"photo_$number"  => array( 'type' => 'image', 'label' => __( 'Photo', 'kerbit-dev' ), 'help' => __( 'Upright, with the face in the upper half.', 'kerbit-dev' ), 'alt_required' => true ),
			"name_$number"   => array( 'type' => 'string', 'label' => __( 'Name', 'kerbit-dev' ), 'help' => __( 'Without a name the person is not shown.', 'kerbit-dev' ) ),
			"role_$number"   => array( 'type' => 'string', 'label' => __( 'Job', 'kerbit-dev' ) ),
			"line_$number"   => array( 'type' => 'textarea', 'label' => __( 'Sentence', 'kerbit-dev' ), 'rows' => 2 ),
		);
	}

	return $fields;
}

/** Entries of the block Questions and answers, a fixed number for the same reason. */
const UWP_KERBIT_QUESTIONS = 8;

function uwp_kerbit_question_fields() {
	$fields = array();
	for ( $number = 1; $number <= UWP_KERBIT_QUESTIONS; $number++ ) {
		$fields += array(
			/* translators: %d: number of the question */
			"entry_$number"    => uwp_kerbit_tab( sprintf( __( 'Question %d', 'kerbit-dev' ), $number ) ),
			"question_$number" => array( 'type' => 'string', 'label' => __( 'Question', 'kerbit-dev' ), 'help' => __( 'Only a question with an answer is shown.', 'kerbit-dev' ) ),
			"answer_$number"   => array( 'type' => 'textarea', 'label' => __( 'Answer', 'kerbit-dev' ), 'rows' => 4 ),
		);
	}

	return $fields;
}

/** Field to pick courses. The order in which they are picked is the order on the page. */
function uwp_kerbit_courses_field() {
	// For visitors one word stands in for the courses, see uwp_kerbit_needs_choices().
	$terms = uwp_kerbit_needs_choices() ? get_terms( array( 'taxonomy' => 'uwp_course', 'hide_empty' => false ) ) : array( (object) array( 'slug' => 'none', 'name' => '' ) );

	if ( ! $terms || is_wp_error( $terms ) ) {
		return array(
			'type'    => 'message',
			'message' => __( 'Add courses under Dishes first. Then you can choose here which of them to show.', 'kerbit-dev' ),
		);
	}

	return array(
		'type'     => 'select',
		'multiple' => true,
		'label'    => __( 'Courses', 'kerbit-dev' ),
		'help'     => __( 'Type a course to add it. The page keeps your order. Leave empty to show all.', 'kerbit-dev' ),
		'choices'  => wp_list_pluck( $terms, 'name', 'slug' ),
	);
}
