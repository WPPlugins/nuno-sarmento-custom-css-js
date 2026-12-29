<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Saves the code entered in the box on a post.
 *
 * @param int $post_id Post ID.
 * @return void
 */
function nuno_sarmento_ccj_save_post_code( $post_id ) {
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['nuno_sarmento_ccj_post_nonce'], $_POST['ns_ccj_post'] ) || ! wp_verify_nonce( sanitize_key( $_POST['nuno_sarmento_ccj_post_nonce'] ), 'nuno_sarmento_ccj_save_post_' . $post_id ) ) {
		return;
	}

	$settings = nuno_sarmento_ccj_get_settings();

	if ( ! in_array( get_post_type( $post_id ), $settings['post_types'], true ) || ! nuno_sarmento_ccj_can_edit_post_code( $post_id ) ) {
		return;
	}

	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Code from a user with unfiltered_html, which sanitising would break. URLs are cleaned below.
	$fields = (array) wp_unslash( $_POST['ns_ccj_post'] );

	foreach ( nuno_sarmento_ccj_get_meta_keys() as $type => $meta_key ) {
		if ( ! isset( $fields[ $type ] ) || ! is_string( $fields[ $type ] ) ) {
			continue;
		}

		$code = in_array( $type, array( 'css_url', 'js_url' ), true ) ? nuno_sarmento_ccj_sanitize_urls( $fields[ $type ] ) : $fields[ $type ];

		if ( '' === trim( $code ) ) {
			delete_post_meta( $post_id, $meta_key );
		} else {
			update_post_meta( $post_id, $meta_key, wp_slash( $code ) );
		}
	}
}
