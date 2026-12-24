<?php
/**
 * What search engines, AI and social networks read about a page: description, preview and one block of structured data.
 * All of it comes from what visitors see, and is left to an SEO plugin when there is one.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

function uwp_kerbit_prints_seo() {
	$is_free = array() === array_filter( array( 'WPSEO_VERSION', 'RANK_MATH_VERSION', 'AIOSEO_VERSION', 'THE_SEO_FRAMEWORK_VERSION', 'SEOPRESS_VERSION' ), 'defined' );

	/**
	 * Whether description, Open Graph and structured data are printed. Return false when something else does it.
	 *
	 * @param bool $is_free No known SEO plugin is active.
	 */
	return (bool) apply_filters( 'uwp_kerbit_prints_seo', $is_free );
}

/** A dish without a text has a page with nothing to find, so search engines leave it out. The menu says all there is. */
function uwp_kerbit_hide_short_dish( $robots ) {
	$is_short = is_singular( 'uwp_dish' ) && ! uwp_kerbit_has_text( get_queried_object() );

	return $is_short && uwp_kerbit_prints_seo() ? wp_robots_no_robots( $robots ) : $robots;
}
add_filter( 'wp_robots', 'uwp_kerbit_hide_short_dish' );

function uwp_kerbit_sitemap_without_short_dishes( $query, $post_type ) {
	if ( 'uwp_dish' === $post_type && uwp_kerbit_prints_seo() ) {
		$short                 = array_filter( get_posts( array( 'post_type' => 'uwp_dish', 'numberposts' => -1 ) ), static fn( $dish ) => ! uwp_kerbit_has_text( $dish ) );
		$query['post__not_in'] = array_merge( $query['post__not_in'] ?? array(), wp_list_pluck( $short, 'ID' ) );
	}

	return $query;
}
add_filter( 'wp_sitemaps_posts_query_args', 'uwp_kerbit_sitemap_without_short_dishes', 10, 2 );

/** Remembers what the blocks of this page show. WordPress prints the blocks before the head, so the head knows them. */
function uwp_kerbit_seen( $kind, $item = null ) {
	static $seen = array();
	if ( null !== $item ) {
		$seen[ $kind ][] = $item;
	}

	return $seen[ $kind ] ?? array();
}

function uwp_kerbit_collect_core_blocks( $html, $block ) {
	if ( '' !== $html && 'core/breadcrumbs' === $block['blockName'] ) {
		uwp_kerbit_seen( 'trail', $html );
	} elseif ( '' !== $html && ! empty( $block['attrs']['questions'] ) ) {
		foreach ( $block['innerBlocks'] as $item ) {
			list( $question, $answer ) = array_map( 'uwp_kerbit_stored_html', $item['innerBlocks'] ) + array( '', '' );
			uwp_kerbit_seen( 'question', array( 'question' => uwp_kerbit_words_of( $question ), 'answer' => uwp_kerbit_words_of( $answer ) ) );
		}
	}

	return $html;
}
add_filter( 'render_block_core/breadcrumbs', 'uwp_kerbit_collect_core_blocks', 10, 2 );
add_filter( 'render_block_core/accordion', 'uwp_kerbit_collect_core_blocks', 10, 2 );

/** Only the words of some markup, without line breaks and codes. */
function uwp_kerbit_words_of( $html ) {
	return trim( preg_replace( '/\s+/u', ' ', uwp_kerbit_plain( wp_strip_all_tags( $html ) ) ) ?? '' );
}

/** The start of a longer text. It never ends inside a word. */
function uwp_kerbit_shorten( $text ) {
	return mb_strlen( $text ) <= 155 ? $text : preg_replace( '/[\s,;:]+\S*$/u', '', mb_substr( $text, 0, 155 ) ) . '…';
}

