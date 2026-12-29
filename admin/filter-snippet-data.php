<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Keeps only valid URLs when an external stylesheet or script snippet is saved.
 *
 * @param array<string, mixed> $data    Slashed post data about to be stored.
 * @param array<string, mixed> $postarr Slashed post data as submitted.
 * @return array<string, mixed> Slashed post data.
 */
function nuno_sarmento_ccj_filter_snippet_data( $data, $postarr ) {
	if ( NUNO_SARMENTO_CCJ_POST_TYPE !== $data['post_type'] || empty( $postarr['ID'] ) ) {
		return $data;
	}

	if ( ! isset( $_POST['nuno_sarmento_ccj_snippet_nonce'], $_POST['ns_ccj']['type'] ) || ! wp_verify_nonce( sanitize_key( $_POST['nuno_sarmento_ccj_snippet_nonce'] ), 'nuno_sarmento_ccj_save_snippet' ) ) {
		return $data;
	}

	if ( in_array( sanitize_key( $_POST['ns_ccj']['type'] ), array( 'css_url', 'js_url' ), true ) ) {
		$data['post_content'] = wp_slash( nuno_sarmento_ccj_sanitize_urls( wp_unslash( $data['post_content'] ) ) );
	}

	return $data;
}
