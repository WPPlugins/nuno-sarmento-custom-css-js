<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Prints footer snippets, then the current post's scripts.
 *
 * @return void
 */
function nuno_sarmento_ccj_print_footer() {
	nuno_sarmento_ccj_print_snippets( 'footer' );
	nuno_sarmento_ccj_print_post_code( array( 'js_url', 'js' ) );
}
