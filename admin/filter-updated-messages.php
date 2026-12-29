<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Replaces the standard post messages with ones about snippets.
 *
 * @param array<string, array<int, string|false>> $messages Messages by post type.
 * @return array<string, array<int, string|false>> Messages by post type.
 */
function nuno_sarmento_ccj_filter_updated_messages( $messages ) {
	$saved    = __( 'Snippet saved.', 'nuno-sarmento-custom-css-js' );
	$inactive = __( 'Snippet saved. It is switched off.', 'nuno-sarmento-custom-css-js' );

	$messages[ NUNO_SARMENTO_CCJ_POST_TYPE ] = array(
		0  => '',
		1  => $saved,
		2  => $saved,
		3  => $saved,
		4  => $saved,
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only picks a message to display.
		5  => isset( $_GET['revision'] ) ? __( 'Snippet restored from a revision.', 'nuno-sarmento-custom-css-js' ) : false,
		6  => $saved,
		7  => $saved,
		8  => $saved,
		9  => $saved,
		10 => $inactive,
	);

	return $messages;
}
