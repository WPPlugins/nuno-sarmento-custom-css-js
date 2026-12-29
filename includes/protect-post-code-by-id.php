<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Applies the same protection when a custom field is changed by its own ID.
 *
 * @param bool|null    $check      Null to let the value be saved.
 * @param int          $meta_id    ID of the custom field.
 * @param mixed        $meta_value New value. Not used.
 * @param string|false $meta_key   New meta key, or false to keep the current one.
 * @return bool|null False to refuse the value, or the original check.
 */
function nuno_sarmento_ccj_protect_post_code_by_id( $check, $meta_id, $meta_value, $meta_key ) {
	$meta = get_metadata_by_mid( 'post', $meta_id );

	if ( ! $meta ) {
		return $check;
	}

	$check = nuno_sarmento_ccj_protect_post_code( $check, (int) $meta->post_id, $meta->meta_key );

	return nuno_sarmento_ccj_protect_post_code( $check, (int) $meta->post_id, (string) $meta_key );
}
