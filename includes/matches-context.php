<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Checks whether a snippet applies to a page.
 *
 * @param array<string, mixed> $settings Sanitised snippet settings.
 * @param array<string, mixed> $context  Page details from nuno_sarmento_ccj_get_context().
 * @return bool True when the snippet should be output.
 */
function nuno_sarmento_ccj_matches_context( $settings, $context ) {
	if ( 'logged_in' === $settings['visitors'] && ! $context['logged_in'] ) {
		return false;
	}

	if ( 'logged_out' === $settings['visitors'] && $context['logged_in'] ) {
		return false;
	}

	switch ( $settings['target'] ) {
		case 'front':
			return $context['front'];
		case 'archives':
			return $context['archive'];
		case 'post_types':
			return in_array( $context['post_type'], $settings['post_types'], true );
		case 'post_ids':
			return in_array( $context['post_id'], $settings['post_ids'], true );
		default:
			return true;
	}
}
