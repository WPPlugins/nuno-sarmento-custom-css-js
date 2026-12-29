<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Replaces Quick Edit with a duplicate link in the snippet list.
 *
 * @param array<string, string> $actions Row actions.
 * @param WP_Post               $post    Post shown in the row.
 * @return array<string, string> Row actions.
 */
function nuno_sarmento_ccj_filter_row_actions( $actions, $post ) {
	if ( NUNO_SARMENTO_CCJ_POST_TYPE !== $post->post_type ) {
		return $actions;
	}

	unset( $actions['inline hide-if-no-js'] );

	if ( 'trash' !== $post->post_status ) {
		$actions['ccj_duplicate'] = sprintf(
			'<a href="%s">%s</a>',
			esc_url( nuno_sarmento_ccj_get_action_url( 'duplicate', $post->ID ) ),
			esc_html__( 'Duplicate', 'nuno-sarmento-custom-css-js' )
		);
	}

	return $actions;
}
