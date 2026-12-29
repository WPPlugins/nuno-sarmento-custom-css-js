<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Saves the settings submitted from the snippet edit screen.
 *
 * @param int $post_id Snippet ID.
 * @return void
 */
function nuno_sarmento_ccj_save_snippet( $post_id ) {
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['nuno_sarmento_ccj_snippet_nonce'], $_POST['ns_ccj'] ) || ! wp_verify_nonce( sanitize_key( $_POST['nuno_sarmento_ccj_snippet_nonce'] ), 'nuno_sarmento_ccj_save_snippet' ) ) {
		return;
	}

	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Every value is checked in nuno_sarmento_ccj_sanitize_snippet_settings().
	$settings = nuno_sarmento_ccj_sanitize_snippet_settings( (array) wp_unslash( $_POST['ns_ccj'] ) );
	$previous = nuno_sarmento_ccj_get_snippet_settings( $post_id );

	$settings['post_types'] = nuno_sarmento_ccj_keep_unregistered_types( $settings['post_types'], $previous['post_types'] );

	update_post_meta( $post_id, '_nuno_sarmento_ccj_snippet', $settings );
}
