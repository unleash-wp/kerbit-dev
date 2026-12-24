<?php
/**
 * Reading and printing values. Without Easy Fields the stored core data is read instead, so the site stays whole.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

/** The raw value of a block field. Escape it where you print it. */
function uwp_kerbit_value( $name, $block ) {
	if ( defined( 'EASY_FIELDS_VERSION' ) ) {
		return easy_fields_get( $name, $block );
	}

	return $block->attributes[ $name ] ?? '';
}

/** A block field as text. */
function uwp_kerbit_text( $name, $block ) {
	$value = uwp_kerbit_value( $name, $block );

	return is_scalar( $value ) ? (string) $value : '';
}

/** A field with choices, the fallback when nothing is stored. Safe as part of a class name. */
function uwp_kerbit_choice( $name, $block, $fallback ) {
	return sanitize_html_class( uwp_kerbit_text( $name, $block ), $fallback );
}

/**
 * A field with several choices as a list. It comes from the stored block, because WordPress
 * drops the whole attribute when one choice is gone, such as a deleted course.
 */
function uwp_kerbit_list( $name, $block ) {
	return array_values( array_filter( (array) ( $block->parsed_block['attrs'][ $name ] ?? array() ), 'is_string' ) );
}

/** A link field as array with url, title and target, each possibly empty. */
function uwp_kerbit_link( $name, $block ) {
	$value = defined( 'EASY_FIELDS_VERSION' )
		? easy_fields_get( $name, $block, array( 'format' => 'array' ) )
		: ( $block->attributes[ $name ] ?? '' );
	$value = array_filter( is_array( $value ) ? $value : array( 'url' => $value ), 'is_scalar' );

	return array(
		'url'    => (string) ( $value['url'] ?? '' ),
		'title'  => (string) ( $value['title'] ?? '' ),
		'target' => (string) ( $value['target'] ?? ( empty( $value['opensInNewTab'] ) ? '' : '_blank' ) ),
	);
}

function uwp_kerbit_image_id( $name, $block ) {
	$value = uwp_kerbit_value( $name, $block );

	return absint( is_array( $value ) ? ( $value['id'] ?? 0 ) : $value );
}

/** An image field in a frame that cuts it. The focus field says which part stays in view. For $frames see uwp_kerbit_sizes(). */
function uwp_kerbit_picture( $name, $block, array $frames, $class_name, array $attr = array() ) {
	$id    = uwp_kerbit_image_id( $name, $block );
	$image = wp_get_attachment_image( $id, 'full', false, $attr + array( 'sizes' => uwp_kerbit_sizes( $id, $frames ) ) );

	$focus = uwp_kerbit_choice( 'focus', $block, 'center' );

	// Behind the words of a section the credit would be out of reach. There the block prints it after the words.
	$credit = str_contains( $class_name, 'uwp-media--fill' ) ? '' : uwp_kerbit_credit( $id );

	return uwp_kerbit_media( $image, $class_name . ( 'center' === $focus ? '' : " uwp-media--$focus" ), $credit );
}

/** A picture in the frame of the component uwp-media. The class says where the frame stands and which format it has. */
function uwp_kerbit_media( $image, $class_name, $credit = '' ) {
	$tags = new WP_HTML_Tag_Processor( $image );
	if ( $tags->next_tag( 'img' ) ) {
		$tags->add_class( 'uwp-media__image' );
	}

	return '' === $image ? '' : uwp_kerbit_box( $tags->get_updated_html() . $credit, "uwp-media $class_name" );
}

/** A button from a link array, empty when the address or the text is missing. The style names one or more kinds of the component uwp-button. */
function uwp_kerbit_button( array $link, $style = 'main', $has_chevron = false ) {
	$url = uwp_kerbit_href( $link['url'] );

	if ( '' === $url || '' === $link['title'] ) {
		return '';
	}

	$target = $link['target'] ?? '';

	return sprintf(
		'<a class="uwp-button uwp-button--%1$s" href="%2$s"%3$s>%4$s%5$s</a>',
		esc_attr( str_replace( ' ', ' uwp-button--', $style ) ),
		$url,
		'_blank' === $target ? ' target="_blank" rel="noopener"' : '',
		esc_html( $link['title'] ),
		$has_chevron ? uwp_kerbit_icon( 'uwp-kerbit/chevron-right', 'uwp-button__icon' ) : ''
	);
}

