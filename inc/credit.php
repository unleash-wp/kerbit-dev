<?php
/**
 * Who made a picture and whether AI had a part in it. Both are written once at the picture in the media library and shown on it
 * wherever it stands.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

function uwp_kerbit_ai_labels() {
	return array(
		'generated' => __( 'AI generated', 'kerbit-dev' ),
		'modified'  => __( 'AI modified', 'kerbit-dev' ),
	);
}

function uwp_kerbit_register_credit() {
	$fields = array(
		'uwp_credit'    => 'sanitize_text_field',
		'uwp_credit_ai' => 'uwp_kerbit_sanitize_ai',
	);
	foreach ( $fields as $key => $sanitize ) {
		register_post_meta(
			'attachment',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => $sanitize,
			)
		);
	}
	uwp_kerbit_register_style( 'uwp-credit', 'assets/css/components/credit.css' );
	wp_register_script_module( 'uwp-credit', get_template_directory_uri() . '/assets/js/credit.js', array( '@wordpress/interactivity' ) );
}
add_action( 'init', 'uwp_kerbit_register_credit' );

function uwp_kerbit_sanitize_ai( mixed $value ) {
	return is_string( $value ) && isset( uwp_kerbit_ai_labels()[ $value ] ) ? $value : '';
}

/**
 * What the picture says about itself.
 *
 * @return array{text:string,ai:string} The name, and a key of uwp_kerbit_ai_labels() or ''.
 */
function uwp_kerbit_credit_data( int $id ) {
	return array(
		'text' => trim( (string) get_post_meta( $id, 'uwp_credit', true ) ),
		'ai'   => uwp_kerbit_sanitize_ai( get_post_meta( $id, 'uwp_credit_ai', true ) ),
	);
}

function uwp_kerbit_credit_fields( array $fields, WP_Post $post ) {
	if ( ! wp_attachment_is_image( $post ) ) {
		return $fields;
	}
	$options = '<option value="">' . esc_html__( 'Not specified', 'kerbit-dev' ) . '</option>';
	foreach ( uwp_kerbit_ai_labels() as $value => $label ) {
		$options .= sprintf( '<option value="%s"%s>%s</option>', esc_attr( $value ), selected( get_post_meta( $post->ID, 'uwp_credit_ai', true ), $value, false ), esc_html( $label ) );
	}
	return $fields + array(
		'uwp_credit'    => array(
			'label' => __( 'Photo credit', 'kerbit-dev' ),
			'value' => get_post_meta( $post->ID, 'uwp_credit', true ),
			'helps' => __( 'The name that is shown on the picture.', 'kerbit-dev' ),
		),
		'uwp_credit_ai' => array(
			'label' => __( 'AI', 'kerbit-dev' ),
			'input' => 'html',
			'html'  => sprintf( '<select id="attachments-%1$d-uwp_credit_ai" name="attachments[%1$d][uwp_credit_ai]">%2$s</select>', $post->ID, $options ),
			'helps' => __( 'Choose this for pictures that look real but were made or changed with AI. The sign is always visible.', 'kerbit-dev' ),
		),
	);
}
add_filter( 'attachment_fields_to_edit', 'uwp_kerbit_credit_fields', 10, 2 );

/** WordPress has checked the nonce and the rights before. Only what was sent is changed. */
function uwp_kerbit_save_credit( array $post, array $values ) {
	foreach ( array( 'uwp_credit', 'uwp_credit_ai' ) as $key ) {
		if ( ! isset( $values[ $key ] ) || ! is_string( $values[ $key ] ) ) {
			continue;
		}
		if ( '' === trim( $values[ $key ] ) ) {
			delete_post_meta( $post['ID'], $key );
		} else {
			update_post_meta( $post['ID'], $key, $values[ $key ] );
		}
	}
	return $post;
}
add_filter( 'attachment_fields_to_save', 'uwp_kerbit_save_credit', 10, 2 );

