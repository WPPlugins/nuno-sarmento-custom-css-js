<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tidies a list of URLs for storage.
 *
 * If any line is not a URL, the text is kept exactly as it was entered. Nothing is thrown away: the
 * editors point the problem out, and only valid URLs are ever loaded.
 *
 * @param mixed $value Raw value.
 * @return string One clean URL per line, or the original text.
 */
function nuno_sarmento_ccj_sanitize_urls( $value ) {
	if ( ! is_string( $value ) ) {
		return '';
	}

	return nuno_sarmento_ccj_has_invalid_urls( $value ) ? $value : implode( "\n", nuno_sarmento_ccj_parse_urls( $value ) );
}
