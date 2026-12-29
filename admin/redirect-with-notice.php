<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Redirects to a plugin screen, shows a notice there and stops.
 *
 * @param string $notice Notice key, see nuno_sarmento_ccj_render_notice().
 * @param string $page   Page slug, or an empty string for the snippet list.
 * @param int    $count  Number of items to mention in the notice.
 * @return void
 */
function nuno_sarmento_ccj_redirect_with_notice( $notice, $page = '', $count = 0 ) {
	$args = array(
		'post_type'  => NUNO_SARMENTO_CCJ_POST_TYPE,
		'page'       => $page ? $page : false,
		'ccj_notice' => $notice,
		'ccj_count'  => $count ? $count : false,
	);

	wp_safe_redirect( add_query_arg( $args, admin_url( 'edit.php' ) ) );
	exit;
}
