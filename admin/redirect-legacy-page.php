<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sends users who can manage snippets from the version 1 screen to the snippet list.
 *
 * @return void
 */
function nuno_sarmento_ccj_redirect_legacy_page() {
	if ( current_user_can( NUNO_SARMENTO_CCJ_CAPABILITY ) ) {
		wp_safe_redirect( admin_url( 'edit.php?post_type=' . NUNO_SARMENTO_CCJ_POST_TYPE ) );
		exit;
	}
}
