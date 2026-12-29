<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Switches the selected snippets on or off. WordPress has already checked the nonce.
 *
 * @param string $redirect URL to return to.
 * @param string $action   Bulk action.
 * @param int[]  $post_ids Selected snippet IDs.
 * @return string URL to return to.
 */
function nuno_sarmento_ccj_handle_bulk_actions( $redirect, $action, $post_ids ) {
	if ( ! in_array( $action, array( 'ccj_activate', 'ccj_deactivate' ), true ) ) {
		return $redirect;
	}

	$count = 0;

	foreach ( array_map( 'absint', $post_ids ) as $post_id ) {
		$count += (int) nuno_sarmento_ccj_set_snippet_status( $post_id, 'ccj_activate' === $action );
	}

	return add_query_arg(
		array(
			'ccj_notice' => 'updated',
			'ccj_count'  => $count,
		),
		$redirect
	);
}
