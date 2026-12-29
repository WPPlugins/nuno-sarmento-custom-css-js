<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Imports snippets from an uploaded JSON file, all switched off.
 *
 * @return void
 */
function nuno_sarmento_ccj_handle_import() {
	check_admin_referer( 'nuno_sarmento_ccj_import' );

	if ( ! current_user_can( NUNO_SARMENTO_CCJ_CAPABILITY ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to import snippets.', 'nuno-sarmento-custom-css-js' ), '', array( 'response' => 403 ) );
	}

	$page = 'nuno-sarmento-ccj-transfer';
	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- A server path set by PHP, checked with is_uploaded_file().
	$path = isset( $_FILES['ccj_file']['tmp_name'] ) && is_string( $_FILES['ccj_file']['tmp_name'] ) ? $_FILES['ccj_file']['tmp_name'] : '';

	if ( '' === $path || ! is_uploaded_file( $path ) || filesize( $path ) > 2 * MB_IN_BYTES ) {
		nuno_sarmento_ccj_redirect_with_notice( 'no_file', $page );
	}

	$data  = json_decode( (string) file_get_contents( $path ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local uploaded file.
	$items = is_array( $data ) && isset( $data['snippets'] ) && is_array( $data['snippets'] ) ? $data['snippets'] : array();
	$count = 0;

	foreach ( $items as $item ) {
		if ( ! is_array( $item ) || ! isset( $item['code'] ) || ! is_string( $item['code'] ) || '' === trim( $item['code'] ) ) {
			continue;
		}

		$title    = isset( $item['title'] ) && is_string( $item['title'] ) ? $item['title'] : '';
		$settings = isset( $item['settings'] ) && is_array( $item['settings'] ) ? $item['settings'] : array();
		$result   = nuno_sarmento_ccj_create_snippet( $title, $item['code'], $settings, false );
		$count   += is_wp_error( $result ) ? 0 : 1;
	}

	if ( 0 === $count ) {
		nuno_sarmento_ccj_redirect_with_notice( 'invalid_file', $page );
	}

	nuno_sarmento_ccj_redirect_with_notice( 'imported', '', $count );
}
