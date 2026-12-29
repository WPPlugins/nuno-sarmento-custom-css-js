<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Keeps the Appearance menu item on sites that used version 1, so people find the plugin where they left it.
 *
 * @return void
 */
function nuno_sarmento_ccj_add_legacy_page() {
	$was_used = false !== get_option( '_tend_ccj_custom_css' ) || false !== get_option( '_tend_ccj_custom_js' ) || false !== get_option( '_tend_ccj_custom_js_external' );

	if ( ! $was_used ) {
		return;
	}

	$hook = add_submenu_page( 'themes.php', __( 'Custom CSS & JS', 'nuno-sarmento-custom-css-js' ), __( 'Custom CSS & JS', 'nuno-sarmento-custom-css-js' ), 'manage_options', 'tend-custom-css-js', 'nuno_sarmento_ccj_render_legacy_page' );

	add_action( 'load-' . $hook, 'nuno_sarmento_ccj_redirect_legacy_page' );
}
