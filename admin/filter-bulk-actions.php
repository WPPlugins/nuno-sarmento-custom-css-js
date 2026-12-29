<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Replaces bulk editing with switching snippets on and off.
 *
 * @param array<string, string> $actions Bulk actions.
 * @return array<string, string> Bulk actions.
 */
function nuno_sarmento_ccj_filter_bulk_actions( $actions ) {
	unset( $actions['edit'] );

	// The bin only offers restore and delete.
	if ( isset( $actions['untrash'] ) ) {
		return $actions;
	}

	return array_merge(
		array(
			'ccj_activate'   => __( 'Switch on', 'nuno-sarmento-custom-css-js' ),
			'ccj_deactivate' => __( 'Switch off', 'nuno-sarmento-custom-css-js' ),
		),
		$actions
	);
}
