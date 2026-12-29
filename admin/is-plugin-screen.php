<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Checks whether the current admin screen belongs to this plugin.
 *
 * @return bool True on the snippet list, the snippet editor and the plugin's own pages.
 */
function nuno_sarmento_ccj_is_plugin_screen() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	return $screen && ( NUNO_SARMENTO_CCJ_POST_TYPE === $screen->post_type || false !== strpos( $screen->id, 'nuno-sarmento-ccj' ) );
}
