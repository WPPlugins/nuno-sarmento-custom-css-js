<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Saves the settings page.
 *
 * @return void
 */
function nuno_sarmento_ccj_handle_settings() {
	check_admin_referer( 'nuno_sarmento_ccj_settings' );

	if ( ! current_user_can( NUNO_SARMENTO_CCJ_CAPABILITY ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to change these settings.', 'nuno-sarmento-custom-css-js' ), '', array( 'response' => 403 ) );
	}

	$post_types = isset( $_POST['post_types'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['post_types'] ) ) : array();

	$previous = nuno_sarmento_ccj_get_settings();

	update_option(
		'nuno_sarmento_ccj_settings',
		array(
			'post_types'  => nuno_sarmento_ccj_keep_unregistered_types( array_intersect( $post_types, get_post_types( array( 'public' => true ) ) ), $previous['post_types'] ),
			'delete_data' => ! empty( $_POST['delete_data'] ),
		)
	);

	nuno_sarmento_ccj_redirect_with_notice( 'settings', 'nuno-sarmento-ccj-settings' );
}
