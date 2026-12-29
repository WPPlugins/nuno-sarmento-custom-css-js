<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Loads the code editor bundled with WordPress, registers the script that adds its keyboard exit, and returns its settings for each language.
 *
 * @return array<string, array<string, mixed>|false> Settings, or false where the user has turned syntax highlighting off.
 */
function nuno_sarmento_ccj_get_code_editor_settings() {
	wp_register_script( 'nuno-sarmento-ccj-leave-editor', NUNO_SARMENTO_CCJ_URL . 'assets/js/leave-editor.js', array( 'wp-dom' ), NUNO_SARMENTO_CCJ_VERSION, true );

	return array(
		'css' => wp_enqueue_code_editor( array( 'type' => 'text/css' ) ),
		'js'  => wp_enqueue_code_editor( array( 'type' => 'application/javascript' ) ),
	);
}
