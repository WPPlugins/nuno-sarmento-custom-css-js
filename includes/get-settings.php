<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the plugin settings merged with their defaults.
 *
 * @return array{post_types: string[], delete_data: bool} Plugin settings.
 */
function nuno_sarmento_ccj_get_settings() {
	$saved = get_option( 'nuno_sarmento_ccj_settings', array() );
	$saved = is_array( $saved ) ? $saved : array();

	return array(
		'post_types'  => isset( $saved['post_types'] ) ? (array) $saved['post_types'] : array( 'post', 'page' ),
		'delete_data' => ! empty( $saved['delete_data'] ),
	);
}
