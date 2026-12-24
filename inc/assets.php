<?php
/**
 * Styles and scripts as the browser gets them: the small file, or the readable one with SCRIPT_DEBUG, like WordPress itself.
 * `npm run build` writes the small files and assets/versions.php.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

/** Name, version, address and path of a file of the theme. The version comes from its content, so a browser may keep it for a year. */
function uwp_kerbit_asset( $file ) {
	static $versions = null;
	$versions        = $versions ?? require get_template_directory() . '/assets/versions.php';
	$is_built        = ! SCRIPT_DEBUG && isset( $versions[ $file ] ); // A block somebody just added has only the readable file.
	$served          = $is_built ? preg_replace( '/\.(css|js)$/', '.min.$1', $file ) : $file;
	$path            = get_template_directory() . '/' . $served;

	return array(
		'url'     => get_template_directory_uri() . '/' . $served,
		'path'    => $path,
		'version' => $is_built ? $versions[ $file ] : (string) filemtime( $path ),
	);
}

/** Registers a stylesheet of the theme. WordPress prints small ones inline, for that it needs the path. */
function uwp_kerbit_register_style( $handle, $file, array $needs = array() ) {
	$asset = uwp_kerbit_asset( $file );

	wp_deregister_style( $handle );
	wp_register_style( $handle, $asset['url'], $needs, $asset['version'] );
	wp_style_add_data( $handle, 'path', $asset['path'] );
}

/** The file of an address in blocks/ or assets/, empty when it belongs to something else. */
function uwp_kerbit_own_file( $url ) {
	$base = get_template_directory_uri() . '/';
	$file = str_starts_with( (string) $url, $base ) ? strtok( substr( $url, strlen( $base ) ), '?' ) : '';

	return preg_match( '~^(assets|blocks)/.+(?<!\.min)\.(css|js)$~', $file ) ? $file : '';
}

/** A block names its readable style.css. WordPress has registered it by now, this puts the small one in its place. */
function uwp_kerbit_serve_block_styles() {
	foreach ( wp_styles()->registered as $style ) {
		$file = uwp_kerbit_own_file( $style->src );
		if ( '' !== $file ) {
			uwp_kerbit_register_style( $style->handle, $file, $style->deps );
		}
	}
}
add_action( 'init', 'uwp_kerbit_serve_block_styles', 100 );

/** The same for script modules. They pass here on their way into the page. */
function uwp_kerbit_serve_module( $url ) {
	$file = uwp_kerbit_own_file( $url );
	if ( '' === $file ) {
		return $url;
	}
	$asset = uwp_kerbit_asset( $file );

	return add_query_arg( 'ver', $asset['version'], $asset['url'] );
}
add_filter( 'script_module_loader_src', 'uwp_kerbit_serve_module' );
