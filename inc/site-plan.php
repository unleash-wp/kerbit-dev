<?php
/**
 * The ability "uwp-kerbit/get-site-plan" tells an assistant how this website is made. It only reads, the abilities of Easy Fields write.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

// Marks example content that nobody has changed yet.
const UWP_KERBIT_SAMPLE = '_uwp_kerbit_sample';

function uwp_kerbit_register_plan_category() {
	wp_register_ability_category( 'uwp-kerbit', array( 'label' => 'Kerbit', 'description' => __( 'How the website of the restaurant is built.', 'kerbit-dev' ) ) );
}
add_action( 'wp_abilities_api_categories_init', 'uwp_kerbit_register_plan_category' );

function uwp_kerbit_register_plan() {
	wp_register_ability(
		'uwp-kerbit/get-site-plan',
		array(
			'label'               => __( 'Get the plan of the website', 'kerbit-dev' ),
			'description'         => __( 'Returns how this website is built: its pages with purpose, template and blocks, what every block is for, the keys of the page "Venue details", the menus with their fixed names, where colors, font and logo are set, and which example content nobody has changed yet. Read it first when you turn the theme into another website. Then write with the abilities of Easy Fields: update-options-values, set-block-values, build-page and set-menu.', 'kerbit-dev' ),
			'category'            => 'uwp-kerbit',
			'output_schema'       => uwp_kerbit_plan_schema(),
			'execute_callback'    => 'uwp_kerbit_plan',
			'permission_callback' => 'uwp_kerbit_can_read_plan',
			'meta'                => array(
				'show_in_rest' => true,
				'mcp'          => array( 'public' => true ),
				'annotations'  => array( 'readonly' => true, 'destructive' => false, 'idempotent' => true ),
			),
		)
	);
}
add_action( 'wp_abilities_api_init', 'uwp_kerbit_register_plan' );

function uwp_kerbit_can_read_plan() {
	return current_user_can( 'edit_pages' );
}

function uwp_kerbit_plan_schema() {
	$text   = array( 'type' => 'string' );
	$yes    = array( 'type' => 'boolean' );
	$number = array( 'type' => 'integer' );
	$object = static fn( array $properties ) => array( 'type' => 'object', 'properties' => $properties, 'required' => array_keys( $properties ), 'additionalProperties' => false );
	$list   = static fn( array $properties ) => array( 'type' => 'array', 'items' => $object( $properties ) );

	return $object(
		array(
			'pages'        => $list(
				array(
					'id'       => $number,
					'title'    => $text,
					'path'     => $text,
					'purpose'  => $text + array( 'description' => __( 'The excerpt of the page. Search engines show it.', 'kerbit-dev' ) ),
					'role'     => $text + array( 'enum' => array( 'front_page', 'posts_page', 'page' ) ),
					'template' => $text,
					'blocks'   => array( 'type' => 'array', 'items' => $text, 'description' => __( 'In the order of the page, without the blocks inside them.', 'kerbit-dev' ) ),
					'sample'   => $yes,
				)
			),
			'blocks'       => $list( array( 'name' => $text, 'title' => $text, 'purpose' => $text ) ),
			'details_page' => $text + array( 'description' => __( 'The page of the details, for easy-fields/update-options-values.', 'kerbit-dev' ) ),
			'details'      => $list( array( 'key' => $text, 'label' => $text, 'help' => $text, 'filled' => $yes ) ),
			'menus'        => $list(
				array(
					'name'   => $text + array( 'description' => __( 'The theme finds the menu by this name, send it to set-menu as it is.', 'kerbit-dev' ) ),
					'place'  => $text,
					'exists' => $yes,
					'sample' => $yes,
				)
			),
			'look'         => $list( array( 'what' => $text, 'where' => $text ) ),
			'samples'      => $list( array( 'type' => $text, 'ids' => array( 'type' => 'array', 'items' => $number ) ) ),
		)
	);
}

/** Says which details are filled, never what stands in them. */
function uwp_kerbit_plan() {
	$blocks = array();
	foreach ( WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $type ) {
		if ( str_starts_with( $name, 'uwp-kerbit/' ) ) {
			$blocks[] = array( 'name' => $name, 'title' => $type->title, 'purpose' => $type->description );
		}
	}

	$details = array();
	foreach ( uwp_kerbit_venue_fields() as $key => $field ) {
		if ( ! in_array( $field['type'], array( 'tab', 'message' ), true ) ) {
			$details[] = array( 'key' => $key, 'label' => $field['label'], 'help' => $field['help'] ?? '', 'filled' => ! empty( get_option( "uwp_kerbit_$key" ) ) );
		}
	}

	$menus = array();
	foreach ( uwp_kerbit_menu_places() as $setting => list( $name, $place ) ) {
		$id      = uwp_kerbit_menu_id( $setting );
		$menus[] = array( 'name' => $id ? get_post( $id )->post_title : $name, 'place' => $place, 'exists' => $id > 0, 'sample' => metadata_exists( 'post', $id, UWP_KERBIT_SAMPLE ) );
	}

	$samples = array();
	foreach ( array( 'page', 'post', 'uwp_dish', 'attachment' ) as $type ) {
		// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Only when an assistant asks.
		$ids = get_posts( array( 'post_type' => $type, 'post_status' => 'any', 'numberposts' => 100, 'fields' => 'ids', 'meta_key' => UWP_KERBIT_SAMPLE ) );
		if ( $ids ) {
			$samples[] = array( 'type' => $type, 'ids' => $ids );
		}
	}

	return array(
		'pages'        => array_map( 'uwp_kerbit_plan_page', get_posts( array( 'post_type' => 'page', 'numberposts' => 100, 'orderby' => 'menu_order title', 'order' => 'ASC' ) ) ),
		'blocks'       => $blocks,
		'details_page' => 'uwp-kerbit-venue',
		'details'      => $details,
		'menus'        => $menus,
		'look'         => array(
			array( 'what' => __( 'Colors', 'kerbit-dev' ), 'where' => __( 'settings.color.palette in theme.json of a child theme, or Site Editor, Styles, Colors. Keep the slugs, every block uses them.', 'kerbit-dev' ) ),
			array( 'what' => __( 'Font', 'kerbit-dev' ), 'where' => __( 'settings.typography.fontFamilies in theme.json of a child theme, or Site Editor, Styles, Typography. Keep the slugs.', 'kerbit-dev' ) ),
			array( 'what' => __( 'Logo', 'kerbit-dev' ), 'where' => __( 'Site Editor, Patterns, Header and Footer: put the block Site Logo in the place of the icon with the oak leaf. The name beside it is the site title.', 'kerbit-dev' ) ),
			array( 'what' => __( 'Name', 'kerbit-dev' ), 'where' => __( 'Settings, General: site title and tagline.', 'kerbit-dev' ) ),
		),
		'samples'      => $samples,
	);
}

