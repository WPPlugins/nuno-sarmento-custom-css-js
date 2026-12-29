<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Prints the CSS snippets chosen for the login page.
 *
 * JavaScript never runs there, so a broken script cannot lock anyone out.
 *
 * @return void
 */
function nuno_sarmento_ccj_print_login() {
	if ( defined( 'NUNO_SARMENTO_CCJ_DISABLE' ) && NUNO_SARMENTO_CCJ_DISABLE ) {
		return;
	}

	foreach ( nuno_sarmento_ccj_get_active_snippets() as $snippet ) {
		$settings = $snippet['settings'];

		if ( $settings['login'] && in_array( $settings['type'], array( 'css', 'css_url' ), true ) ) {
			nuno_sarmento_ccj_print_code( $settings['type'], $snippet['code'], 'ns-ccj-snippet-' . $snippet['id'] );
		}
	}
}