/** Programs that make pictures write it into the file, with the words of the IPTC. Smaller sizes lose it, so it is read at the upload. */
function uwp_kerbit_read_ai( int $id ) {
	$file = wp_attachment_is_image( $id ) ? get_attached_file( $id ) : '';
	if ( ! $file || ! is_readable( $file ) ) {
		return;
	}
	// The first and the last megabyte are enough: JPEG and PNG say it at the start, WebP at the end.
	$part = MB_IN_BYTES;
	$rest = max( $part, (int) filesize( $file ) - $part );
	// phpcs:disable WordPress.WP.AlternativeFunctions -- a local file.
	$data = file_get_contents( $file, false, null, 0, $part ) . file_get_contents( $file, false, null, $rest, $part );
	// phpcs:enable
	if ( preg_match( '#newscodes/digitalsourcetype/(trainedAlgorithmicMedia|compositeWithTrainedAlgorithmicMedia)\b#', $data, $found ) ) {
		update_post_meta( $id, 'uwp_credit_ai', 'trainedAlgorithmicMedia' === $found[1] ? 'generated' : 'modified' );
	}
}
add_action( 'add_attachment', 'uwp_kerbit_read_ai' );

/**
 * The official sign of the EU, '' without AI. As a file, because two of them in one page would share their class names.
 *
 * @param string $attributes More attributes, fixed words only.
 * @param bool   $is_round   The short sign, for a picture too small for the words.
 */
function uwp_kerbit_ai_sign( string $ai, string $attributes = '', bool $is_round = false ) {
	return '' === $ai ? '' : sprintf(
		'<img class="uwp-credit__ai uwp-credit__ai--%1$s" src="%2$s" alt="%3$s" width="%4$d" height="20"%5$s>',
		$is_round ? 'round' : $ai,
		esc_url( get_theme_file_uri( 'assets/icons/ai-labels/ai' . ( $is_round ? '' : "-$ai" ) . '.svg' ) ),
		esc_attr( uwp_kerbit_ai_labels()[ $ai ] ),
		$is_round ? 20 : array( 'generated' => 104, 'modified' => 99 )[ $ai ],
		$attributes
	);
}

function uwp_kerbit_credit_name( string $name ) {
	/* translators: %s: name of the photographer */
	return '' === $name ? '' : sprintf( __( 'Photo: %s', 'kerbit-dev' ), $name );
}

/**
 * The signs for the corner of a picture, '' when nothing is known about it. Their place is beside a link, never inside.
 *
 * @param bool $is_small The picture is no larger than a thumbnail. Then only the short sign for AI has room.
 */
function uwp_kerbit_credit( int $id, bool $is_small = false ) {
	list( 'text' => $text, 'ai' => $ai ) = uwp_kerbit_credit_data( $id );
	$sign                                = uwp_kerbit_ai_sign( $ai, '', $is_small );
	if ( '' === $sign && ( $is_small || '' === $text ) ) {
		return '';
	}
	uwp_kerbit_seen( 'image', $id );
	wp_enqueue_style( 'uwp-credit' );
	if ( $is_small || '' === $text ) {
		return '<span class="uwp-credit">' . $sign . '</span>';
	}
	wp_enqueue_script_module( 'uwp-credit' );
	return sprintf(
		'<span class="uwp-credit" data-wp-interactive="uwp/credit" %1$s data-wp-class--is-open="context.isOpen" data-wp-on--pointerenter="actions.open" data-wp-on--pointerleave="actions.leave" data-wp-on--focusin="actions.focus" data-wp-on--focusout="actions.close" data-wp-on-document--keydown="callbacks.press" data-wp-on-document--pointerdown="callbacks.point"><span class="uwp-credit__corner">%2$s<button type="button" class="uwp-credit__sign" aria-label="%3$s" aria-expanded="false" aria-controls="%4$s" data-wp-bind--aria-expanded="context.isOpen" data-wp-on--click="actions.toggle"><span aria-hidden="true">©</span></button></span><span class="uwp-credit__text" id="%4$s">%5$s</span></span>',
		wp_interactivity_data_wp_context( array( 'isOpen' => false ) ),
		$sign,
		esc_attr__( 'Photo credit', 'kerbit-dev' ),
		esc_attr( wp_unique_id( 'uwp-credit-' ) ),
		esc_html( uwp_kerbit_credit_name( $text ) )
	);
}

/** The preview in the editor comes without the styles that a block adds while it prints. */
function uwp_kerbit_credit_in_editor() {
	if ( is_admin() ) {
		wp_enqueue_style( 'uwp-credit' );
	}
}
add_action( 'enqueue_block_assets', 'uwp_kerbit_credit_in_editor' );

