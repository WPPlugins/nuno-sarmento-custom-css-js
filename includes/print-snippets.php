<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Prints the active snippets for one location on the current page.
 *
 * @param string $location Location: header, body or footer.
 * @return void
 */
function nuno_sarmento_ccj_print_snippets( $location ) {
	if ( defined( 'NUNO_SARMENTO_CCJ_DISABLE' ) && NUNO_SARMENTO_CCJ_DISABLE ) {
		return;
	}

	$context = nuno_sarmento_ccj_get_context();

	foreach ( nuno_sarmento_ccj_get_active_snippets() as $snippet ) {
		$settings = $snippet['settings'];

		if ( $location === $settings['location'] && nuno_sarmento_ccj_matches_context( $settings, $context ) ) {
			nuno_sarmento_ccj_print_code( $settings['type'], $snippet['code'], 'ns-ccj-snippet-' . $snippet['id'], $settings['loading'] );
		}
	}
}
