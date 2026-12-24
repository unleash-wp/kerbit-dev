<?php
/**
 * Says in the admin when Easy Fields is missing.
 *
 * @package kerbit-dev
 */

defined( 'ABSPATH' ) || exit;

function uwp_kerbit_missing_plugin_notice() {
	if ( defined( 'EASY_FIELDS_VERSION' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	wp_admin_notice(
		sprintf(
			/* translators: %s: link to the plugin Easy Fields. */
			esc_html__( 'Kerbit needs the plugin %s to edit dishes, venue details and block fields. Your content is kept. Install and activate the plugin to edit it again.', 'kerbit-dev' ),
			uwp_kerbit_easy_fields_link( 'Easy Fields' )
		),
		array( 'type' => 'warning' )
	);
}
add_action( 'admin_notices', 'uwp_kerbit_missing_plugin_notice' );
