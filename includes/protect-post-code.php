<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stops users who may not add code from storing it through another plugin.
 *
 * The permission check on the code fields only covers WordPress's own screens and API. Other plugins,
 * such as WooCommerce with its product API, can write custom fields without asking for it.
 *
 * @param bool|null $check    Null to let the value be saved.
 * @param int       $post_id  Post ID. Not used.
 * @param string    $meta_key Meta key being saved.
 * @return bool|null False to refuse the value, or the original check.
 */
function nuno_sarmento_ccj_protect_post_code( $check, $post_id, $meta_key ) {
	// Nobody is logged in during scheduled tasks and WP-CLI commands, which are trusted.
	if ( ! is_user_logged_in() || current_user_can( 'unfiltered_html' ) ) {
		return $check;
	}

	return in_array( $meta_key, nuno_sarmento_ccj_get_meta_keys(), true ) ? false : $check;
}
