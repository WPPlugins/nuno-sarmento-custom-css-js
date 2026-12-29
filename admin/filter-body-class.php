<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Marks the plugin's own screens, so its styles do not reach the rest of the admin.
 *
 * @param string $classes Space-separated body classes.
 * @return string Space-separated body classes.
 */
function nuno_sarmento_ccj_filter_body_class( $classes ) {
	return nuno_sarmento_ccj_is_plugin_screen() ? $classes . ' ns-ccj-screen ' : $classes;
}
