<?php
/**
 * The ground a block may choose. Text, accent and lines follow it, so they stay readable on every color of the theme.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

/** @return string[] The colors of the theme in the chosen style, by slug. */
function uwp_kerbit_palette() {
	$colors = wp_get_global_settings( array( 'color', 'palette' ) );

	return array_column( $colors['theme'] ?? array(), 'color', 'slug' );
}

/** How light a color like #0b333b is, from 0 to 1, as WCAG counts it. */
function uwp_kerbit_luminance( $hex ) {
	$parts = array_map(
		static function ( $part ) {
			$value = hexdec( $part ) / 255;
			return $value <= 0.04045 ? $value / 12.92 : ( ( $value + 0.055 ) / 1.055 ) ** 2.4;
		},
		str_split( ltrim( $hex, '#' ), 2 )
	);

	return 0.2126 * $parts[0] + 0.7152 * $parts[1] + 0.0722 * $parts[2];
}

function uwp_kerbit_contrast( $one, $two ) {
	$light = array( uwp_kerbit_luminance( $one ), uwp_kerbit_luminance( $two ) );

	return ( max( $light ) + 0.05 ) / ( min( $light ) + 0.05 );
}

/**
 * The style of a block on the color it stores. Quiet text and accent keep their own color where it is readable, else they take the one of the text.
 *
 * @param string $value What the color field stores, such as var:preset|color|paper.
 */
function uwp_kerbit_ground_style( $value ) {
	$palette = array_filter( uwp_kerbit_palette(), static fn( $color ) => 1 === preg_match( '/^#[0-9a-f]{6}$/i', $color ) );
	$slug    = str_replace( 'var:preset|color|', '', is_string( $value ) ? $value : '' );
	$ground  = $palette[ $slug ] ?? '';
	if ( '' === $ground ) {
		return '';
	}

	$text = $palette;
	usort( $text, static fn( $one, $two ) => uwp_kerbit_contrast( $two, $ground ) <=> uwp_kerbit_contrast( $one, $ground ) );
	$readable = static fn( $name ) => isset( $palette[ $name ] ) && uwp_kerbit_contrast( $palette[ $name ], $ground ) >= 4.5 ? $palette[ $name ] : $text[0];
	$colors   = array(
		'base'     => $ground,
		'surface'  => $ground,
		'contrast' => $readable( 'contrast' ),
		'muted'    => $readable( 'muted' ),
		'accent'   => $readable( 'accent' ),
		'line'     => 'color-mix(in srgb, ' . $readable( 'contrast' ) . ' 20%, transparent)',
	);

	$style = 'background-color:' . $ground . ';color:' . $colors['contrast'];
	foreach ( $colors as $name => $color ) {
		$style .= ';--wp--preset--color--' . $name . ':' . $color;
	}

	// theme.json settles these two at the root, where they keep the colors of the page.
	return $style . ';--wp--custom--text--quiet:' . $colors['muted'] . ';--wp--custom--line--color:' . $colors['line'];
}