/** A short line about a dish or a course also says where it stands on the menu. */
function uwp_kerbit_place_on_menu( $text, $title, $course = '' ) {
	if ( mb_strlen( $text ) >= 50 ) {
		return $text;
	}
	$text  = '' === $text ? $title : $text;
	$text .= preg_match( '/[.!?…]$/u', $text ) ? '' : '.';
	$house = uwp_kerbit_words_of( get_bloginfo( 'name' ) );

	return '' === $course
		/* translators: 1: a sentence about a dish or a course, 2: name of the restaurant. */
		? sprintf( __( '%1$s On the menu of %2$s.', 'kerbit-dev' ), $text, $house )
		/* translators: 1: a sentence about a dish, 2: name of the restaurant, 3: name of a course. */
		: sprintf( __( '%1$s On the menu of %2$s under %3$s.', 'kerbit-dev' ), $text, $house, $course );
}

/** The photo of the start page: its own, else the one of its first section. 0 when it has none. */
function uwp_kerbit_home_photo() {
	$home = get_post( (int) get_option( 'page_on_front' ) ?: -1 ); // phpcs:ignore Universal.Operators.DisallowShortTernary.Found -- 0 would be the current post.
	if ( ! $home || 'page' !== get_option( 'show_on_front' ) ) {
		return 0;
	}
	$image = parse_blocks( $home->post_content )[0]['attrs']['image'] ?? 0;

	return has_post_thumbnail( $home ) ? get_post_thumbnail_id( $home ) : ( is_numeric( $image ) ? (int) $image : 0 );
}

/** Address, title, description and picture of the page, null where there is nothing to say: a search, a missing page, a password. */
function uwp_kerbit_page_facts() {
	$object = get_queried_object();
	$hero   = uwp_kerbit_seen( 'hero' )[0] ?? array( 'text' => '', 'image' => 0 );
	$is_one = $object instanceof WP_Post;
	if ( is_404() || is_search() || is_author() || is_date() || ( $is_one && post_password_required( $object ) ) ) {
		return null;
	}

	$text = $hero['text'];
	if ( is_front_page() ) {
		$url   = home_url( '/' );
		$title = get_bloginfo( 'name' );
		$text  = '' === $text ? get_bloginfo( 'description' ) : $text;
	} elseif ( $is_one ) {
		$url   = get_permalink( $object );
		$title = $object->post_title;
	} elseif ( $object instanceof WP_Term ) {
		$url   = get_term_link( $object );
		$title = $object->name;
		$text  = $object->description;
	} elseif ( is_post_type_archive() ) {
		$url   = get_post_type_archive_link( $object->name );
		$title = $object->label;
		$text  = $object->description;
	} else {
		return null;
	}
	if ( $is_one ) {
		$written = 'uwp_dish' === $object->post_type ? (string) uwp_kerbit_meta( 'description', $object->ID ) : $object->post_excerpt;
		$text    = '' === $written ? $text : $written;
		$text    = '' === $text ? uwp_kerbit_shorten( uwp_kerbit_words_of( strip_shortcodes( $object->post_content ) ) ) : $text;
	}
	$text = uwp_kerbit_words_of( $text );
	if ( is_singular( 'uwp_dish' ) ) {
		$courses = get_the_terms( $object, 'uwp_course' );
		$text    = uwp_kerbit_place_on_menu( $text, uwp_kerbit_words_of( $title ), is_array( $courses ) ? uwp_kerbit_plain( $courses[0]->name ) : '' );
	} elseif ( is_tax( 'uwp_course' ) ) {
		$text = uwp_kerbit_place_on_menu( $text, uwp_kerbit_words_of( $title ) );
	}
	// A list shows itself with the first photo in it.
	$photos = array_filter( array_map( 'get_post_thumbnail_id', array( ...( $is_one ? array( $object ) : array() ), ...( is_singular() ? array() : $GLOBALS['wp_query']->posts ) ) ) );

	return array(
		'url'   => is_paged() ? get_pagenum_link( get_query_var( 'paged' ), false ) : $url,
		'title' => uwp_kerbit_words_of( $title ),
		'text'  => $text,
		'image' => (int) ( reset( $photos ) ?: $hero['image'] ), // phpcs:ignore Universal.Operators.DisallowShortTernary.Found -- No photo is false.
	);
}

