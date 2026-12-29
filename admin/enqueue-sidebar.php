<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Loads the block editor sidebar for users who may add code to the post.
 *
 * @return void
 */
function nuno_sarmento_ccj_enqueue_sidebar() {
	$screen   = get_current_screen();
	$post     = get_post();
	$settings = nuno_sarmento_ccj_get_settings();

	if ( ! $screen || 'post' !== $screen->base || ! $post || ! in_array( $post->post_type, $settings['post_types'], true ) ) {
		return;
	}

	if ( ! post_type_supports( $post->post_type, 'custom-fields' ) || ! nuno_sarmento_ccj_can_edit_post_code( $post->ID ) ) {
		return;
	}

	$data = array(
		'metaKeys' => nuno_sarmento_ccj_get_meta_keys(),
		'labels'   => nuno_sarmento_ccj_get_choices( 'type' ),
		'editors'  => nuno_sarmento_ccj_get_code_editor_settings(),
	);

	wp_enqueue_script(
		'nuno-sarmento-ccj-sidebar',
		NUNO_SARMENTO_CCJ_URL . 'assets/js/sidebar.js',
		array( 'code-editor', 'nuno-sarmento-ccj-leave-editor', 'wp-components', 'wp-core-data', 'wp-data', 'wp-editor', 'wp-element', 'wp-i18n', 'wp-plugins', 'wp-primitives' ),
		NUNO_SARMENTO_CCJ_VERSION,
		true
	);
	wp_add_inline_script( 'nuno-sarmento-ccj-sidebar', 'window.nunoSarmentoCcjSidebar = ' . wp_json_encode( $data, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES ) . ';', 'before' );
	wp_set_script_translations( 'nuno-sarmento-ccj-sidebar', 'nuno-sarmento-custom-css-js' );
}