/** The button chosen under Link: the reservation of Venue details, a link of its own, or none. */
function uwp_kerbit_action( $block ) {
	switch ( uwp_kerbit_text( 'action', $block ) ) {
		case 'reserve':
			return uwp_kerbit_button( uwp_kerbit_reservation() );
		case 'link':
			return uwp_kerbit_button( uwp_kerbit_link( 'link', $block ) );
		default:
			return '';
	}
}

/** Keeps the last two words of a heading on one line while they are short. */
function uwp_kerbit_together( $html ) {
	return preg_replace( '#(?<=\s)(?=[^<>]{3,14}(?:</h1>\s*)?$)[^\s<>]+\s+[^\s<>]+(?=(?:</h1>\s*)?$)#u', '<span class="uwp-words__together">$0</span>', $html ) ?? $html;
}

/** The same for the title of a page, which WordPress prints. */
function uwp_kerbit_title_together( $html ) {
	wp_enqueue_style( 'uwp-words' );

	return uwp_kerbit_together( $html );
}
add_filter( 'render_block_core/post-title', 'uwp_kerbit_title_together' );

/** Text in an element, nothing when the text is empty. A heading does not end with a single short word. */
function uwp_kerbit_element( $tag, $text, $class_name ) {
	$html = esc_html( $text );

	if ( in_array( $tag, array( 'h1', 'h2' ), true ) ) {
		$html = uwp_kerbit_together( $html );
	}

	return '' === $text ? '' : sprintf( '<%1$s class="%2$s">%3$s</%1$s>', tag_escape( $tag ), esc_attr( $class_name ), $html );
}

/** HTML that is already escaped, in a div. Nothing when it is empty. */
function uwp_kerbit_box( $html, $class_name ) {
	return '' === $html ? '' : sprintf( '<div class="%1$s">%2$s</div>', esc_attr( $class_name ), $html );
}

/** Heading and text, then what to do next. The distances are the same in every section, see src/scss/objects/words.scss. */
function uwp_kerbit_words( $copy, $action, $class_name ) {
	return uwp_kerbit_box( uwp_kerbit_box( $copy, 'uwp-words__copy' ) . $action, 'uwp-words ' . $class_name );
}

/** Another block of the theme inside a block, with its own styles and scripts. */
function uwp_kerbit_nested_block( $name, array $attributes = array() ) {
	return do_blocks( get_comment_delimited_block_content( 'uwp-kerbit/' . $name, $attributes, '' ) );
}

/** A value of the settings page Venue details. */
function uwp_kerbit_option( $name ) {
	if ( defined( 'EASY_FIELDS_VERSION' ) ) {
		$value = easy_fields_get_option( $name, 'uwp_kerbit' );
	} else {
		$fields = uwp_kerbit_reservation_fields() + uwp_kerbit_price_fields();
		$value  = get_option( 'uwp_kerbit_' . $name, $fields[ $name ]['default'] ?? '' );
	}

	return is_scalar( $value ) ? (string) $value : '';
}

/** A post field of a dish. */
function uwp_kerbit_meta( $name, $post_id ) {
	if ( defined( 'EASY_FIELDS_VERSION' ) ) {
		return easy_fields_get( $name, $post_id );
	}

	return get_post_meta( $post_id, $name, true );
}

/** True while the editor asks for the preview of a block. Visitors never see what is printed only then. */
function uwp_kerbit_is_preview() {
	return wp_is_serving_rest_request() && str_starts_with( $GLOBALS['wp']->query_vars['rest_route'] ?? '', '/wp/v2/block-renderer/' );
}

/** A short line that tells the owner in the editor why a block shows nothing. Without it nobody could select the block. */
function uwp_kerbit_hint( $text ) {
	if ( ! uwp_kerbit_is_preview() ) {
		return '';
	}

	return sprintf( '<p %1$s>%2$s</p>', get_block_wrapper_attributes( array( 'class' => 'uwp-kerbit-hint' ) ), esc_html( $text ) );
}

/** A link that opens in a new tab and says so. */
function uwp_kerbit_new_tab_link( $url, $html ) {
	return sprintf(
		'<a class="uwp-link uwp-link--quiet" href="%1$s" target="_blank" rel="noopener">%2$s<span class="screen-reader-text"> %3$s</span></a>',
		esc_url( $url ),
		$html,
		esc_html__( '(opens in a new tab)' ) // phpcs:ignore WordPress.WP.I18n.MissingArgDomain -- WordPress brings this text in every language.
	);
}

function uwp_kerbit_easy_fields_link( $html ) {
	return uwp_kerbit_new_tab_link( 'https://www.unleash-wp.com/plugins/easy-fields', $html );
}
