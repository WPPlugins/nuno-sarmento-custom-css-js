<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Prints header snippets, then the current post's styles so that they win.
 *
 * @return void
 */
function nuno_sarmento_ccj_print_header() {
	nuno_sarmento_ccj_print_snippets( 'header' );
	nuno_sarmento_ccj_print_post_code( array( 'css_url', 'css' ) );
}