/** Address and size of a picture, large enough for every network. AVIF is not, so the uploaded file steps in. */
function uwp_kerbit_preview_image( $id ) {
	list( $url, $width, $height ) = $id ? (array) wp_get_attachment_image_src( $id, '1536x1536' ) + array( '', 0, 0 ) : array( '', 0, 0 );
	if ( str_ends_with( (string) $url, '.avif' ) ) {
		$size = wp_getimagesize( wp_get_original_image_path( $id ) );
		$url  = $size ? wp_get_original_image_url( $id ) : '';

		list( $width, $height ) = $size ? $size : array( 0, 0 );
	}

	return array( 'url' => (string) $url, 'width' => (int) $width, 'height' => (int) $height );
}

function uwp_kerbit_print_seo() {
	$page = uwp_kerbit_prints_seo() ? uwp_kerbit_page_facts() : null;
	if ( null === $page ) {
		return;
	}

	// A page without a photo is shared with the one of the start page.
	$photo   = $page['image'] ? $page['image'] : uwp_kerbit_home_photo();
	$image   = uwp_kerbit_preview_image( $photo );
	$is_post = is_singular( 'post' );
	$preview = array(
		'og:type'                => $is_post ? 'article' : 'website',
		'og:site_name'           => uwp_kerbit_words_of( get_bloginfo( 'name' ) ),
		'og:locale'              => implode( '_', array_slice( explode( '_', get_locale() ), 0, 2 ) ), // Without the end of de_DE_formal.
		'og:url'                 => $page['url'],
		'og:title'               => $page['title'],
		'og:description'         => $page['text'],
		'og:image'               => $image['url'],
		'og:image:width'         => $image['width'],
		'og:image:height'        => $image['height'],
		'og:image:alt'           => '' === $image['url'] ? '' : trim( (string) get_post_meta( $photo, '_wp_attachment_image_alt', true ) ),
		'article:published_time' => $is_post ? get_the_date( 'c', get_queried_object() ) : '',
		'article:modified_time'  => $is_post ? get_the_modified_date( 'c', get_queried_object() ) : '',
	);
	if ( '' !== $page['text'] ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $page['text'] ) );
	}
	foreach ( array_filter( $preview ) as $name => $value ) {
		printf( '<meta property="%1$s" content="%2$s">' . "\n", esc_attr( $name ), esc_attr( $value ) );
	}
	printf( '<meta name="twitter:card" content="%s">' . "\n", '' === $image['url'] ? 'summary' : 'summary_large_image' );
	wp_print_inline_script_tag(
		wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => uwp_kerbit_graph( $page ) ), JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ),
		array( 'type' => 'application/ld+json' )
	);
}
add_action( 'wp_head', 'uwp_kerbit_print_seo', 5 );

