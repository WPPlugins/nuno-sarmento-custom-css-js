<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Extracts the valid http and https URLs from a list with one entry per line.
 *
 * @param string $text Raw text.
 * @return string[] Clean URLs, without duplicates.
 */
function nuno_sarmento_ccj_parse_urls( $text ) {
	$urls  = array();
	$lines = preg_split( '/\R/', (string) $text );

	foreach ( is_array( $lines ) ? $lines : array() as $line ) {
		$line = trim( $line );

		if ( 0 === strpos( $line, '//' ) ) {
			$line = 'https:' . $line;
		}

		if ( ! preg_match( '#^https?://[^\s/]+#i', $line ) ) {
			continue;
		}

		$url = esc_url_raw( $line, array( 'http', 'https' ) );

		if ( '' !== $url ) {
			$urls[] = $url;
		}
	}

	return array_values( array_unique( $urls ) );
}
