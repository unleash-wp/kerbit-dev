<?php
/**
 * WP-CLI entry. In a multisite, choose the site with --url.
 *
 *     wp theme activate kerbit-dev
 *     wp eval-file wp-content/themes/kerbit-dev/demo/setup.php [permalinks] [front-page] [settings] [drafts] [all] --user=1
 *
 * Without a word it only adds what is missing and names what it left out.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/content.php';

// WP-CLI hands the words behind the file over as $args.
$uwp_kerbit_keys    = array( 'permalinks', 'front-page', 'settings', 'drafts' );
$uwp_kerbit_words   = $args ?? array();
$uwp_kerbit_unknown = array_diff( $uwp_kerbit_words, $uwp_kerbit_keys, array( 'all', 'kreo-pulse' ) );
if ( $uwp_kerbit_unknown ) {
	WP_CLI::error( 'Unknown: ' . implode( ', ', $uwp_kerbit_unknown ) . '. Use ' . implode( ', ', $uwp_kerbit_keys ) . ' or all.' );
}
if ( in_array( 'all', $uwp_kerbit_words, true ) ) {
	$uwp_kerbit_words = array_merge( $uwp_kerbit_words, $uwp_kerbit_keys );
}

$uwp_kerbit_kept   = uwp_kerbit_demo_kept();
$uwp_kerbit_result = uwp_kerbit_demo_setup( $uwp_kerbit_words );
if ( is_wp_error( $uwp_kerbit_result ) ) {
	WP_CLI::error( $uwp_kerbit_result->get_error_message() );
}
foreach ( $uwp_kerbit_kept as $uwp_kerbit_title ) {
	WP_CLI::log( "Stays as it is, the example for it is left out: $uwp_kerbit_title" );
}
foreach ( uwp_kerbit_demo_changes() as $uwp_kerbit_key => $uwp_kerbit_change ) {
	WP_CLI::log( "Not done, add \"$uwp_kerbit_key\" for it: $uwp_kerbit_change" );
}
WP_CLI::success( 'Created: ' . wp_json_encode( $uwp_kerbit_result ) );