/** All facts of the page as a list. The entries point to each other by their @id. */
function uwp_kerbit_graph( array $page ) {
	$home  = home_url( '/' );
	$url   = $page['url'];
	$ref   = static fn( $id ) => array( '@id' => $id );
	$house = $ref( $home . '#restaurant' );
	$photo = $page['image'] ? $ref( "{$home}#image-{$page['image']}" ) : null;
	$trail = uwp_kerbit_schema_trail( uwp_kerbit_seen( 'trail' )[0] ?? '', $url );
	$whole = (string) get_post_type_archive_link( 'uwp_dish' ); // The page with the whole menu, see uwp_kerbit_menu_address().
	$menu  = uwp_kerbit_schema_menu( array_merge( ...uwp_kerbit_seen( 'menu' ) ), $url, $url === $whole ? '' : $page['title'] );
	$card  = $menu && $url === $whole ? $ref( $menu['@id'] ) : ( uwp_kerbit_menu_page() ? $whole : null );
	$graph = array(
		uwp_kerbit_schema_restaurant( $house['@id'] ) + array( 'hasMenu' => $card, 'image' => is_front_page() ? $photo : null ),
		array( '@type' => 'WebSite', '@id' => $home . '#website', 'url' => $home, 'name' => uwp_kerbit_words_of( get_bloginfo( 'name' ) ), 'inLanguage' => get_bloginfo( 'language' ), 'publisher' => $house ),
		array(
			'@type'              => is_singular() ? 'WebPage' : 'CollectionPage',
			'@id'                => $url . '#webpage',
			'url'                => $url,
			'name'               => $page['title'],
			'description'        => $page['text'],
			'inLanguage'         => get_bloginfo( 'language' ),
			'isPartOf'           => $ref( $home . '#website' ),
			'about'              => is_front_page() ? $house : null,
			'breadcrumb'         => $trail ? $ref( $trail['@id'] ) : null,
			'primaryImageOfPage' => $photo,
		),
		$trail,
		$menu,
		uwp_kerbit_schema_questions( uwp_kerbit_seen( 'question' ), $url ),
	);

	$object = get_queried_object();
	if ( is_singular( 'uwp_dish' ) ) {
		$graph[] = array( '@id' => $url . '#dish', 'image' => $photo, 'mainEntityOfPage' => $ref( $url . '#webpage' ) ) + uwp_kerbit_schema_dish( $object );
	}
	if ( is_singular( 'post' ) ) {
		$graph[] = array(
			'@type'            => 'BlogPosting',
			'@id'              => $url . '#article',
			'headline'         => $page['title'],
			'description'      => $page['text'],
			'datePublished'    => get_the_date( 'c', $object ),
			'dateModified'     => get_the_modified_date( 'c', $object ),
			'image'            => $photo,
			'author'           => $house, // The page names no author, so the house speaks.
			'publisher'        => $house,
			'mainEntityOfPage' => $ref( $url . '#webpage' ),
		);
	}

	$photos = array( $page['image'], ...uwp_kerbit_seen( 'image' ) );
	foreach ( uwp_kerbit_seen( 'person' ) as $index => $person ) {
		$photos[] = $person['photo'];
		$graph[]  = array(
			'@type'       => 'Person',
			'@id'         => $url . '#person-' . ( $index + 1 ),
			'name'        => $person['name'],
			'jobTitle'    => $person['role'],
			'description' => $person['line'],
			'image'       => $person['photo'] ? $ref( "{$home}#image-{$person['photo']}" ) : null,
			'worksFor'    => $house,
		);
	}
	foreach ( array_unique( array_filter( $photos ) ) as $id ) {
		$graph[] = uwp_kerbit_schema_image( $id, "{$home}#image-$id" );
	}

	/**
	 * The structured data of the page, for facts that only your website knows, such as the kitchen or the range of prices.
	 *
	 * @param array[] $graph Entries with @type and @id.
	 */
	return array_values( (array) apply_filters( 'uwp_kerbit_schema', array_filter( array_map( 'uwp_kerbit_schema_filled', array_filter( $graph ) ) ) ) );
}

/** Without the entries that say nothing. */
function uwp_kerbit_schema_filled( array $entry ) {
	return array_filter( $entry, static fn( $value ) => ! in_array( $value, array( null, '', array() ), true ) );
}

