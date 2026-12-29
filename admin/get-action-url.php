<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Builds a nonce-protected link for an action on a snippet.
 *
 * @param string $action     Action name: toggle or duplicate.
 * @param int    $snippet_id Snippet ID.
 * @return string URL, to be escaped on output.
 */
function nuno_sarmento_ccj_get_action_url( $action, $snippet_id ) {
	return add_query_arg(
		array(
			'action'   => 'nuno_sarmento_ccj_' . $action,
			'snippet'  => $snippet_id,
			'_wpnonce' => wp_create_nonce( 'nuno_sarmento_ccj_' . $action . '_' . $snippet_id ),
		),
		admin_url( 'admin-post.php' )
	);
}
