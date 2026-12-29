<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Loads the plugin's admin styles, and the code editor where there is code to edit.
 *
 * @param string $hook_suffix Current admin page.
 * @return void
 */
function nuno_sarmento_ccj_enqueue_assets( $hook_suffix ) {
	$is_post_form = in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true );
	$is_plugin    = nuno_sarmento_ccj_is_plugin_screen();
	$settings     = nuno_sarmento_ccj_get_settings();
	$is_enabled   = $is_post_form && in_array( get_current_screen()->post_type, $settings['post_types'], true ) && current_user_can( 'unfiltered_html' );

	if ( ! $is_plugin && ! $is_enabled ) {
		return;
	}

	wp_enqueue_style( 'nuno-sarmento-ccj-admin', NUNO_SARMENTO_CCJ_URL . 'assets/css/admin.css', array(), NUNO_SARMENTO_CCJ_VERSION );

	if ( $is_post_form ) {
		$editors = nuno_sarmento_ccj_get_code_editor_settings();

		wp_enqueue_script( 'nuno-sarmento-ccj-admin', NUNO_SARMENTO_CCJ_URL . 'assets/js/admin.js', array( 'jquery', 'code-editor', 'nuno-sarmento-ccj-leave-editor' ), NUNO_SARMENTO_CCJ_VERSION, true );
		wp_add_inline_script( 'nuno-sarmento-ccj-admin', 'window.nunoSarmentoCcjEditors = ' . wp_json_encode( $editors, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES ) . ';', 'before' );
	}
}
