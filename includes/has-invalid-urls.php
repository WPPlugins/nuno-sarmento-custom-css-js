<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Checks whether a list of URLs has any lines that are not full URLs.
 *
 * @param string $text Text with one entry per line.
 * @return bool True when at least one line is something else.
 */
function nuno_sarmento_ccj_has_invalid_urls( $text ) {
	$lines = preg_split( '/\R/', trim( $text ) );

	foreach ( is_array( $lines ) ? $lines : array() as $line ) {
		$line = trim( $line );

		if ( '' !== $line && ( preg_match( '/\s/', $line ) || ! nuno_sarmento_ccj_parse_urls( $line ) ) ) {
			return true;
		}
	}

	return false;
}