/** Pictures in blocks of WordPress. After the lightbox (15), which adds its button to the picture. */
function uwp_kerbit_credit_core( string $html, array $block, WP_Block $instance ) {
	$name = $block['blockName'];
	$post = (int) ( $instance->context['postId'] ?? get_the_ID() );
	$id   = 'core/post-featured-image' === $name ? (int) get_post_thumbnail_id( $post ) : (int) ( $block['attrs'][ 'core/media-text' === $name ? 'mediaId' : 'id' ] ?? 0 );
	$end  = strrpos( $html, 'core/cover' === $name ? '</div>' : '</figure>' );
	if ( ! $id || ! $end ) {
		return $html;
	}
	$data    = uwp_kerbit_credit_data( $id );
	$caption = 'core/image' === $name ? strrpos( $html, '</figcaption>' ) : false;
	if ( 'core/image' === $name ) {
		uwp_kerbit_credit_in_lightbox( $html, $data );
	}
	// Below a caption is room for words, so nothing has to lie on the picture.
	if ( $caption ) {
		$words = implode( ' ', array_filter( array( esc_html( uwp_kerbit_credit_name( $data['text'] ) ), uwp_kerbit_ai_sign( $data['ai'] ) ) ) );
		if ( '' === $words ) {
			return $html;
		}
		uwp_kerbit_seen( 'image', $id );
		wp_enqueue_style( 'uwp-credit' );
		return substr_replace( $html, " $words", $caption, 0 );
	}
	$credit = uwp_kerbit_credit( $id );
	if ( '' === $credit ) {
		return $html;
	}
	$tags = new WP_HTML_Tag_Processor( substr_replace( $html, $credit, $end, 0 ) );
	if ( $tags->next_tag( 'core/cover' === $name ? null : 'figure' ) ) {
		$tags->add_class( 'uwp-credit-frame' );
	}
	return $tags->get_updated_html();
}
foreach ( array( 'image', 'media-text', 'cover', 'post-featured-image' ) as $uwp_kerbit_name ) {
	add_filter( "render_block_core/$uwp_kerbit_name", 'uwp_kerbit_credit_core', 20, 3 );
}

/**
 * The large view of WordPress is one window for all pictures, it takes name and sign from the state of the picture.
 *
 * @param array{text:string,ai:string} $data
 */
function uwp_kerbit_credit_in_lightbox( string $html, array $data ) {
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( ! array_filter( $data ) || ! $tags->next_tag( array( 'class_name' => 'wp-lightbox-container' ) ) ) {
		return;
	}
	$context = json_decode( (string) $tags->get_attribute( 'data-wp-context' ), true );
	// It comes from the stored HTML, so it may have any shape.
	if ( ! is_string( $context['imageId'] ?? null ) ) {
		return;
	}
	$credit = array(
		'credit'      => uwp_kerbit_credit_name( $data['text'] ),
		'isGenerated' => 'generated' === $data['ai'],
		'isModified'  => 'modified' === $data['ai'],
	);
	wp_interactivity_state( 'core/image', array( 'metadata' => array( $context['imageId'] => $credit ) ) );
	wp_enqueue_style( 'uwp-credit' );
	// Before the one of WordPress, which it replaces.
	add_action( 'wp_footer', 'uwp_kerbit_print_lightbox', 9 );
}

function uwp_kerbit_print_lightbox() {
	// Not meant for themes, so it may be gone one day. Then the lightbox stays as WordPress prints it.
	if ( ! function_exists( 'block_core_image_print_lightbox_overlay' ) ) {
		return;
	}
	remove_action( 'wp_footer', 'block_core_image_print_lightbox_overlay' );
	ob_start();
	block_core_image_print_lightbox_overlay();
	$html = (string) ob_get_clean();
	$end  = strrpos( $html, '</div>' );
	// A hidden picture that may load late is only loaded when it is shown.
	$signs = uwp_kerbit_ai_sign( 'generated', ' loading="lazy" hidden data-wp-bind--hidden="!state.selectedImage.isGenerated"' )
		. uwp_kerbit_ai_sign( 'modified', ' loading="lazy" hidden data-wp-bind--hidden="!state.selectedImage.isModified"' );
	echo substr_replace( $html, '<p class="uwp-credit uwp-credit--large"><span class="uwp-credit__text" data-wp-bind--hidden="!state.selectedImage.credit" data-wp-text="state.selectedImage.credit"></span>' . $signs . '</p>', $end, 0 ); // phpcs:ignore WordPress.Security.EscapeOutput -- markup of WordPress and fixed words.
}