/** The house itself. Phone and email are left out, here every program that collects addresses could read them. */
function uwp_kerbit_schema_restaurant( $id ) {
	$city = uwp_kerbit_option( 'city' );
	preg_match( '/^((?:[A-Z]{1,2}-?)?\d[\d-]*(?: \d+)?)\s+(\D.*)$/u', $city, $parts );
	$address = uwp_kerbit_schema_filled( array( 'streetAddress' => uwp_kerbit_option( 'street' ), 'postalCode' => $parts[1] ?? '', 'addressLocality' => $parts[2] ?? $city ) );
	$booking = uwp_kerbit_reservation()['url'];

	return array(
		'@type'                     => 'Restaurant',
		'@id'                       => $id,
		'name'                      => uwp_kerbit_words_of( get_bloginfo( 'name' ) ),
		'url'                       => home_url( '/' ),
		'description'               => uwp_kerbit_words_of( get_bloginfo( 'description' ) ),
		'logo'                      => get_site_icon_url(),
		'address'                   => $address ? array( '@type' => 'PostalAddress' ) + $address : null,
		'hasMap'                    => sanitize_url( uwp_kerbit_option( 'map' ) ),
		'openingHoursSpecification' => uwp_kerbit_schema_hours(),
		'acceptsReservations'       => 'none' === uwp_kerbit_option( 'reserve_by' ) ? false : ( '' === $booking ? null : ( str_starts_with( $booking, 'http' ) ? sanitize_url( $booking ) : true ) ),
		'sameAs'                    => array_values( array_map( 'sanitize_url', array_column( uwp_kerbit_social_links(), 'url' ) ) ),
	);
}

/** One entry for each opening time with all its days. An end before the start means the next day. */
function uwp_kerbit_schema_hours() {
	$names = array( 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' );
	$hours = array();
	foreach ( $names as $weekday => $name ) {
		foreach ( uwp_kerbit_services( $weekday ) as list( $from, $to ) ) {
			$hours[ "$from $to" ]              ??= array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => array(), 'opens' => substr( $from, 0, 5 ), 'closes' => substr( $to, 0, 5 ) );
			$hours[ "$from $to" ]['dayOfWeek'][] = $name;
		}
	}

	return array_values( $hours );
}

/** The menu as it stands on the page. A part of it has the name of its page. @param array[] $courses The courses with their dishes, see uwp_kerbit_menu(). */
function uwp_kerbit_schema_menu( array $courses, $url, $part = '' ) {
	$page = uwp_kerbit_menu_page();
	$name = '' !== $part ? $part : ( $page ? uwp_kerbit_words_of( get_the_title( $page ) ) : __( 'Menu', 'kerbit-dev' ) );
	$menu = array( '@type' => 'Menu', '@id' => $url . '#menu', 'url' => $url, 'name' => $name, 'inLanguage' => get_bloginfo( 'language' ) );
	foreach ( $courses as $course ) {
		$dishes = array_values( array_filter( array_map( 'uwp_kerbit_schema_dish', $course['dishes'] ) ) );
		if ( '' === $course['name'] ) {
			$menu['hasMenuItem'] = array_merge( $menu['hasMenuItem'] ?? array(), $dishes );
		} elseif ( $dishes ) {
			$menu['hasMenuSection'][] = uwp_kerbit_schema_filled( array( '@type' => 'MenuSection', 'name' => $course['name'], 'description' => uwp_kerbit_words_of( $course['description'] ), 'hasMenuItem' => $dishes ) );
		}
	}

	return empty( $menu['hasMenuItem'] ) && empty( $menu['hasMenuSection'] ) ? null : $menu;
}

/** A dish with its prices, null for one with a password. */
function uwp_kerbit_schema_dish( $dish ) {
	if ( post_password_required( $dish ) ) {
		return null;
	}

	$diet   = array( 'vegetarian' => 'VegetarianDiet', 'vegan' => 'VeganDiet' )[ (string) uwp_kerbit_meta( 'diet', $dish->ID ) ] ?? '';
	$offers = array();
	$prices = array( 'one' => array( 'price' ), 'two' => array( 'price', 'price_2' ), 'ask' => array() )[ (string) uwp_kerbit_meta( 'pricing', $dish->ID ) ] ?? array( 'price' );
	foreach ( '' === uwp_kerbit_currency_code() ? array() : $prices as $field ) {
		$price = uwp_kerbit_meta( $field, $dish->ID );
		if ( is_numeric( $price ) ) {
			$offers[] = uwp_kerbit_schema_filled(
				array(
					'@type'         => 'Offer',
					'name'          => count( $prices ) > 1 ? (string) uwp_kerbit_meta( $field . '_label', $dish->ID ) : '',
					'price'         => (string) (float) $price,
					'priceCurrency' => uwp_kerbit_currency_code(),
					'availability'  => '' === uwp_kerbit_dish_sold_out( $dish->ID ) ? '' : 'https://schema.org/OutOfStock',
				)
			);
		}
	}

	return uwp_kerbit_schema_filled(
		array(
			'@type'           => 'MenuItem',
			'name'            => uwp_kerbit_words_of( $dish->post_title ),
			'description'     => uwp_kerbit_words_of( (string) uwp_kerbit_meta( 'description', $dish->ID ) ),
			'url'             => uwp_kerbit_has_text( $dish ) ? get_permalink( $dish ) : '',
			'suitableForDiet' => '' === $diet ? '' : "https://schema.org/$diet",
			'offers'          => $offers,
		)
	);
}

