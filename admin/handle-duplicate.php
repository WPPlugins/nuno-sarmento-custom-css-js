<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Creates an inactive copy of a snippet.
 *
 * @return void
 */
function nuno_sarmento_ccj_handle_duplicate() {
	$snippet_id = isset( $_GET['snippet'] ) ? absint( $_GET['snippet'] ) : 0;

	check_admin_referer( 'nuno_sarmento_ccj_duplicate_' . $snippet_id );

	if ( ! current_user_can( NUNO_SARMENTO_CCJ_CAPABILITY ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to change snippets.', 'nuno-sarmento-custom-css-js' ), '', array( 'response' => 403 ) );
	}

	$snippet = get_post( $snippet_id );

	if ( ! $snippet || NUNO_SARMENTO_CCJ_POST_TYPE !== $snippet->post_type ) {
		nuno_sarmento_ccj_redirect_with_notice( 'failed' );
	}

	/* translators: %s: name of the original snippet. */
	$title = sprintf( __( '%s (copy)', 'nuno-sarmento-custom-css-js' ), $snippet->post_title );
	$copy  = nuno_sarmento_ccj_create_snippet( $title, $snippet->post_content, nuno_sarmento_ccj_get_snippet_settings( $snippet_id ), false );

	nuno_sarmento_ccj_redirect_with_notice( is_wp_error( $copy ) ? 'failed' : 'duplicated' );
}
