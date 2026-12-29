<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Clears the conversion lock. Snippets and settings are kept.
 *
 * @return void
 */
function nuno_sarmento_ccj_deactivate() {
	nuno_sarmento_ccj_release_lock();
}