/** The code of the currency in Venue details. A sign that several countries share gives none, a code such as USD does. */
function uwp_kerbit_currency_code() {
	$sign = trim( uwp_kerbit_option( 'currency' ) );

	return array( '€' => 'EUR', '£' => 'GBP' )[ $sign ] ?? ( preg_match( '/^[A-Z]{3}$/', $sign ) ? $sign : '' );
}

/** The breadcrumbs as they stand on the page. */
function uwp_kerbit_schema_trail( $html, $url ) {
	$steps = array();
	$tags  = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_token() ) {
		$last = array_key_last( $steps );
		if ( 'LI' === $tags->get_tag() && ! $tags->is_tag_closer() ) {
			$steps[] = array( '@type' => 'ListItem', 'position' => count( $steps ) + 1, 'name' => '' );
		} elseif ( $steps && 'A' === $tags->get_tag() && ! $tags->is_tag_closer() ) {
			$steps[ $last ]['item'] = sanitize_url( (string) $tags->get_attribute( 'href' ) );
		} elseif ( $steps && '#text' === $tags->get_token_name() ) {
			$steps[ $last ]['name'] = trim( $steps[ $last ]['name'] . $tags->get_modifiable_text() );
		}
	}

	return count( $steps ) < 2 ? null : array( '@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb', 'itemListElement' => $steps );
}

/** The questions of our block, and of an accordion of WordPress that is marked as such. @param array[] $items Each with question and answer. */
function uwp_kerbit_schema_questions( array $items, $url ) {
	$questions = array();
	foreach ( $items as $item ) {
		if ( '' !== $item['question'] && '' !== $item['answer'] ) {
			$questions[] = array( '@type' => 'Question', 'name' => $item['question'], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $item['answer'] ) );
		}
	}

	return $questions ? array( '@type' => 'FAQPage', '@id' => $url . '#questions', 'isPartOf' => array( '@id' => $url . '#webpage' ), 'mainEntity' => $questions ) : null;
}

/** A stored block with the blocks inside it, without the plus sign of a question. */
function uwp_kerbit_stored_html( $block ) {
	$html = '';
	foreach ( $block['innerContent'] as $part ) {
		$html .= is_string( $part ) ? $part : ' ' . uwp_kerbit_stored_html( array_shift( $block['innerBlocks'] ) ) . ' ';
	}

	return preg_replace( '#<span[^>]*__toggle-icon.*?</span>#s', '', $html );
}

function uwp_kerbit_schema_image( $id, $name ) {
	$image  = uwp_kerbit_preview_image( $id );
	$credit = uwp_kerbit_credit_data( $id );
	$ai     = array( 'generated' => 'TrainedAlgorithmicMedia', 'modified' => 'CompositeWithTrainedAlgorithmicMedia' )[ $credit['ai'] ] ?? '';

	return '' === $image['url'] ? null : array(
		'@type'             => 'ImageObject',
		'@id'               => $name,
		'contentUrl'        => $image['url'],
		'width'             => $image['width'],
		'height'            => $image['height'],
		'caption'           => trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ),
		'creditText'        => $credit['text'],
		'digitalSourceType' => '' === $ai ? '' : "https://schema.org/{$ai}DigitalSource",
	);
}
