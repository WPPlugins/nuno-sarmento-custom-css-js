<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds the plugin's pages under the snippets menu.
 *
 * @return void
 */
function nuno_sarmento_ccj_add_menu_pages() {
	$parent = 'edit.php?post_type=' . NUNO_SARMENTO_CCJ_POST_TYPE;

	add_submenu_page( $parent, __( 'Code on posts and pages', 'nuno-sarmento-custom-css-js' ), __( 'Code on posts and pages', 'nuno-sarmento-custom-css-js' ), NUNO_SARMENTO_CCJ_CAPABILITY, 'nuno-sarmento-ccj-posts', 'nuno_sarmento_ccj_render_overview_page' );
	add_submenu_page( $parent, __( 'Import and export', 'nuno-sarmento-custom-css-js' ), __( 'Import and export', 'nuno-sarmento-custom-css-js' ), NUNO_SARMENTO_CCJ_CAPABILITY, 'nuno-sarmento-ccj-transfer', 'nuno_sarmento_ccj_render_transfer_page' );
	add_submenu_page( $parent, __( 'Custom CSS & JS settings', 'nuno-sarmento-custom-css-js' ), __( 'Settings', 'nuno-sarmento-custom-css-js' ), NUNO_SARMENTO_CCJ_CAPABILITY, 'nuno-sarmento-ccj-settings', 'nuno_sarmento_ccj_render_settings_page' );
}
