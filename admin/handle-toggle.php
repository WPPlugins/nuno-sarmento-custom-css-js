<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles the on/off switch in the snippet list.
 *
 * @return void
 */
function nuno_sarmento_ccj_handle_toggle() {
	$snippet_id = isset( $_GET['snippet'] ) ? absint( $_GET['snippet'] ) : 0;

	check_admin_referer( 'nuno_sarmento_ccj_toggle_' . $snippet_id );

	if ( ! current_user_can( NUNO_SARMENTO_CCJ_CAPABILITY ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to change snippets.', 'nuno-sarmento-custom-css-js' ), '', array( 'response' => 403 ) );
	}

	$active = 'publish' !== get_post_status( $snippet_id );
	$notice = $active ? 'activated' : 'deactivated';

	nuno_sarmento_ccj_redirect_with_notice( nuno_sarmento_ccj_set_snippet_status( $snippet_id, $active ) ? $notice : 'failed' );
}
