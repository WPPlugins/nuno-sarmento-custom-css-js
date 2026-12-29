<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Prints the snippets placed after the opening body tag.
 *
 * @return void
 */
function nuno_sarmento_ccj_print_body() {
	nuno_sarmento_ccj_print_snippets( 'body' );
}
