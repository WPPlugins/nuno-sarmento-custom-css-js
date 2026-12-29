<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Converts any version 1 code when the plugin is activated.
 *
 * The init hook covers updates, which do not trigger activation.
 *
 * @return void
 */
function nuno_sarmento_ccj_activate() {
	nuno_sarmento_ccj_register_post_type();
	nuno_sarmento_ccj_migrate();
}
