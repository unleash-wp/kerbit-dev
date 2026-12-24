<?php
/**
 * Credit: the output.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

$text = uwp_kerbit_text( 'text', $block );
if ( ! uwp_kerbit_value( 'show', $block ) || '' === $text ) {
	echo uwp_kerbit_hint( __( 'The credit is off. Visitors do not see it.', 'kerbit-dev' ) );
	return;
}

ob_start();
require __DIR__ . '/logo.svg';
$logo = trim( ob_get_clean() );
$html = str_replace( 'Easy Fields', uwp_kerbit_easy_fields_link( $logo ), esc_html( $text ) );
if ( uwp_kerbit_value( 'show_kreo_pulse', $block ) ) {
	/* translators: %s: Kreo Pulse, the name of the agency. */
	$agency = sprintf( esc_html__( 'Website by %s.', 'kerbit-dev' ), uwp_kerbit_new_tab_link( 'https://www.kreo-pulse.com/en/?utm_source=uwp-kerbit&utm_medium=demo&utm_campaign=footer', 'Kreo Pulse' ) );
	$html   = sprintf( '<span class="%1$s">%2$s</span> <span class="%1$s">%3$s.</span>', 'wp-block-uwp-kerbit-credit__sentence', $agency, rtrim( $html, '.' ) );
}
?>
<p <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-text uwp-text--small uwp-text--quiet uwp-text--balance' ) ); ?>><?php echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- The texts are escaped, the link is fixed. ?></p>
