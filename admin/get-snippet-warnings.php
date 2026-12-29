<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lists the reasons a snippet will not run as its author probably expects.
 *
 * @param WP_Post $post Snippet.
 * @return string[] Plain text warnings.
 */
function nuno_sarmento_ccj_get_snippet_warnings( $post ) {
	$settings = nuno_sarmento_ccj_get_snippet_settings( $post->ID );
	$warnings = array( nuno_sarmento_ccj_get_code_warning( $settings['type'], $post->post_content ) );

	if ( 'post_types' === $settings['target'] && ! $settings['post_types'] ) {
		$warnings[] = __( 'No content types are chosen, so this snippet does not run anywhere.', 'nuno-sarmento-custom-css-js' );
	}

	if ( 'post_ids' === $settings['target'] && ! $settings['post_ids'] ) {
		$warnings[] = __( 'No post or page IDs are entered, so this snippet does not run anywhere.', 'nuno-sarmento-custom-css-js' );
	}

	return array_values( array_filter( $warnings ) );
}
