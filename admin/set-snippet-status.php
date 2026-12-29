<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Switches a snippet on or off.
 *
 * @param int  $snippet_id Snippet ID.
 * @param bool $active     Whether the snippet should be live.
 * @return bool True on success.
 */
function nuno_sarmento_ccj_set_snippet_status( $snippet_id, $active ) {
	$allowed = NUNO_SARMENTO_CCJ_POST_TYPE === get_post_type( $snippet_id )
		&& current_user_can( 'edit_post', $snippet_id )
		&& in_array( get_post_status( $snippet_id ), array( 'publish', 'draft' ), true );

	if ( ! $allowed ) {
		return false;
	}

	$result = wp_update_post(
		array(
			'ID'          => $snippet_id,
			'post_status' => $active ? 'publish' : 'draft',
		),
		true
	);

	return ! is_wp_error( $result );
}