function uwp_kerbit_plan_page( $page ) {
	$role = 'page';
	if ( 'page' === get_option( 'show_on_front' ) ) {
		$role = array( (int) get_option( 'page_on_front' ) => 'front_page', (int) get_option( 'page_for_posts' ) => 'posts_page' )[ $page->ID ] ?? 'page';
	}
	$template = (string) get_page_template_slug( $page );

	return array(
		'id'       => $page->ID,
		'title'    => $page->post_title,
		'path'     => (string) wp_parse_url( (string) get_permalink( $page ), PHP_URL_PATH ),
		'purpose'  => $page->post_excerpt,
		'role'     => $role,
		'template' => '' === $template ? 'default' : $template,
		'blocks'   => array_values( array_filter( array_column( parse_blocks( $page->post_content ), 'blockName' ) ) ),
		'sample'   => metadata_exists( 'post', $page->ID, UWP_KERBIT_SAMPLE ),
	);
}

/** Whatever somebody has changed is no example any more, so the command that deletes the examples never takes it. */
function uwp_kerbit_keep_changed( $post_id ) {
	delete_post_meta( $post_id, UWP_KERBIT_SAMPLE );
}
add_action( 'post_updated', 'uwp_kerbit_keep_changed' );

function uwp_kerbit_keep_changed_fields( $meta_id, $post_id, $key ) {
	if ( ! str_starts_with( $key, '_' ) || in_array( $key, array( '_thumbnail_id', '_wp_attachment_image_alt' ), true ) ) {
		uwp_kerbit_keep_changed( $post_id );
	}
}
add_action( 'added_post_meta', 'uwp_kerbit_keep_changed_fields', 10, 3 );
add_action( 'updated_post_meta', 'uwp_kerbit_keep_changed_fields', 10, 3 );
