<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the settings of a snippet, with defaults for anything missing.
 *
 * @param int $snippet_id Snippet post ID.
 * @return array<string, mixed> Sanitised snippet settings.
 */
function nuno_sarmento_ccj_get_snippet_settings( $snippet_id ) {
	$saved = get_post_meta( $snippet_id, '_nuno_sarmento_ccj_snippet', true );

	return nuno_sarmento_ccj_sanitize_snippet_settings( is_array( $saved ) ? $saved : array() );
}
